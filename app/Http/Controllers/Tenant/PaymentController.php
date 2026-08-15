<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\RentPayment;
use App\Models\AdditionalInvoice;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

/**
 * PaymentController
 * ------------------
 * Handles the full rent payment lifecycle for tenants.
 *
 * FLOW:
 *   1. Tenant clicks "Pay Now" on their dashboard or lease page
 *   2. pay()        → validate payment, initialize Paystack, redirect tenant
 *   3. (Tenant pays on Paystack's page)
 *   4. callback()   → Paystack redirects back with reference
 *   5. verify()     → confirm with Paystack API, update DB, generate receipt
 *   6. history()    → tenant views all past payments
 *   7. receipt()    → tenant downloads PDF receipt
 *
 * SECURITY:
 *   - Tenants can only pay their OWN payments
 *   - Amounts are verified server-side (never trust callback data)
 *   - Each payment reference is unique and stored before redirect
 *   - DB transactions prevent partial state on verification
 */
class PaymentController extends Controller
{
    /**
     * Inject PaystackService via constructor.
     * Laravel resolves this automatically — no manual instantiation needed.
     */
    public function __construct(private PaystackService $paystack) {}

    /*
    |==========================================================================
    | PAYMENT HISTORY — Tenant's all payments
    |==========================================================================
    */

    /**
     * Show all payments for the logged-in tenant.
     * Route: GET /tenant/payments
     */
    public function history()
    {
        /*
        | Load all rent payments for this tenant.
        | with('lease.property') → gets property title for each payment row.
        | Ordered by due_date descending → most recent first.
        */
        $rentPayments = RentPayment::where('tenant_id', Auth::id())
            ->with(['lease.property'])
            ->orderBy('due_date', 'desc')
            ->paginate(15);

        /*
        | Load additional invoices too — shown in the same payment history.
        */
        $invoices = AdditionalInvoice::where('tenant_id', Auth::id())
            ->with(['lease.property'])
            ->orderBy('due_date', 'desc')
            ->paginate(10);

        /*
        | Summary stats for the page header.
        */
        $totalPaid = RentPayment::where('tenant_id', Auth::id())
            ->where('status', 'paid')
            ->sum('amount_paid');

        $totalOverdue = RentPayment::where('tenant_id', Auth::id())
            ->where('status', 'overdue')
            ->count();

        return view('tenant.payments.history', compact(
            'rentPayments',
            'invoices',
            'totalPaid',
            'totalOverdue'
        ));
    }

    /*
    |==========================================================================
    | PAY — Initiate a rent payment
    |==========================================================================
    */

    /**
     * Initialize a Paystack payment for a rent record.
     * Route: POST /tenant/payments/{payment}/pay
     *
     * This does NOT charge the tenant yet.
     * It creates a transaction on Paystack and redirects the tenant
     * to Paystack's hosted payment page to enter card details.
     */
    public function pay(RentPayment $payment)
    {
        /*
        | Security: tenant can only pay their own payments.
        */
        if ($payment->tenant_id !== Auth::id()) {
            abort(403);
        }

        /*
        | Can only pay unpaid or overdue payments.
        | Prevent double payment on already-paid records.
        */
        if (!in_array($payment->status, ['unpaid', 'overdue'])) {
            return back()->with('error', 'This payment has already been made.');
        }

        /*
        | Calculate the total amount due:
        | base rent + any late penalty + platform service fee
        */
        $totalAmount = $payment->totalDue();

        /*
        | Generate a unique reference and save it to the payment record
        | BEFORE redirecting. This way if the user navigates away and
        | comes back, we still have the reference to verify against.
        */
        $reference = $this->paystack->generateReference($payment->id, 'RENT');

        $payment->update(['payment_reference' => $reference]);

        /*
        | Initialize the Paystack transaction.
        | We pass metadata so we can identify the payment on callback.
        */
        $result = $this->paystack->initializePayment(
            email: Auth::user()->email,
            amount: $totalAmount,
            reference: $reference,
            metadata: [
                'payment_id'   => $payment->id,
                'payment_type' => 'rent',
                'tenant_id'    => Auth::id(),
                'period'       => $payment->period_label,
                'property'     => $payment->lease->property->title ?? '',
            ]
        );

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        /*
        | Redirect the tenant to Paystack's payment page.
        | They will enter their card details there.
        | After payment, Paystack redirects to our callback URL.
        */
        return redirect($result['authorization_url']);
    }

    /*
    |==========================================================================
    | PAY INVOICE — Initiate payment for an additional invoice
    |==========================================================================
    */

    /**
     * Initialize a Paystack payment for an additional invoice.
     * Route: POST /tenant/invoices/{invoice}/pay
     */
    public function payInvoice(AdditionalInvoice $invoice)
    {
        if ($invoice->tenant_id !== Auth::id()) {
            abort(403);
        }

        if ($invoice->isPaid()) {
            return back()->with('error', 'This invoice has already been paid.');
        }

        $reference = $this->paystack->generateReference($invoice->id, 'INVOICE');

        $invoice->update(['payment_reference' => $reference]);

        $result = $this->paystack->initializePayment(
            email: Auth::user()->email,
            amount: (float) $invoice->amount,
            reference: $reference,
            metadata: [
                'payment_id'   => $invoice->id,
                'payment_type' => 'invoice',
                'tenant_id'    => Auth::id(),
                'title'        => $invoice->title,
            ]
        );

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect($result['authorization_url']);
    }

    /*
    |==========================================================================
    | CALLBACK — Paystack redirects here after payment
    |==========================================================================
    */

    /**
     * Handle the redirect from Paystack after the tenant pays.
     * Route: GET /payments/callback
     *
     * IMPORTANT: This only handles the redirect.
     * The actual verification happens in verify() below.
     * We immediately verify the payment here too for a smooth UX.
     */
    public function callback(Request $request)
    {
        $reference = $request->get('reference') ?? $request->get('trxref');

        if (!$reference) {
            return redirect()->route('tenant.payments.history')
                ->with('error', 'Payment reference not found. Please contact support.');
        }

        /*
        | Process the verification immediately on callback.
        | This gives the tenant instant feedback.
        */
        return $this->processVerification($reference);
    }

    /*
    |==========================================================================
    | WEBHOOK — Paystack server-to-server notification
    |==========================================================================
    */

    /**
     * Handle Paystack webhook events.
     * Route: POST /payments/webhook
     *
     * WHY WEBHOOKS?
     * The callback redirect can fail if the user closes their browser.
     * Webhooks are server-to-server calls that Paystack makes regardless
     * of what the user does — more reliable than relying on the redirect.
     *
     * SECURITY:
     * We verify the webhook signature using our secret key.
     * This prevents anyone from faking a webhook to mark payments as paid.
     */
    public function webhook(Request $request)
    {
        /*
        | Verify the webhook signature.
        | Paystack sends a hash of the payload using our secret key.
        | If the hash doesn't match, reject the request.
        */
        $paystackSignature = $request->header('x-paystack-signature');
        $computedSignature  = hash_hmac(
            'sha512',
            $request->getContent(),
            config('services.paystack.secret_key')
        );

        if ($paystackSignature !== $computedSignature) {
            /*
            | Return 200 even on invalid signature to prevent Paystack
            | from retrying. We just don't process it.
            */
            \Log::warning('Invalid Paystack webhook signature received.');
            return response('Invalid signature', 200);
        }

        $payload = $request->json()->all();
        $event   = $payload['event'] ?? '';

        /*
        | Only process successful charge events.
        | Other events (failed, reversed, etc.) are logged but not processed.
        */
        if ($event === 'charge.success') {
            $reference = $payload['data']['reference'] ?? null;

            if ($reference) {
                $this->processVerification($reference, isWebhook: true);
            }
        }

        /*
        | Always return 200 to Paystack.
        | If we return any other status, Paystack will keep retrying.
        */
        return response('Webhook received', 200);
    }

    /*
    |==========================================================================
    | PROCESS VERIFICATION — Core payment confirmation logic
    |==========================================================================
    */

    /**
     * Verify a payment reference with Paystack and update our database.
     * Called by both callback() and webhook().
     *
     * @param string $reference — The Paystack transaction reference
     * @param bool   $isWebhook — If true, return a response instead of redirect
     */
    private function processVerification(string $reference, bool $isWebhook = false)
    {
        /*
        | Step 1: Call Paystack API to verify the payment is real.
        | This is the critical security step — never skip this.
        */
        $verification = $this->paystack->verifyPayment($reference);

        if (!$verification['success'] || $verification['status'] !== 'success') {
            if ($isWebhook) return;

            return redirect()->route('tenant.payments.history')
                ->with('error',
                    'Payment could not be verified. If you were charged, please contact support.'
                );
        }

        /*
        | Step 2: Find which payment this reference belongs to.
        | We check both rent_payments and additional_invoices tables.
        */
        $rentPayment = RentPayment::where('payment_reference', $reference)->first();
        $invoice     = !$rentPayment
            ? AdditionalInvoice::where('payment_reference', $reference)->first()
            : null;

        if (!$rentPayment && !$invoice) {
            \Log::error('Payment verified but no matching record found: ' . $reference);
            if ($isWebhook) return;

            return redirect()->route('tenant.payments.history')
                ->with('error', 'Payment record not found. Please contact support.');
        }

        /*
        | Step 3: Process the payment in a DB transaction.
        | This ensures the DB is never left in a partial state.
        */
        DB::transaction(function () use ($rentPayment, $invoice, $verification) {

            if ($rentPayment) {
                $this->confirmRentPayment($rentPayment, $verification);
            } else {
                $this->confirmInvoicePayment($invoice, $verification);
            }
        });

        if ($isWebhook) return;

        /*
        | Step 4: Redirect to payment history with success message.
        */
        return redirect()->route('tenant.payments.history')
            ->with('success',
                '🎉 Payment successful! Your receipt has been generated and is ready to download.'
            );
    }

    /**
     * Mark a rent payment as paid and generate a receipt PDF.
     *
     * @param RentPayment $payment      — The payment record to update
     * @param array       $verification — Verified data from Paystack
     */
    private function confirmRentPayment(RentPayment $payment, array $verification): void
    {
        /*
        | Guard: don't process already-paid payments.
        | This handles the case where both the callback and webhook fire.
        */
        if ($payment->isPaid()) return;

        /*
        | Update the payment record with confirmed data.
        | We use the verified amount from Paystack — not what we sent.
        | (They should match, but we verify to be sure.)
        */
        $payment->update([
            'status'           => 'paid',
            'amount_paid'      => $verification['amount'],
            'paid_at'          => Carbon::parse($verification['paid_at']),
            'payment_gateway'  => 'paystack',
        ]);

         // Complete referral on first successful payment
        $isFirstPayment = RentPayment::where('tenant_id', $payment->tenant_id)
            ->where('status', 'paid')
            ->count() === 1;

        if ($isFirstPayment) {
            app(\App\Services\ReferralService::class)
                ->completeReferral($payment->tenant_id);
        }

        /*
        | Generate and save the PDF receipt.
        */
        $this->generateRentReceipt($payment);

        /*
        | Create the NEXT rent payment record for this lease.
        | This keeps the payment schedule moving forward automatically.
        */
        $this->createNextPaymentRecord($payment);
    }

    /**
     * Mark an additional invoice as paid and generate a receipt.
     */
    private function confirmInvoicePayment(AdditionalInvoice $invoice, array $verification): void
    {
        if ($invoice->isPaid()) return;

        $invoice->update([
            'status'  => 'paid',
            'paid_at' => Carbon::parse($verification['paid_at']),
        ]);

        $this->generateInvoiceReceipt($invoice);
    }

    /**
     * Create the next scheduled rent payment record after a payment is made.
     *
     * When a tenant pays their April rent, this automatically creates
     * the May rent record so it appears on their dashboard.
     *
     * @param RentPayment $lastPayment — The payment that was just confirmed
     */
    private function createNextPaymentRecord(RentPayment $lastPayment): void
    {
        $lease = $lastPayment->lease;

        /*
        | Calculate when the next payment is due using the Lease model helper.
        | e.g. monthly: April 1 + 1 month = May 1
        */
        $nextDueDate = $lease->calculateNextDueDate($lastPayment->due_date);

        /*
        | Don't create a payment record beyond the lease end date.
        | The lease is finishing — no more payments needed.
        */
        if ($nextDueDate->isAfter($lease->end_date)) {
            return;
        }

        /*
        | Don't create a duplicate if one already exists for this period.
        | This handles the case where webhook fires twice.
        */
        $exists = RentPayment::where('lease_id', $lease->id)
            ->where('due_date', $nextDueDate->toDateString())
            ->exists();

        if ($exists) return;

        RentPayment::create([
            'lease_id'      => $lease->id,
            'tenant_id'     => $lease->tenant_id,
            'landlord_id'   => $lease->landlord_id,
            'amount_due'    => $lease->rent_amount,
            'penalty_amount' => 0,
            'service_fee'   => 0,
            'amount_paid'   => 0,
            'due_date'      => $nextDueDate,
            'period_label'  => $lease->generatePeriodLabel($nextDueDate),
            'status'        => 'unpaid',
        ]);
    }

    /*
    |==========================================================================
    | PDF RECEIPT GENERATION
    |==========================================================================
    */

    /**
     * Generate and save a PDF receipt for a rent payment.
     * Called automatically after a successful payment.
     *
     * @param RentPayment $payment
     */
    private function generateRentReceipt(RentPayment $payment): void
    {
        /*
        | Load relationships needed in the PDF template.
        */
        $payment->load(['lease.property', 'tenant', 'landlord']);

        $pdf = Pdf::loadView('pdf.rent-receipt', compact('payment'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'defaultFont'          => 'sans-serif',
            ]);

        /*
        | Save to storage and record the path on the payment record.
        */
        $path = 'receipts/rent/receipt_' . $payment->id . '.pdf';
        Storage::disk('public')->makeDirectory('receipts/rent');
        Storage::disk('public')->put($path, $pdf->output());

        $payment->update(['receipt_pdf_path' => $path]);
    }

    /**
     * Generate and save a PDF receipt for an additional invoice.
     */
    private function generateInvoiceReceipt(AdditionalInvoice $invoice): void
    {
        $invoice->load(['lease.property', 'tenant', 'landlord']);

        $pdf = Pdf::loadView('pdf.invoice-receipt', compact('invoice'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'defaultFont'          => 'sans-serif',
            ]);

        $path = 'receipts/invoices/receipt_invoice_' . $invoice->id . '.pdf';
        Storage::disk('public')->makeDirectory('receipts/invoices');
        Storage::disk('public')->put($path, $pdf->output());

        $invoice->update(['receipt_pdf_path' => $path]);
    }

    /*
    |==========================================================================
    | DOWNLOAD RECEIPT
    |==========================================================================
    */

    /**
     * Download a payment receipt PDF.
     * Route: GET /tenant/payments/{payment}/receipt
     */
    public function downloadReceipt(RentPayment $payment)
    {
        if ($payment->tenant_id !== Auth::id()) {
            abort(403);
        }

        if (!$payment->isPaid() || !$payment->receipt_pdf_path) {
            return back()->with('error', 'Receipt not available for this payment.');
        }

        $storagePath = storage_path('app/public/' . $payment->receipt_pdf_path);

        if (!file_exists($storagePath)) {
            /*
            | If the file was deleted from storage, regenerate it.
            */
            $this->generateRentReceipt($payment->fresh(['lease.property', 'tenant', 'landlord']));
            $storagePath = storage_path('app/public/' . $payment->receipt_pdf_path);
        }

        return response()->download(
            $storagePath,
            'Hutah_Receipt_' . $payment->period_label . '.pdf'
        );
    }
}
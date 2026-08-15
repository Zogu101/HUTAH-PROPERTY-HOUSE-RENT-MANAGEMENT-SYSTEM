<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * PaystackService
 * ----------------
 * Handles all communication with the Paystack API.
 * Uses Laravel's built-in Http facade — no external package needed.
 *
 * HOW PAYSTACK PAYMENTS WORK:
 *   1. We call initializePayment() → Paystack returns an authorization_url
 *   2. We redirect the tenant to that URL → they enter card details on Paystack's page
 *   3. Paystack redirects back to our callback URL with a reference
 *   4. We call verifyPayment() with that reference → confirms payment is real
 *   5. We update our database and generate a receipt
 *
 * SECURITY:
 *   All API calls use the SECRET key (never the public key).
 *   The public key is only used in the frontend JS (not here).
 *   We NEVER trust the amount from the callback — always verify server-side.
 */
class PaystackService
{
    /**
     * The Paystack secret key from config/services.php
     * Loaded from PAYSTACK_SECRET_KEY in .env
     */
    private string $secretKey;

    /**
     * Base URL for all Paystack API calls
     * Always https://api.paystack.co
     */
    private string $baseUrl;

    /**
     * Constructor — inject config values.
     * Laravel resolves this automatically when the class is instantiated.
     */
    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key');
        $this->baseUrl   = config('services.paystack.payment_url', 'https://api.paystack.co');
    }

    /**
     * Initialize a payment transaction with Paystack.
     *
     * This creates a transaction on Paystack's servers and returns
     * a URL to redirect the user to for payment.
     *
     * @param string $email      — The payer's email address
     * @param float  $amount     — Amount in NAIRA (we convert to kobo internally)
     * @param string $reference  — Our unique reference for this transaction
     * @param array  $metadata   — Extra data we want stored with the transaction
     *                             (we use this to store payment_id and payment_type)
     *
     * @return array — ['success' => bool, 'authorization_url' => string, 'message' => string]
     */
    public function initializePayment(
        string $email,
        float  $amount,
        string $reference,
        array  $metadata = []
    ): array {
        /*
        | Paystack requires amounts in KOBO (Nigerian lowest currency unit).
        | ₦1 = 100 kobo, so ₦1,500 = 150,000 kobo.
        | We multiply by 100 and convert to integer.
        */
        $amountInKobo = (int) round($amount * 100);

        try {
            $response = Http::withHeaders([
                /*
                | Authorization header — Paystack requires Bearer token auth.
                | We pass our secret key here.
                | This header MUST be present on every API call.
                */
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type'  => 'application/json',
            ])->post($this->baseUrl . '/transaction/initialize', [
                'email'     => $email,
                'amount'    => $amountInKobo,
                'reference' => $reference,
                'callback_url' => route('payments.callback'),
                'metadata'  => $metadata,
                'currency'  => 'NGN',
            ]);

            $data = $response->json();

            if ($response->successful() && $data['status'] === true) {
                return [
                    'success'           => true,
                    'authorization_url' => $data['data']['authorization_url'],
                    'reference'         => $data['data']['reference'],
                    'access_code'       => $data['data']['access_code'],
                ];
            }

            return [
                'success' => false,
                'message' => $data['message'] ?? 'Payment initialization failed.',
            ];

        } catch (\Exception $e) {
            /*
            | Log the error but return a clean error to the user.
            | Never expose raw exception messages to users.
            */
            \Log::error('Paystack initialization error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Unable to connect to payment gateway. Please try again.',
            ];
        }
    }

    /**
     * Verify a payment transaction with Paystack.
     *
     * CRITICAL SECURITY NOTE:
     *   Always verify payments server-side. Never trust the callback data alone.
     *   A bad actor could manually visit the callback URL with a fake reference.
     *   This method calls Paystack's API to confirm the payment is real.
     *
     * @param string $reference — The payment reference to verify
     *
     * @return array — [
     *   'success'   => bool,
     *   'status'    => string ('success', 'failed', 'abandoned'),
     *   'amount'    => float  (in naira),
     *   'email'     => string,
     *   'metadata'  => array,
     *   'gateway_response' => string,
     * ]
     */
    public function verifyPayment(string $reference): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type'  => 'application/json',
            ])->get($this->baseUrl . '/transaction/verify/' . $reference);

            $data = $response->json();

            if ($response->successful() && $data['status'] === true) {
                $transaction = $data['data'];

                return [
                    'success'          => true,
                    'status'           => $transaction['status'],         // 'success', 'failed', etc.
                    'amount'           => $transaction['amount'] / 100,   // convert kobo back to naira
                    'email'            => $transaction['customer']['email'],
                    'metadata'         => $transaction['metadata'] ?? [],
                    'reference'        => $transaction['reference'],
                    'gateway_response' => $transaction['gateway_response'],
                    'paid_at'          => $transaction['paid_at'],
                    'channel'          => $transaction['channel'],        // 'card', 'bank', etc.
                ];
            }

            return [
                'success' => false,
                'message' => $data['message'] ?? 'Payment verification failed.',
            ];

        } catch (\Exception $e) {
            \Log::error('Paystack verification error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Unable to verify payment. Please contact support.',
            ];
        }
    }

    /**
     * Generate a unique payment reference for a transaction.
     *
     * Format: HUTAH_RENT_{paymentId}_{timestamp}
     * e.g. HUTAH_RENT_42_1714123456
     *
     * This format lets us quickly identify:
     *   - The platform (HUTAH)
     *   - The type (RENT or INVOICE)
     *   - The payment ID in our database
     *   - When it was created
     *
     * @param int    $paymentId — Our internal payment record ID
     * @param string $type      — 'RENT' or 'INVOICE'
     * @return string
     */
    public function generateReference(int $paymentId, string $type = 'RENT'): string
    {
        return 'HUTAH_' . strtoupper($type) . '_' . $paymentId . '_' . time();
    }
}
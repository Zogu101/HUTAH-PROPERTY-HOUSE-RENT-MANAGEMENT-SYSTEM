{{--
|--------------------------------------------------------------------------
| Tenant — Payment History
|--------------------------------------------------------------------------
| Shows all rent payments and additional invoices for this tenant.
| Route: GET /tenant/payments
| Controller: PaymentController@history
--}}
@extends('layouts.tenant')

@section('title', 'Payment History')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Payment History</h2>
            <p class="text">All your rent payments and additional invoices.</p>
        </div>
    </div>
</div>

{{-- ================================================================
     STAT CARDS
================================================================ --}}
<div class="row">
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Total Paid</div>
                <div class="title" style="font-size:20px;">
                    ₦{{ number_format($totalPaid, 0) }}
                </div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-protection"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Overdue</div>
                <div class="title {{ $totalOverdue > 0 ? 'text-danger' : '' }}">
                    {{ $totalOverdue }}
                </div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-invoice"></i>
            </div>
        </div>
    </div>
</div>

{{-- ================================================================
     RENT PAYMENTS TABLE
================================================================ --}}
<div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">

    <h4 class="title fz17 mb25">
        <i class="flaticon-protection mr10 text-thm"></i>
        Rent Payments
    </h4>

    @if($rentPayments->isEmpty())
        <div class="text-center py-4">
            <i class="flaticon-protection fz40 d-block mb15" style="color:#ccc;"></i>
            <p class="text fz14">No rent payments yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb0">
                <thead style="background:#f9f9f9;">
                    <tr>
                        <th class="fz13">Property</th>
                        <th class="fz13">Period</th>
                        <th class="fz13">Amount Due</th>
                        <th class="fz13">Penalty</th>
                        <th class="fz13">Total</th>
                        <th class="fz13">Due Date</th>
                        <th class="fz13">Status</th>
                        <th class="fz13">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rentPayments as $payment)
                        <tr>
                            <td class="fz13">
                                {{ Str::limit($payment->lease->property->title ?? '—', 25) }}
                            </td>
                            <td class="fw600 dark-color fz13">
                                {{ $payment->period_label }}
                            </td>
                            <td class="fz13">
                                ₦{{ number_format($payment->amount_due, 0) }}
                            </td>
                            <td class="fz13 {{ $payment->penalty_amount > 0 ? 'text-danger' : 'text-muted' }}">
                                @if($payment->penalty_amount > 0)
                                    ₦{{ number_format($payment->penalty_amount, 0) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="fw600 fz13">
                                ₦{{ number_format($payment->totalDue(), 0) }}
                            </td>
                            <td class="fz13 text-muted">
                                {{ $payment->due_date->format('d M Y') }}
                            </td>
                            <td>
                                {{-- Status badge with inline styles for compatibility --}}
                                @php
                                    $colors = [
                                        'paid'    => ['bg' => '#e8f5e9', 'text' => '#2e7d32'],
                                        'unpaid'  => ['bg' => '#fff8e1', 'text' => '#f57f17'],
                                        'overdue' => ['bg' => '#fce4ec', 'text' => '#c62828'],
                                    ];
                                    $c = $colors[$payment->status] ?? ['bg' => '#f5f5f5', 'text' => '#666'];
                                @endphp
                                <span class="bdrs4 px-2 py-1 fz12 fw600"
                                      style="background:{{ $c['bg'] }};color:{{ $c['text'] }};">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                @if($payment->isPaid())
                                    {{-- Download receipt --}}
                                    @if($payment->receipt_pdf_path)
                                        <a href="{{ route('tenant.payments.receipt', $payment) }}"
                                           class="ud-btn btn-thm2 bdrs60"
                                           style="font-size:11px;padding:4px 12px;">
                                            <i class="fal fa-download mr5"></i> Receipt
                                        </a>
                                    @else
                                        <span class="text-muted fz12">No receipt</span>
                                    @endif
                                @else
                                    {{-- Pay Now button --}}
                                    <form method="POST"
                                          action="{{ route('tenant.payments.pay', $payment) }}">
                                        @csrf
                                        <button type="submit"
                                                class="ud-btn btn-thm bdrs60"
                                                style="font-size:11px;padding:4px 12px;"
                                                onclick="return confirm('Pay ₦{{ number_format($payment->totalDue(), 0) }} for {{ $payment->period_label }}?')">
                                            Pay Now
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($rentPayments->hasPages())
            <div class="mt20">
                {{ $rentPayments->links() }}
            </div>
        @endif
    @endif

</div>

{{-- ================================================================
     ADDITIONAL INVOICES TABLE
================================================================ --}}
<div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">

    <h4 class="title fz17 mb25">
        <i class="flaticon-invoice mr10 text-thm"></i>
        Additional Invoices
    </h4>

    @if($invoices->isEmpty())
        <div class="text-center py-4">
            <i class="flaticon-invoice fz40 d-block mb15" style="color:#ccc;"></i>
            <p class="text fz14">No additional invoices.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb0">
                <thead style="background:#f9f9f9;">
                    <tr>
                        <th class="fz13">Title</th>
                        <th class="fz13">Amount</th>
                        <th class="fz13">Due Date</th>
                        <th class="fz13">Notes</th>
                        <th class="fz13">Status</th>
                        <th class="fz13">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr>
                            <td class="fw600 dark-color fz13">
                                {{ $invoice->title }}
                            </td>
                            <td class="fz13 fw600">
                                ₦{{ number_format($invoice->amount, 0) }}
                            </td>
                            <td class="fz13 text-muted">
                                {{ $invoice->due_date->format('d M Y') }}
                                @if($invoice->isOverdue())
                                    <br>
                                    <small class="text-danger fz11">Overdue</small>
                                @endif
                            </td>
                            <td class="fz12 text-muted">
                                {{ Str::limit($invoice->notes, 40) ?? '—' }}
                            </td>
                            <td>
                                @php
                                    $ic = $invoice->isPaid()
                                        ? ['bg' => '#e8f5e9', 'text' => '#2e7d32']
                                        : ['bg' => '#fce4ec', 'text' => '#c62828'];
                                @endphp
                                <span class="bdrs4 px-2 py-1 fz12 fw600"
                                      style="background:{{ $ic['bg'] }};color:{{ $ic['text'] }};">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td>
                                @if($invoice->isPaid())
                                    @if($invoice->receipt_pdf_path)
                                        <a href="{{ asset('storage/' . $invoice->receipt_pdf_path) }}"
                                           class="ud-btn btn-thm2 bdrs60"
                                           style="font-size:11px;padding:4px 12px;">
                                            <i class="fal fa-download mr5"></i> Receipt
                                        </a>
                                    @endif
                                @else
                                    <form method="POST"
                                          action="{{ route('tenant.invoices.pay', $invoice) }}">
                                        @csrf
                                        <button type="submit"
                                                class="ud-btn btn-thm bdrs60"
                                                style="font-size:11px;padding:4px 12px;"
                                                onclick="return confirm('Pay ₦{{ number_format($invoice->amount, 0) }} for {{ addslashes($invoice->title) }}?')">
                                            Pay Now
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="mt20">
                {{ $invoices->links() }}
            </div>
        @endif
    @endif

</div>

@endsection
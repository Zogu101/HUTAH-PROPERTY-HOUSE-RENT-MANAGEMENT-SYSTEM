{{--
|--------------------------------------------------------------------------
| Tenant — My Invoices
|--------------------------------------------------------------------------
| Shows all additional invoices the tenant owes.
| Route: GET /tenant/invoices
| Controller: InvoiceController@tenantIndex
--}}
@extends('layouts.tenant')

@section('title', 'My Invoices')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>My Invoices</h2>
            <p class="text">Additional charges from your landlord.</p>
        </div>
    </div>
</div>

<div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">

    <h4 class="title fz17 mb25">
        <i class="flaticon-invoice mr10 text-thm"></i>
        All Invoices
    </h4>

    @if($invoices->isEmpty())
        <div class="text-center py-4">
            <i class="flaticon-invoice fz40 d-block mb15" style="color:#ccc;"></i>
            <p class="text fz14">No additional invoices from your landlord.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb0">
                <thead style="background:#f9f9f9;">
                    <tr>
                        <th class="fz13">Title</th>
                        <th class="fz13">Property</th>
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
                            <td class="fw600 dark-color fz13">{{ $invoice->title }}</td>
                            <td class="fz13 text-muted">
                                {{ Str::limit($invoice->lease->property->title ?? '—', 25) }}
                            </td>
                            <td class="fw600 fz13">
                                ₦{{ number_format($invoice->amount, 0) }}
                            </td>
                            <td class="fz13 {{ $invoice->isOverdue() ? 'text-danger fw600' : 'text-muted' }}">
                                {{ $invoice->due_date->format('d M Y') }}
                                @if($invoice->isOverdue())
                                    <br><small>Overdue</small>
                                @endif
                            </td>
                            <td class="fz12 text-muted">
                                {{ Str::limit($invoice->notes, 35) ?? '—' }}
                            </td>
                            <td>
                                @php
                                    $ic = $invoice->isPaid()
                                        ? ['bg' => '#e8f5e9', 'text' => '#2e7d32']
                                        : ($invoice->isOverdue()
                                            ? ['bg' => '#fce4ec', 'text' => '#c62828']
                                            : ['bg' => '#fff8e1', 'text' => '#f57f17']);
                                @endphp
                                <span class="bdrs4 px-2 py-1 fz12 fw600"
                                      style="background:{{ $ic['bg'] }};color:{{ $ic['text'] }};">
                                    {{ $invoice->isPaid() ? 'Paid' : ($invoice->isOverdue() ? 'Overdue' : 'Unpaid') }}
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
                                    @else
                                        <span class="text-muted fz12">Paid</span>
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
            <div class="mt20">{{ $invoices->links() }}</div>
        @endif
    @endif

</div>

@endsection
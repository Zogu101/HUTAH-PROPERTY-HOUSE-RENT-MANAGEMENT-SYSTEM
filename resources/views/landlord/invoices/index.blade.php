{{--
|--------------------------------------------------------------------------
| Landlord — All Additional Invoices
|--------------------------------------------------------------------------
| Shows all invoices the landlord has created for tenants.
| Route: GET /landlord/invoices
| Controller: InvoiceController@landlordIndex
--}}
@extends('layouts.landlord')

@section('title', 'Invoices')
@section('page_title', 'Additional Invoices')

@section('breadcrumb')
    <li class="breadcrumb-item active">Invoices</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">
        Manage extra charges for your tenants beyond regular rent.
    </p>
    <a href="{{ route('landlord.invoices.create') }}" class="btn btn-primary">
        <i class="ri-add-line me-1"></i> Create Invoice
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Title</th>
                        <th>Tenant</th>
                        <th>Property</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Paid On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>
                                <p class="fw-semibold mb-0 fz13">{{ $invoice->title }}</p>
                                @if($invoice->notes)
                                    <p class="text-muted fz12 mb-0">
                                        {{ Str::limit($invoice->notes, 40) }}
                                    </p>
                                @endif
                            </td>
                            <td>
                                <p class="fw-semibold mb-0 fz13">{{ $invoice->tenant->name }}</p>
                                <p class="text-muted fz12 mb-0">{{ $invoice->tenant->email }}</p>
                            </td>
                            <td class="text-muted fz13">
                                {{ Str::limit($invoice->lease->property->title ?? '—', 25) }}
                            </td>
                            <td class="fw-semibold fz13">
                                ₦{{ number_format($invoice->amount, 0) }}
                            </td>
                            <td class="fz13 {{ $invoice->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
                                {{ $invoice->due_date->format('d M Y') }}
                                @if($invoice->isOverdue())
                                    <br><small>Overdue</small>
                                @endif
                            </td>
                            <td>
                                @if($invoice->isPaid())
                                    <span class="badge bg-success-subtle text-success px-2 py-1 fz12">
                                        Paid
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning px-2 py-1 fz12">
                                        Unpaid
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted fz12">
                                {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <iconify-icon icon="solar:receipt-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No invoices yet</h5>
                                <p class="text-muted mb-3">
                                    Create an invoice to charge a tenant for additional costs.
                                </p>
                                <a href="{{ route('landlord.invoices.create') }}"
                                   class="btn btn-primary btn-sm">
                                    Create First Invoice
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer border-top">
            {{ $invoices->links() }}
        </div>
    @endif
</div>

@endsection
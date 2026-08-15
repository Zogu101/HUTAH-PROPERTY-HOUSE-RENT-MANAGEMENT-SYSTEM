{{--
|--------------------------------------------------------------------------
| Landlord — Create Invoice
|--------------------------------------------------------------------------
| Form to create a new additional invoice for a tenant.
| Route: GET /landlord/invoices/create
| Controller: InvoiceController@create
--}}
@extends('layouts.landlord')

@section('title', 'Create Invoice')
@section('page_title', 'Create Invoice')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.invoices.index') }}">Invoices</a>
    </li>
    <li class="breadcrumb-item active">Create Invoice</li>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-receipt-line me-2 text-primary"></i>
                    New Invoice
                </h4>
            </div>
            <div class="card-body">

                {{-- Validation errors --}}
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('landlord.invoices.store') }}"
                      id="invoiceForm">
                @csrf

                    {{-- Select Tenant via Lease --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="lease_id">
                            Tenant / Property <span class="text-danger">*</span>
                        </label>
                        <select id="lease_id"
                                name="lease_id"
                                class="form-select {{ $errors->has('lease_id') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select tenant —</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}"
                                        {{ old('lease_id') == $lease->id ? 'selected' : '' }}>
                                    {{ $lease->tenant->name }}
                                    — {{ Str::limit($lease->property->title, 35) }}
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($leases->isEmpty())
                            <p class="text-warning small mt-1">
                                <i class="ri-alert-line me-1"></i>
                                No active leases found. You can only invoice tenants with active leases.
                            </p>
                        @endif
                    </div>

                    {{-- Invoice Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="title">
                            Invoice Title <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                               placeholder="e.g. February Electricity Bill, Kitchen Pipe Repair"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="amount">
                            Amount (₦) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="amount"
                                   name="amount"
                                   value="{{ old('amount') }}"
                                   class="form-control {{ $errors->has('amount') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. 8500"
                                   min="100"
                                   step="50"
                                   required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Due Date --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="due_date">
                            Due Date <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               id="due_date"
                               name="due_date"
                               value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}"
                               class="form-control {{ $errors->has('due_date') ? 'is-invalid' : '' }}"
                               min="{{ date('Y-m-d') }}"
                               required>
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="notes">
                            Notes
                            <span class="text-muted fw-normal small">(optional)</span>
                        </label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  class="form-control"
                                  placeholder="e.g. EKEDC bill for February. Receipt available on request.">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit"
                                class="btn btn-primary"
                                id="submitBtn">
                            <i class="ri-send-plane-line me-2"></i>
                            Create & Send Invoice
                        </button>
                        <a href="{{ route('landlord.invoices.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Tips --}}
    <div class="col-xl-5">
        <div class="card bg-primary bg-opacity-10 border-0">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="ri-lightbulb-line me-1 text-primary"></i>
                    When to Use Additional Invoices
                </h6>
                <ul class="text-muted small mb-0" style="padding-left:1.2rem;">
                    <li class="mb-2">Monthly electricity or generator bills</li>
                    <li class="mb-2">Water bill (borehole/estate water)</li>
                    <li class="mb-2">Repair costs the tenant is responsible for</li>
                    <li class="mb-2">Estate service charges not included in rent</li>
                    <li class="mb-2">Any other agreed charge between you and the tenant</li>
                </ul>
                <div class="alert alert-warning p-2 mt-3 mb-0 small">
                    <i class="ri-information-line me-1"></i>
                    The tenant will be notified and can pay through the Hutah platform.
                    A receipt is generated automatically after payment.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('invoiceForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
});
</script>
@endpush
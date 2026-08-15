{{-- FILE: resources/views/landlord/expenses/create.blade.php --}}
@extends('layouts.landlord')
@section('title', 'Log Expense')
@section('page_title', 'Log Property Expense')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.expenses.index') }}">Expenses</a>
    </li>
    <li class="breadcrumb-item active">Log Expense</li>
@endsection
@section('content')

<div class="row">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-wallet-3-line me-2 text-primary"></i>
                    New Expense
                </h4>
            </div>
            <div class="card-body">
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
                      action="{{ route('landlord.expenses.store') }}"
                      enctype="multipart/form-data"
                      id="expenseForm">
                @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="property_id">
                            Property <span class="text-danger">*</span>
                        </label>
                        <select id="property_id" name="property_id"
                                class="form-select {{ $errors->has('property_id') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select property —</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}"
                                        {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                    {{ $property->title }}
                                    ({{ ucfirst($property->status) }})
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="title">
                            Expense Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title') }}"
                               class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Roof Repair, Annual Property Tax"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" for="category">
                                Category <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="category" name="category"
                                   value="{{ old('category') }}"
                                   class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}"
                                   list="categoryList"
                                   placeholder="e.g. Repairs, Tax, Agency Fee"
                                   required>
                            <datalist id="categoryList">
                                @foreach($suggestedCategories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" for="amount">
                                Amount (₦) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">₦</span>
                                <input type="number" id="amount" name="amount"
                                       value="{{ old('amount') }}"
                                       class="form-control {{ $errors->has('amount') ? 'is-invalid' : '' }}"
                                       placeholder="e.g. 150000"
                                       min="1" step="100" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="expense_date">
                            Expense Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="expense_date" name="expense_date"
                               value="{{ old('expense_date', date('Y-m-d')) }}"
                               class="form-control {{ $errors->has('expense_date') ? 'is-invalid' : '' }}"
                               required>
                        @error('expense_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="receipt">
                            Receipt / Proof
                            <span class="text-muted fw-normal small">(optional — PDF, JPG, PNG)</span>
                        </label>
                        <input type="file" id="receipt" name="receipt"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="notes">
                            Notes <span class="text-muted fw-normal small">(optional)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="3" class="form-control"
                                  placeholder="Any additional details about this expense...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="ri-save-line me-2"></i> Save Expense
                        </button>
                        <a href="{{ route('landlord.expenses.index') }}"
                           class="btn btn-outline-secondary">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('expenseForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
});
</script>
@endpush
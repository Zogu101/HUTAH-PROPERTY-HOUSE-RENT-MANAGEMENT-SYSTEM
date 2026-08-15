{{-- FILE: resources/views/landlord/expenses/index.blade.php --}}
@extends('layouts.landlord')
@section('title', 'Expenses')
@section('page_title', 'Property Expenses')
@section('breadcrumb')
    <li class="breadcrumb-item active">Expenses</li>
@endsection
@section('content')

{{-- Filter + Summary --}}
<div class="row mb-4">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('landlord.expenses.index') }}"
                      class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Property</label>
                        <select name="property_id" class="form-select form-select-sm"
                                onchange="this.form.submit()">
                            <option value="">All Properties</option>
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}"
                                        {{ request('property_id') == $prop->id ? 'selected' : '' }}>
                                    {{ Str::limit($prop->title, 30) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Category</label>
                        <select name="category" class="form-select form-select-sm"
                                onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}"
                                        {{ request('category') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">From</label>
                        <input type="date" name="from_date" class="form-control form-control-sm"
                               value="{{ request('from_date') }}"
                               onchange="this.form.submit()">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">To</label>
                        <input type="date" name="to_date" class="form-control form-control-sm"
                               value="{{ request('to_date') }}"
                               onchange="this.form.submit()">
                    </div>
                    @if(request()->hasAny(['property_id','category','from_date','to_date']))
                        <div class="col-md-2">
                            <a href="{{ route('landlord.expenses.index') }}"
                               class="btn btn-outline-secondary btn-sm w-100">Clear</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card text-center h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <p class="text-muted small mb-1">Total Expenses</p>
                <h3 class="fw-bold text-danger mb-2">
                    ₦{{ number_format($totalExpenses, 0) }}
                </h3>
                <a href="{{ route('landlord.expenses.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Log Expense
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Expenses Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Title</th>
                        <th>Property</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Receipt</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>
                                <p class="fw-semibold mb-0 fz13">{{ $expense->title }}</p>
                                @if($expense->notes)
                                    <p class="text-muted fz12 mb-0">
                                        {{ Str::limit($expense->notes, 35) }}
                                    </p>
                                @endif
                            </td>
                            <td class="text-muted fz13">
                                {{ Str::limit($expense->property->title, 25) }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fz12">
                                    {{ $expense->category }}
                                </span>
                            </td>
                            <td class="fw-semibold fz13 text-danger">
                                ₦{{ number_format($expense->amount, 0) }}
                            </td>
                            <td class="text-muted fz13">
                                {{ $expense->expense_date->format('d M Y') }}
                            </td>
                            <td>
                                @if($expense->receipt_path)
                                    <a href="{{ asset('storage/' . $expense->receipt_path) }}"
                                       target="_blank"
                                       class="btn btn-light btn-sm">
                                        <iconify-icon icon="solar:file-download-broken" class="fs-16"></iconify-icon>
                                    </a>
                                @else
                                    <span class="text-muted fz12">—</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST"
                                      action="{{ route('landlord.expenses.destroy', $expense) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-soft-danger btn-sm"
                                            onclick="return confirm('Delete this expense?')">
                                        <iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="fs-16"></iconify-icon>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <iconify-icon icon="solar:wallet-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No expenses logged yet</h5>
                                <a href="{{ route('landlord.expenses.create') }}"
                                   class="btn btn-primary btn-sm mt-2">
                                    Log First Expense
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($expenses->hasPages())
        <div class="card-footer border-top">
            {{ $expenses->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
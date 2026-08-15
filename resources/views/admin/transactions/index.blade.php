{{-- FILE: resources/views/admin/transactions/index.blade.php --}}
@extends('layouts.admin')
@section('title','Transactions')
@section('page_title','Transaction Log')
@section('breadcrumb')<li class="breadcrumb-item active">Transactions</li>@endsection
@section('content')

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 bg-success bg-opacity-10">
            <div class="card-body text-center py-3">
                <p class="text-muted small mb-1">Total Collected (All Time)</p>
                <h3 class="fw-bold text-success mb-0">₦{{ number_format($totalCollected, 0) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-danger bg-opacity-10">
            <div class="card-body text-center py-3">
                <p class="text-muted small mb-1">Overdue Payments</p>
                <h3 class="fw-bold text-danger mb-0">{{ $totalOverdue }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Search by tenant name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['paid','unpaid','overdue'] as $s)
                        <option value="{{ $s }}" {{ request('status')===$s ?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Tenant</th><th>Landlord</th><th>Property</th>
                        <th>Period</th><th>Amount</th><th>Status</th>
                        <th>Gateway</th><th>Paid On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $txn)
                        <tr>
                            <td class="fz13">{{ $txn->tenant->name }}</td>
                            <td class="text-muted fz13">{{ $txn->landlord->name }}</td>
                            <td class="text-muted fz13">
                                {{ Str::limit($txn->lease?->property?->title ?? '—', 25) }}
                            </td>
                            <td class="fw-semibold fz13">{{ $txn->period_label }}</td>
                            <td class="fw-semibold fz13">₦{{ number_format($txn->amount_paid ?: $txn->amount_due, 0) }}</td>
                            <td>
                                @php $pc = ['paid'=>'success','unpaid'=>'warning','overdue'=>'danger']; $c = $pc[$txn->status] ?? 'secondary'; @endphp
                                <span class="badge bg-{{ $c }}-subtle text-{{ $c }} fz12">{{ ucfirst($txn->status) }}</span>
                            </td>
                            <td class="text-muted fz12">{{ ucfirst($txn->payment_gateway ?? '—') }}</td>
                            <td class="text-muted fz12">{{ $txn->paid_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No transactions found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer">{{ $transactions->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
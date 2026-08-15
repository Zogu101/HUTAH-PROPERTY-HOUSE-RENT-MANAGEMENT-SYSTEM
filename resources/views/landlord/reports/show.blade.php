{{--
| File: resources/views/landlord/reports/show.blade.php
| Route: GET /landlord/reports/{property}
--}}
@extends('layouts.landlord')
@section('title', 'Report — ' . $property->title)
@section('page_title', 'Property Financial Report')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.reports.index') }}">Reports</a>
    </li>
    <li class="breadcrumb-item active">{{ Str::limit($property->title, 30) }}</li>
@endsection

@section('content')

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
            <label class="fw-semibold mb-0">Filter by:</label>
            <select name="year" class="form-select" style="width:120px;"
                    onchange="this.form.submit()">
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
            <select name="month" class="form-select" style="width:140px;"
                    onchange="this.form.submit()">
                <option value="">All Months</option>
                @foreach(['01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December'] as $num => $name)
                    <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center border-0 bg-success bg-opacity-10">
            <div class="card-body py-3">
                <p class="text-muted small mb-1">Rent Collected</p>
                <h4 class="text-success fw-bold mb-0">₦{{ number_format($totalCollected, 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center border-0 bg-danger bg-opacity-10">
            <div class="card-body py-3">
                <p class="text-muted small mb-1">Total Expenses</p>
                <h4 class="text-danger fw-bold mb-0">₦{{ number_format($totalExpenses, 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center border-0 bg-primary bg-opacity-10">
            <div class="card-body py-3">
                <p class="text-muted small mb-1">Net Profit</p>
                @php $profit = $totalCollected - $totalExpenses; @endphp
                <h4 class="{{ $profit >= 0 ? 'text-primary' : 'text-danger' }} fw-bold mb-0">
                    ₦{{ number_format($profit, 0) }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-center border-0 bg-warning bg-opacity-10">
            <div class="card-body py-3">
                <p class="text-muted small mb-1">Overdue Amount</p>
                <h4 class="text-warning fw-bold mb-0">₦{{ number_format($overdueAmount, 0) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- Monthly Chart --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Monthly Overview — {{ $year }}</h4>
            </div>
            <div class="card-body">
                <div id="monthlyChart" style="min-height:300px;"></div>
            </div>
        </div>
    </div>

    {{-- Expense by Category --}}
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Expenses by Category</h4>
            </div>
            <div class="card-body p-0">
                @forelse($expenseByCategory as $cat)
                    <div class="d-flex justify-content-between align-items-center
                                px-3 py-2 border-bottom">
                        <span class="fz13">{{ ucfirst($cat->category) }}</span>
                        <span class="fw-semibold text-danger fz13">
                            ₦{{ number_format($cat->total, 0) }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0 fz13">
                        No expenses recorded.
                    </p>
                @endforelse
                <div class="px-3 py-2 bg-light d-flex justify-content-between">
                    <span class="fw-semibold fz13">Total</span>
                    <span class="fw-bold text-danger fz13">
                        ₦{{ number_format($totalExpenses, 0) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment History --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">Rent Payments</h4>
                <span class="badge bg-success-subtle text-success">
                    {{ $payments->count() }} payments
                </span>
            </div>
            <div class="card-body p-0">
                @if($payments->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">
                        No payments in this period.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Tenant</th>
                                    <th>Period</th>
                                    <th>Amount</th>
                                    <th>Paid On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                    <tr>
                                        <td class="ps-3 fz13">
                                            {{ $payment->lease->tenant->name ?? '—' }}
                                        </td>
                                        <td class="fz13 text-muted">
                                            {{ $payment->period_label ?? '—' }}
                                        </td>
                                        <td class="fz13 text-success fw-semibold">
                                            ₦{{ number_format($payment->amount_paid, 0) }}
                                        </td>
                                        <td class="fz13 text-muted">
                                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Expenses List --}}
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">Expenses</h4>
                <a href="{{ route('landlord.expenses.create') }}"
                   class="btn btn-sm btn-outline-danger">
                    + Add Expense
                </a>
            </div>
            <div class="card-body p-0">
                @if($expenses->isEmpty())
                    <p class="text-muted text-center py-4 mb-0 fz13">
                        No expenses in this period.
                    </p>
                @else
                    @foreach($expenses as $expense)
                        <div class="d-flex justify-content-between align-items-start
                                    px-3 py-2 border-bottom">
                            <div>
                                <p class="fz13 fw-semibold mb-0">{{ $expense->title }}</p>
                                <p class="fz12 text-muted mb-0">
                                    {{ ucfirst($expense->category) }}
                                    &middot;
                                    {{ $expense->expense_date->format('d M Y') }}
                                </p>
                            </div>
                            <span class="text-danger fz13 fw-semibold flex-shrink-0 ms-2">
                                ₦{{ number_format($expense->amount, 0) }}
                            </span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const data = @json($monthlyData);

    new ApexCharts(document.getElementById('monthlyChart'), {
        chart: { type: 'bar', height: 300, toolbar: { show: false } },
        series: [
            { name: 'Collected',  data: data.map(d => d.collected) },
            { name: 'Expenses',   data: data.map(d => d.expenses) },
            { name: 'Net Profit', data: data.map(d => d.profit), type: 'line' },
        ],
        xaxis: { categories: data.map(d => d.month) },
        colors: ['#198754', '#dc3545', '#4361ee'],
        plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' } },
        dataLabels: { enabled: false },
        stroke: { width: [0, 0, 3], curve: 'smooth' },
        yaxis: { labels: { formatter: v => '₦' + (v/1000).toFixed(0) + 'k' } },
        tooltip: { y: { formatter: v => '₦' + v.toLocaleString() } },
        legend: { position: 'top' },
    }).render();
});
</script>
@endpush
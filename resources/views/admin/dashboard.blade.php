{{--
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
| Platform-wide overview for the Super Admin.
| Uses the Lahomes template's card, chart, and table styles exactly.
--}}
@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Platform Overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ================================================================
     ROW 1 — 4 STAT CARDS (Lahomes style)
================================================================ --}}
<div class="row">

    {{-- Total Landlords --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:buildings-2-broken"
                                          class="fs-32 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Landlords</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                            {{ $stats['total_landlords'] }}
                            <span class="badge text-success bg-success-subtle fs-12">
                                {{ $stats['active_landlords'] }} active
                            </span>
                        </h3>
                    </div>
                    <div class="col-6">
                        <div id="chart_landlords" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Tenants --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:users-group-two-rounded-broken"
                                          class="fs-32 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Tenants</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                            {{ $stats['total_tenants'] }}
                            <span class="badge text-success bg-success-subtle fs-12">
                                {{ $stats['active_tenants'] }} active
                            </span>
                        </h3>
                    </div>
                    <div class="col-6">
                        <div id="chart_tenants" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Properties --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:home-bold-duotone"
                                          class="fs-32 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Properties</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                            {{ $stats['total_properties'] }}
                            <span class="badge text-primary bg-primary-subtle fs-12">
                                {{ $stats['occupied_properties'] }} occupied
                            </span>
                        </h3>
                    </div>
                    <div class="col-6">
                        <div id="chart_properties" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Revenue --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:money-bag-broken"
                                          class="fs-32 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Monthly Revenue</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                            ₦{{ number_format($stats['monthly_revenue'] / 1000, 0) }}k
                            <span class="badge text-success bg-success-subtle fs-12">
                                <i class="ri-arrow-up-line"></i>This Month
                            </span>
                        </h3>
                    </div>
                    <div class="col-6">
                        <div id="chart_revenue" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ================================================================
     ROW 2 — REVENUE CHART + PLATFORM SUMMARY CARD
================================================================ --}}
<div class="row">

    {{-- Revenue Chart (Lahomes "Sales Analytic" style) --}}
    <div class="col-xl-8">
        <div class="card overflow-hidden">
            <div class="card-header d-flex justify-content-between align-items-center pb-1">
                <div>
                    <h4 class="card-title">Platform Revenue</h4>
                    <p class="text-muted fs-13 mb-0">Monthly rent collected over the last 6 months</p>
                </div>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                       data-bs-toggle="dropdown">
                        Last 6 Months
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="#!" class="dropdown-item">Last 3 Months</a>
                        <a href="#!" class="dropdown-item">Last 6 Months</a>
                        <a href="#!" class="dropdown-item">This Year</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="text-end">
                    <p class="mb-0 fs-18 fw-medium text-dark">
                        <i class="ri-wallet-3-fill"></i>
                        All-Time Revenue:
                        <span class="text-primary fw-bold">
                            ₦{{ number_format($stats['total_revenue'], 0) }}
                        </span>
                    </p>
                </div>
                <div class="apex-charts mt-2" id="revenueChart"></div>
            </div>
            <div class="card-footer p-2 bg-light-subtle text-center">
                <div class="row g-3">
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Total Revenue</p>
                        <p class="text-dark fs-18 fw-medium mb-0">
                            ₦{{ number_format($stats['total_revenue'], 0) }}
                        </p>
                    </div>
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Active Leases</p>
                        <p class="text-dark fs-18 fw-medium mb-0">
                            {{ $stats['active_leases'] }}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted mb-1">Pending Apps</p>
                        <p class="text-dark fs-18 fw-medium mb-0">
                            {{ $stats['pending_applications'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Platform Summary Card (Lahomes blue gradient card style) --}}
    <div class="col-xl-4">

        {{-- Blue summary card --}}
        <div class="card bg-primary bg-gradient mb-3">
            <div class="card-body">
                <h3 class="text-white fw-bold">
                    ₦{{ number_format($stats['monthly_revenue'], 0) }}
                </h3>
                <p class="text-white-50">This Month's Revenue</p>
                <div class="row mt-3 g-2">
                    <div class="col-6">
                        <div class="d-flex gap-2">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-success bg-opacity-50 text-white rounded">
                                    <i class="ri-building-line fs-4"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="text-white fw-medium mb-0">
                                    {{ $stats['available_properties'] }}
                                </h5>
                                <p class="mb-0 text-white-50">Available</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex gap-2">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-warning bg-opacity-50 text-white rounded">
                                    <i class="ri-scales-3-line fs-4"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="text-white fw-medium mb-0">
                                    {{ $stats['open_disputes'] }}
                                </h5>
                                <p class="mb-0 text-white-50">Disputes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Property + Maintenance progress card --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 border-end">
                            <h5 class="card-title mb-0 text-dark fw-medium">Properties</h5>
                            <div class="avatar-md bg-light bg-opacity-50 rounded mx-auto my-3">
                                <iconify-icon icon="solar:home-bold-duotone"
                                              class="fs-32 text-primary avatar-title">
                                </iconify-icon>
                            </div>
                            <h4 class="text-dark fw-medium">{{ $stats['total_properties'] }}</h4>
                            <p class="text-muted">
                                {{ $stats['total_properties'] > 0
                                    ? round(($stats['occupied_properties'] / $stats['total_properties']) * 100)
                                    : 0 }}% Occupied
                            </p>
                            <div class="progress mt-3" style="height:10px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                     role="progressbar"
                                     style="width:{{ $stats['total_properties'] > 0 ? round(($stats['occupied_properties'] / $stats['total_properties']) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3">
                            <h5 class="card-title mb-0 text-dark fw-medium">Maintenance</h5>
                            <div class="avatar-md bg-light bg-opacity-50 rounded mx-auto my-3">
                                <iconify-icon icon="solar:tools-bold-duotone"
                                              class="fs-32 text-warning avatar-title">
                                </iconify-icon>
                            </div>
                            <h4 class="text-dark fw-medium">{{ $stats['open_maintenance'] }}</h4>
                            <p class="text-muted">Open Requests</p>
                            <div class="progress mt-3" style="height:10px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                     role="progressbar"
                                     style="width:{{ $stats['open_maintenance'] > 0 ? min(100, $stats['open_maintenance'] * 10) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer border-top mt-1">
                <a href="{{ route('admin.properties.index') }}"
                   class="link-dark fw-medium">
                    View All Properties <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        </div>

    </div>
</div>

{{-- ================================================================
     ROW 3 — RECENT SIGNUPS + OPEN DISPUTES
================================================================ --}}
<div class="row">

    {{-- Recent User Signups --}}
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Recent Registrations</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.landlords.index') }}"
                       class="btn btn-sm btn-outline-light rounded">
                        View Landlords
                    </a>
                    <a href="{{ route('admin.tenants.index') }}"
                       class="btn btn-sm btn-outline-light rounded">
                        View Tenants
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle d-flex align-items-center
                                                        justify-content-center text-white fw-bold flex-shrink-0"
                                                 style="width:34px;height:34px;font-size:13px;
                                                        background:{{ $user->isLandlord() ? '#0d6efd' : '#198754' }};">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold fz13">{{ $user->name }}</p>
                                                <p class="mb-0 text-muted fz12">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->isLandlord() ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }} px-2 py-1 fz12">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->is_banned)
                                            <span class="badge bg-danger-subtle text-danger fz12">Banned</span>
                                        @elseif(!$user->is_active)
                                            <span class="badge bg-warning-subtle text-warning fz12">Suspended</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success fz12">Active</span>
                                        @endif
                                    </td>
                                    <td class="text-muted fz12">
                                        {{ $user->created_at->diffForHumans() }}
                                    </td>
                                    <td>
                                        @if($user->isLandlord())
                                            <a href="{{ route('admin.landlords.show', $user) }}"
                                               class="btn btn-light btn-sm">View</a>
                                        @else
                                            <a href="{{ route('admin.tenants.show', $user) }}"
                                               class="btn btn-light btn-sm">View</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No users yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Open Disputes + Recent Transactions --}}
    <div class="col-xl-5">

        {{-- Open Disputes --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Open Disputes</h4>
                <a href="{{ route('admin.disputes.index') }}"
                   class="btn btn-sm btn-outline-light rounded">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentDisputes as $dispute)
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div>
                            <p class="fw-semibold text-dark mb-0 fz13">
                                {{ Str::limit($dispute->title, 35) }}
                            </p>
                            <p class="text-muted fz12 mb-0">
                                {{ $dispute->raisedBy->name }}
                                vs {{ $dispute->against->name }}
                            </p>
                        </div>
                        <a href="{{ route('admin.disputes.show', $dispute) }}"
                           class="btn btn-danger btn-sm">
                            Review
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="ri-scales-3-line fs-32 d-block mb-2"></i>
                        No open disputes
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Transactions --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Recent Transactions</h4>
                <a href="{{ route('admin.transactions.index') }}"
                   class="btn btn-sm btn-outline-light rounded">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentTransactions as $txn)
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div>
                            <p class="fw-semibold text-dark mb-0 fz13">
                                {{ $txn->tenant->name }}
                            </p>
                            <p class="text-muted fz12 mb-0">
                                {{ $txn->period_label }}
                                · {{ $txn->paid_at?->format('d M Y') }}
                            </p>
                        </div>
                        <span class="fw-semibold text-success fz13">
                            ₦{{ number_format($txn->amount_paid, 0) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted fz13">
                        No transactions yet
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * Shared sparkline options for the 4 stat cards.
     * These are small inline charts matching the Lahomes template style.
     */
    const sparklineDefaults = {
        chart: { type: 'area', height: 60, sparkline: { enabled: true } },
        stroke: { width: 2, curve: 'smooth' },
        fill: { opacity: 0.1 },
        tooltip: { fixed: { enabled: false }, x: { show: false }, marker: { show: false } },
    };

    // Landlords sparkline
    new ApexCharts(document.querySelector('#chart_landlords'), {
        ...sparklineDefaults,
        series: [{ data: [3,5,4,6,{{ $stats['active_landlords'] }},{{ $stats['total_landlords'] }}] }],
        colors: ['#0d6efd'],
    }).render();

    // Tenants sparkline
    new ApexCharts(document.querySelector('#chart_tenants'), {
        ...sparklineDefaults,
        series: [{ data: [2,4,6,8,{{ $stats['active_tenants'] }},{{ $stats['total_tenants'] }}] }],
        colors: ['#198754'],
    }).render();

    // Properties sparkline
    new ApexCharts(document.querySelector('#chart_properties'), {
        ...sparklineDefaults,
        series: [{ data: [1,2,3,{{ $stats['available_properties'] }},{{ $stats['occupied_properties'] }},{{ $stats['total_properties'] }}] }],
        colors: ['#fd7e14'],
    }).render();

    // Revenue sparkline
    new ApexCharts(document.querySelector('#chart_revenue'), {
        ...sparklineDefaults,
        series: [{ data: {!! json_encode(array_slice($chartData['revenue'], -6)) !!} }],
        colors: ['#0dcaf0'],
        yaxis: { labels: { formatter: v => '₦' + (v/1000).toFixed(0) + 'k' } },
    }).render();

    /*
     * Main Revenue Bar Chart
     * Shows monthly platform revenue for last 6 months.
     */
    new ApexCharts(document.querySelector('#revenueChart'), {
        chart: {
            type: 'bar',
            height: 280,
            toolbar: { show: false },
        },
        series: [
            {
                name: 'Revenue (₦)',
                data: {!! json_encode($chartData['revenue']) !!},
            },
            {
                name: 'New Leases',
                type: 'line',
                data: {!! json_encode($chartData['leases']) !!},
            }
        ],
        xaxis: {
            categories: {!! json_encode($chartData['months']) !!},
        },
        colors: ['#0d6efd', '#fd7e14'],
        plotOptions: {
            bar: { borderRadius: 4, columnWidth: '50%' }
        },
        dataLabels: { enabled: false },
        legend: { position: 'top' },
        yaxis: [
            {
                labels: { formatter: v => '₦' + (v/1000).toFixed(0) + 'k' }
            },
            {
                opposite: true,
                labels: { formatter: v => v + ' leases' }
            }
        ],
        tooltip: {
            y: [
                { formatter: v => '₦' + v.toLocaleString() },
                { formatter: v => v + ' new leases' }
            ]
        }
    }).render();

});
</script>
@endpush
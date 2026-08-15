{{--
| File: resources/views/landlord/reports/index.blade.php
| Route: GET /landlord/reports
--}}
@extends('layouts.landlord')
@section('title', 'Financial Reports')
@section('page_title', 'Financial Reports')
@section('breadcrumb')
    <li class="breadcrumb-item active">Financial Reports</li>
@endsection

@section('content')

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0" style="background:linear-gradient(135deg,#2ec4b6,#0a9396);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <iconify-icon icon="solar:money-bag-bold-duotone"
                              class="text-white fs-36"></iconify-icon>
                <div>
                    <p class="text-white-50 mb-0 small">Total Collected</p>
                    <h4 class="text-white fw-bold mb-0">
                        ₦{{ number_format($totals['collected'], 0) }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0" style="background:linear-gradient(135deg,#f77f00,#d62828);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <iconify-icon icon="solar:bill-list-bold-duotone"
                              class="text-white fs-36"></iconify-icon>
                <div>
                    <p class="text-white-50 mb-0 small">Total Expenses</p>
                    <h4 class="text-white fw-bold mb-0">
                        ₦{{ number_format($totals['expenses'], 0) }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0" style="background:linear-gradient(135deg,#4361ee,#3a0ca3);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <iconify-icon icon="solar:chart-bold-duotone"
                              class="text-white fs-36"></iconify-icon>
                <div>
                    <p class="text-white-50 mb-0 small">Net Profit</p>
                    <h4 class="text-white fw-bold mb-0">
                        ₦{{ number_format($totals['profit'], 0) }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Properties Table --}}
<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">
            <iconify-icon icon="solar:buildings-bold-duotone"
                          class="me-2 text-primary fs-20"></iconify-icon>
            Per-Property Breakdown
        </h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Property</th>
                        <th>Status</th>
                        <th>Collected</th>
                        <th>Expenses</th>
                        <th>Net Profit</th>
                        <th>Overdue</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td class="ps-3">
                                <p class="fw-semibold mb-0">
                                    {{ Str::limit($property->title, 35) }}
                                </p>
                                <p class="text-muted small mb-0">
                                    {{ $property->city }}, {{ $property->state }}
                                </p>
                            </td>
                            <td>
                                <span class="badge
                                    @if($property->status === 'available') bg-success-subtle text-success
                                    @elseif($property->status === 'occupied') bg-primary-subtle text-primary
                                    @elseif($property->status === 'draft') bg-warning-subtle text-warning
                                    @else bg-secondary-subtle text-secondary @endif">
                                    {{ ucfirst($property->status) }}
                                </span>
                            </td>
                            <td class="text-success fw-semibold">
                                ₦{{ number_format($property->total_collected, 0) }}
                            </td>
                            <td class="text-danger">
                                ₦{{ number_format($property->total_expenses, 0) }}
                            </td>
                            <td class="fw-bold {{ $property->net_profit >= 0 ? 'text-success' : 'text-danger' }}">
                                ₦{{ number_format($property->net_profit, 0) }}
                            </td>
                            <td>
                                @if($property->overdue_count > 0)
                                    <span class="badge bg-danger-subtle text-danger">
                                        {{ $property->overdue_count }} overdue
                                    </span>
                                @else
                                    <span class="text-muted small">None</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('landlord.reports.show', $property) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <iconify-icon icon="solar:chart-2-broken"
                                                  class="me-1"></iconify-icon>
                                    View Report
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No properties found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
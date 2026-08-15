{{--
|--------------------------------------------------------------------------
| Landlord — All Leases
|--------------------------------------------------------------------------
| Shows all leases across the landlord's properties.
| Route: GET /landlord/leases
| Controller: LeaseController@landlordIndex
--}}
@extends('layouts.landlord')

@section('title', 'My Leases')
@section('page_title', 'Lease Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Leases</li>
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">All Leases</h4>
        {{-- Summary badge --}}
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $leases->total() }} total
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Property</th>
                        <th>Tenant</th>
                        <th>Rent</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leases as $lease)
                        <tr>
                            {{-- Property --}}
                            <td>
                                <p class="mb-0 fw-semibold text-dark fz13">
                                    {{ Str::limit($lease->property->title, 35) }}
                                </p>
                                <p class="mb-0 text-muted fz12">
                                    {{ $lease->property->city }},
                                    {{ $lease->property->state }}
                                </p>
                            </td>

                            {{-- Tenant --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    {{-- Avatar initial --}}
                                    <div class="rounded-circle bg-primary d-flex align-items-center
                                                justify-content-center text-white fw-bold flex-shrink-0"
                                         style="width:32px;height:32px;font-size:12px;">
                                        {{ strtoupper(substr($lease->tenant->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold fz13">{{ $lease->tenant->name }}</p>
                                        <p class="mb-0 text-muted fz12">{{ $lease->tenant->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Rent --}}
                            <td class="fw-semibold fz13">
                                ₦{{ number_format($lease->rent_amount, 0) }}
                                <br>
                                <span class="text-muted fw-normal fz12">
                                    {{ ucfirst(str_replace('_', '-', $lease->rent_frequency)) }}
                                </span>
                            </td>

                            {{-- Start Date --}}
                            <td class="text-muted fz13">
                                {{ $lease->start_date->format('d M Y') }}
                            </td>

                            {{-- End Date --}}
                            <td class="fz13 {{ $lease->isExpiringSoon(60) ? 'text-warning fw-semibold' : 'text-muted' }}">
                                {{ $lease->end_date->format('d M Y') }}
                                @if($lease->isExpiringSoon(60) && $lease->isActive())
                                    <br>
                                    <span class="fz11 text-warning">
                                        {{ $lease->daysUntilExpiry() }} days left
                                    </span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                @php
                                    $statusConfig = [
                                        'active'     => ['color' => 'success', 'label' => 'Active'],
                                        'expired'    => ['color' => 'secondary', 'label' => 'Expired'],
                                        'terminated' => ['color' => 'danger', 'label' => 'Terminated'],
                                    ];
                                    $sc = $statusConfig[$lease->status] ?? $statusConfig['expired'];
                                @endphp
                                <span class="badge bg-{{ $sc['color'] }}-subtle
                                             text-{{ $sc['color'] }} px-2 py-1 fz12">
                                    {{ $sc['label'] }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('landlord.leases.show', $lease) }}"
                                       class="btn btn-primary btn-sm">
                                        View
                                    </a>
                                    <a href="{{ route('landlord.leases.pdf', $lease) }}"
                                       class="btn btn-light btn-sm"
                                       title="Download PDF">
                                        <iconify-icon icon="solar:file-download-broken" class="fs-16"></iconify-icon>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <iconify-icon icon="solar:document-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No leases yet</h5>
                                <p class="text-muted mb-0">
                                    Leases are created automatically when you approve a rental application.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($leases->hasPages())
        <div class="card-footer border-top">
            {{ $leases->links() }}
        </div>
    @endif
</div>

@endsection
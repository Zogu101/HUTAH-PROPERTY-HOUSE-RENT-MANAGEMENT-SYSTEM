{{--
|--------------------------------------------------------------------------
| Landlord — All Maintenance Requests
|--------------------------------------------------------------------------
| Route: GET /landlord/maintenance
| Controller: MaintenanceController@landlordIndex
--}}
@extends('layouts.landlord')

@section('title', 'Maintenance Requests')
@section('page_title', 'Maintenance Requests')

@section('breadcrumb')
    <li class="breadcrumb-item active">Maintenance</li>
@endsection

@section('content')

{{-- Filter Bar --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('landlord.maintenance.index') }}"
              class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['submitted','acknowledged','in_progress','resolved','closed','disputed'] as $s)
                        <option value="{{ $s }}"
                                {{ request('status') === $s ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Priority</label>
                <select name="priority" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <option value="">All Priorities</option>
                    @foreach(['emergency','high','medium','low'] as $p)
                        <option value="{{ $p }}"
                                {{ request('priority') === $p ? 'selected' : '' }}>
                            {{ ucfirst($p) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if(request()->hasAny(['status','priority']))
                <div class="col-md-2">
                    <a href="{{ route('landlord.maintenance.index') }}"
                       class="btn btn-outline-secondary btn-sm w-100">
                        Clear
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Requests Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Issue</th>
                        <th>Tenant</th>
                        <th>Property</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Reported</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td>
                                <p class="fw-semibold text-dark mb-0 fz13">
                                    {{ Str::limit($request->title, 35) }}
                                </p>
                                <p class="text-muted fz12 mb-0">
                                    {{ ucfirst($request->category) }}
                                </p>
                            </td>
                            <td class="fz13">{{ $request->tenant->name }}</td>
                            <td class="text-muted fz13">
                                {{ Str::limit($request->property->title, 25) }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $request->priorityColor() }}-subtle
                                             text-{{ $request->priorityColor() }} px-2 py-1 fz12">
                                    {{ ucfirst($request->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $request->statusColor() }}-subtle
                                             text-{{ $request->statusColor() }} px-2 py-1 fz12">
                                    {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>
                            <td class="text-muted fz12">
                                {{ $request->created_at->diffForHumans() }}
                            </td>
                            <td>
                                <a href="{{ route('landlord.maintenance.show', $request) }}"
                                   class="btn btn-primary btn-sm">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <iconify-icon icon="solar:tools-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No maintenance requests</h5>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
        <div class="card-footer border-top">{{ $requests->withQueryString()->links() }}</div>
    @endif
</div>

@endsection
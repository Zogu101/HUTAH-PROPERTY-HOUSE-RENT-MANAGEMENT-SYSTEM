{{-- FILE: resources/views/admin/users/tenants.blade.php --}}
@extends('layouts.admin')
@section('title','Tenants')
@section('page_title','Tenants')
@section('breadcrumb')<li class="breadcrumb-item active">Tenants</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.tenants.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name or email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active"    {{ request('status')==='active'    ?'selected':'' }}>Active</option>
                    <option value="suspended" {{ request('status')==='suspended' ?'selected':'' }}>Suspended</option>
                    <option value="banned"    {{ request('status')==='banned'    ?'selected':'' }}>Banned</option>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
            @if(request()->hasAny(['search','status']))
                <div class="col-md-2">
                    <a href="{{ route('admin.tenants.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Tenant</th><th>Phone</th><th>Applications</th>
                        <th>Leases</th><th>Status</th><th>Joined</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-success d-flex align-items-center
                                                justify-content-center text-white fw-bold flex-shrink-0"
                                         style="width:34px;height:34px;font-size:13px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold fz13">{{ $user->name }}</p>
                                        <p class="mb-0 text-muted fz12">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted fz13">{{ $user->phone ?? '—' }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $user->applications_count }}</span></td>
                            <td><span class="badge bg-success-subtle text-success">{{ $user->tenant_leases_count }}</span></td>
                            <td>
                                @if($user->is_banned)
                                    <span class="badge bg-danger-subtle text-danger fz12">Banned</span>
                                @elseif(!$user->is_active)
                                    <span class="badge bg-warning-subtle text-warning fz12">Suspended</span>
                                @else
                                    <span class="badge bg-success-subtle text-success fz12">Active</span>
                                @endif
                            </td>
                            <td class="text-muted fz12">{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.tenants.show', $user) }}" class="btn btn-light btn-sm">View</a>
                                    @if($user->is_active && !$user->is_banned)
                                        <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                            @csrf
                                            <button class="btn btn-warning btn-sm"
                                                    onclick="return confirm('Suspend?')">Suspend</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.reactivate', $user) }}">
                                            @csrf
                                            <button class="btn btn-success btn-sm">Reactivate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No tenants found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer">{{ $users->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
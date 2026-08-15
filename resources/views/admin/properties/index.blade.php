{{-- FILE: resources/views/admin/properties/index.blade.php --}}
@extends('layouts.admin')
@section('title','All Properties')
@section('page_title','All Properties')
@section('breadcrumb')<li class="breadcrumb-item active">Properties</li>@endsection
@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.properties.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Search title, city, state..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['available','occupied','draft','unavailable'] as $s)
                        <option value="{{ $s }}" {{ request('status')===$s ?'selected':'' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
            @if(request()->hasAny(['search','status']))
                <div class="col-md-2">
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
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
                        <th>Property</th><th>Landlord</th><th>Location</th>
                        <th>Rent</th><th>Apps</th><th>Status</th><th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td>
                                <p class="fw-semibold mb-0 fz13">{{ Str::limit($property->title, 35) }}</p>
                                <p class="text-muted fz12 mb-0">{{ $property->property_type }}</p>
                            </td>
                            <td class="fz13">{{ $property->landlord->name }}</td>
                            <td class="text-muted fz13">{{ $property->city }}, {{ $property->state }}</td>
                            <td class="fw-semibold fz13">{{ $property->formattedRent() }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $property->applications_count }}</span></td>
                            <td>
                                @php $sc = ['available'=>['success','Available'],'occupied'=>['primary','Occupied'],'draft'=>['warning','Draft'],'unavailable'=>['secondary','Unavailable']]; $c = $sc[$property->status] ?? ['secondary','Unknown']; @endphp
                                <span class="badge bg-{{ $c[0] }}-subtle text-{{ $c[0] }} px-2 py-1 fz12">{{ $c[1] }}</span>
                            </td>
                            <td class="text-muted fz12">{{ $property->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No properties found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($properties->hasPages())
        <div class="card-footer">{{ $properties->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
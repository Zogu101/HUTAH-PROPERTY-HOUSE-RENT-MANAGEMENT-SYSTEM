{{-- FILE: resources/views/admin/disputes/index.blade.php --}}
@extends('layouts.admin')
@section('title','Disputes')
@section('page_title','Disputes')
@section('breadcrumb')<li class="breadcrumb-item active">Disputes</li>@endsection
@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('admin.disputes.index') }}" class="d-flex gap-2 align-items-center">
            <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach(['open','in_review','resolved','closed'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ?'selected':'' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>
            @if(request('status'))
                <a href="{{ route('admin.disputes.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Title</th><th>Raised By</th><th>Against</th>
                        <th>Property</th><th>Status</th><th>Date</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($disputes as $dispute)
                        <tr>
                            <td class="fw-semibold fz13">{{ Str::limit($dispute->title, 35) }}</td>
                            <td class="fz13">{{ $dispute->raisedBy->name }}</td>
                            <td class="fz13">{{ $dispute->against->name }}</td>
                            <td class="text-muted fz13">
                                {{ Str::limit($dispute->lease?->property?->title ?? '—', 25) }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $dispute->statusColor() }}-subtle
                                             text-{{ $dispute->statusColor() }} px-2 py-1 fz12">
                                    {{ ucfirst(str_replace('_',' ',$dispute->status)) }}
                                </span>
                            </td>
                            <td class="text-muted fz12">{{ $dispute->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.disputes.show', $dispute) }}"
                                   class="btn btn-primary btn-sm">Review</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No disputes</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($disputes->hasPages())
        <div class="card-footer">{{ $disputes->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
{{-- FILE: resources/views/admin/announcements/index.blade.php --}}
@extends('layouts.admin')
@section('title','Announcements')
@section('page_title','Announcements')
@section('breadcrumb')<li class="breadcrumb-item active">Announcements</li>@endsection
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
        <i class="ri-add-line me-1"></i> New Announcement
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="bg-light-subtle">
                    <tr><th>Title</th><th>Audience</th><th>Sent By</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($announcements as $ann)
                        <tr>
                            <td>
                                <p class="fw-semibold mb-0 fz13">{{ $ann->title }}</p>
                                <p class="text-muted fz12 mb-0">{{ Str::limit($ann->body, 60) }}</p>
                            </td>
                            <td><span class="badge bg-primary-subtle text-primary fz12">{{ $ann->audienceLabel() }}</span></td>
                            <td class="fz13">{{ $ann->createdBy->name }}</td>
                            <td>
                                @if($ann->is_sent)
                                    <span class="badge bg-success-subtle text-success fz12">Sent</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning fz12">Draft</span>
                                @endif
                            </td>
                            <td class="text-muted fz12">{{ $ann->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No announcements yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($announcements->hasPages())
        <div class="card-footer">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
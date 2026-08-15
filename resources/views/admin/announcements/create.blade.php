{{-- FILE: resources/views/admin/announcements/create.blade.php --}}
@extends('layouts.admin')
@section('title','New Announcement')
@section('page_title','New Announcement')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}">Announcements</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="row">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Compose Announcement</h4></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Scheduled Maintenance Notice" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="target_audience">
                            Target Audience <span class="text-danger">*</span>
                        </label>
                        <select id="target_audience" name="target_audience"
                                class="form-select {{ $errors->has('target_audience') ? 'is-invalid' : '' }}" required>
                            <option value="">— Select —</option>
                            <option value="all"       {{ old('target_audience')==='all'       ?'selected':'' }}>Everyone (All Users)</option>
                            <option value="landlords" {{ old('target_audience')==='landlords' ?'selected':'' }}>Landlords Only</option>
                            <option value="tenants"   {{ old('target_audience')==='tenants'   ?'selected':'' }}>Tenants Only</option>
                        </select>
                        @error('target_audience')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="body">Message <span class="text-danger">*</span></label>
                        <textarea id="body" name="body" rows="6"
                                  class="form-control {{ $errors->has('body') ? 'is-invalid' : '' }}"
                                  placeholder="Write your announcement message here...">{{ old('body') }}</textarea>
                        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-send-plane-line me-2"></i> Send Announcement
                        </button>
                        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card bg-primary bg-opacity-10 border-0">
            <div class="card-body">
                <h6 class="fw-semibold mb-3"><i class="ri-information-line me-1 text-primary"></i> Announcement Tips</h6>
                <ul class="text-muted small mb-0" style="padding-left:1.2rem;">
                    <li class="mb-2">Keep titles short and descriptive</li>
                    <li class="mb-2">Be clear about any action required from users</li>
                    <li class="mb-2">Include dates and times for scheduled events</li>
                    <li>Target the right audience to avoid unnecessary notifications</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
{{-- FILE: resources/views/admin/settings/index.blade.php --}}
@extends('layouts.admin')
@section('title','Platform Settings')
@section('page_title','Platform Settings')
@section('breadcrumb')<li class="breadcrumb-item active">Settings</li>@endsection
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<div class="row g-4">
    @forelse($settings as $group => $groupSettings)
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0 text-capitalize">
                        <i class="ri-settings-4-line me-2 text-primary"></i>
                        {{ ucfirst($group) }} Settings
                    </h4>
                </div>
                <div class="card-body">
                    @foreach($groupSettings as $setting)
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="setting_{{ $setting->key }}">
                                {{ $setting->key }}
                            </label>
                            @if(strlen($setting->value ?? '') > 50)
                                <textarea id="setting_{{ $setting->key }}"
                                          name="settings[{{ $setting->key }}]"
                                          class="form-control"
                                          rows="3">{{ old("settings.{$setting->key}", $setting->value) }}</textarea>
                            @else
                                <input type="text"
                                       id="setting_{{ $setting->key }}"
                                       name="settings[{{ $setting->key }}]"
                                       value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                       class="form-control">
                            @endif
                            @if($setting->description)
                                <p class="text-muted small mt-1 mb-0">{{ $setting->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <iconify-icon icon="solar:settings-broken" class="fs-48 text-muted d-block mb-3"></iconify-icon>
                    <h5 class="text-muted">No settings configured yet</h5>
                    <p class="text-muted mb-0">Run the SettingsSeeder to populate default settings.</p>
                    <code class="d-block mt-2">php artisan db:seed --class=SettingsSeeder</code>
                </div>
            </div>
        </div>
    @endforelse
</div>
@if($settings->isNotEmpty())
    <div class="row mt-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="ri-save-line me-2"></i> Save All Settings
            </button>
        </div>
    </div>
@endif
</form>
@endsection
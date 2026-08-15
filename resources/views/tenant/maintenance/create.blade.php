{{--
|--------------------------------------------------------------------------
| Tenant — Submit Maintenance Request
|--------------------------------------------------------------------------
| Route: GET /tenant/maintenance/create
| Controller: MaintenanceController@create
--}}
@extends('layouts.tenant')

@section('title', 'Report Maintenance Issue')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Report an Issue</h2>
            <p class="text">
                Describe the problem clearly and add photos to help your landlord understand it.
            </p>
        </div>
    </div>
</div>

<div class="row">

    {{-- Form --}}
    <div class="col-xl-8">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">

            {{-- Validation errors --}}
            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('tenant.maintenance.store') }}"
                  enctype="multipart/form-data"
                  id="maintenanceForm">
            @csrf

                {{-- Issue Title --}}
                <div class="mb-3">
                    <label class="form-label fw600 dark-color" for="title">
                        Issue Title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                           placeholder="e.g. Leaking kitchen pipe, No power in bedroom"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">

                    {{-- Category --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw600 dark-color" for="category">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select id="category"
                                name="category"
                                class="form-select {{ $errors->has('category') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select category —</option>
                            @foreach([
                                'plumbing'     => '🔧 Plumbing (pipes, drains, taps)',
                                'electrical'   => '⚡ Electrical (power, sockets, lights)',
                                'structural'   => '🏠 Structural (walls, roof, doors)',
                                'appliance'    => '📦 Appliance (AC, fridge, cooker)',
                                'pest_control' => '🐛 Pest Control (insects, rodents)',
                                'cleaning'     => '🧹 Cleaning & Waste',
                                'security'     => '🔒 Security (locks, gate, CCTV)',
                                'other'        => '❓ Other',
                            ] as $val => $label)
                                <option value="{{ $val }}"
                                        {{ old('category') === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Priority --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw600 dark-color" for="priority">
                            Priority <span class="text-danger">*</span>
                        </label>
                        <select id="priority"
                                name="priority"
                                class="form-select {{ $errors->has('priority') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select priority —</option>
                            <option value="low"       {{ old('priority') === 'low'       ? 'selected' : '' }}>
                                🟢 Low — Can wait (cosmetic issues)
                            </option>
                            <option value="medium"    {{ old('priority') === 'medium'    ? 'selected' : '' }}>
                                🟡 Medium — Needs attention this week
                            </option>
                            <option value="high"      {{ old('priority') === 'high'      ? 'selected' : '' }}>
                                🟠 High — Affects daily living
                            </option>
                            <option value="emergency" {{ old('priority') === 'emergency' ? 'selected' : '' }}>
                                🔴 Emergency — Dangerous / Urgent
                            </option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label fw600 dark-color" for="description">
                        Description <span class="text-danger">*</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="5"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Describe the problem in detail — when it started, how severe it is, what you have already tried, etc."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text fz12 mt-1 mb-0">Minimum 20 characters. Be as detailed as possible.</p>
                    @enderror
                </div>

                {{-- Photo Upload --}}
                <div class="mb-4">
                    <label class="form-label fw600 dark-color">
                        Photos
                        <span class="fw400 text-muted small">(optional, up to 5)</span>
                    </label>

                    {{-- Drop zone --}}
                    <div id="photoDropZone"
                         class="border rounded p-4 text-center mb-2"
                         style="border: 2px dashed #dee2e6 !important; cursor: pointer;"
                         onclick="document.getElementById('photoInput').click()"
                         ondragover="event.preventDefault(); this.style.borderColor='#e56a00';"
                         ondragleave="this.style.borderColor='#dee2e6';"
                         ondrop="handleDrop(event)">
                        <i class="flaticon-upload fz30 text-muted d-block mb-2"></i>
                        <p class="text fz13 mb-0">Click to upload or drag & drop photos here</p>
                        <p class="text fz12 text-muted mb-0">JPG, PNG, WEBP — Max 5MB each</p>
                    </div>

                    <input type="file"
                           id="photoInput"
                           name="photos[]"
                           multiple
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="d-none"
                           onchange="previewPhotos(this)">

                    {{-- Photo previews --}}
                    <div id="photoPreviewGrid" class="row g-2 mt-2" style="display:none !important;"></div>
                    <p class="text fz12 mt-1 mb-0" id="photoCount"></p>
                </div>

                <div class="d-grid">
                    <button type="submit"
                            class="ud-btn btn-thm bdrs60"
                            id="submitBtn">
                        Submit Request <i class="fal fa-arrow-right-long"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Property Info --}}
    <div class="col-xl-4">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
            <h5 class="title fz16 mb20">Property</h5>
            <div class="rounded overflow-hidden mb-3" style="height:120px;">
                <img src="{{ $lease->property->getCoverPhotoUrl() }}"
                     alt=""
                     class="w-100 h-100"
                     style="object-fit:cover;">
            </div>
            <p class="fw600 dark-color fz14 mb5">{{ $lease->property->title }}</p>
            <p class="text fz13 mb0">
                <i class="flaticon-pin mr5"></i>
                {{ $lease->property->city }}, {{ $lease->property->state }}
            </p>
        </div>

        {{-- Priority Guide --}}
        <div class="ps-widget bdrs12 p20 mb30"
             style="background:#fff8f0;border:1px solid #ffe4cc;">
            <h6 class="fw600 mb15" style="color:#e56a00;">
                ℹ️ Priority Guide
            </h6>
            <div class="fz13">
                <p class="mb-1"><span class="fw600">🔴 Emergency:</span> Gas leak, flooding, no power, broken locks</p>
                <p class="mb-1"><span class="fw600">🟠 High:</span> No running water, broken window, pest infestation</p>
                <p class="mb-1"><span class="fw600">🟡 Medium:</span> Broken appliance, slow drain, minor leak</p>
                <p class="mb-0"><span class="fw600">🟢 Low:</span> Paint peeling, cosmetic damage, minor repairs</p>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
let selectedFiles = [];

function previewPhotos(input) {
    const files = Array.from(input.files);
    if (files.length + selectedFiles.length > 5) {
        alert('Maximum 5 photos allowed.');
        input.value = '';
        return;
    }
    selectedFiles = [...selectedFiles, ...files];
    renderPreviews();
}

function handleDrop(event) {
    event.preventDefault();
    event.currentTarget.style.borderColor = '#dee2e6';
    const files = Array.from(event.dataTransfer.files)
        .filter(f => ['image/jpeg','image/png','image/jpg','image/webp'].includes(f.type));
    if (files.length + selectedFiles.length > 5) {
        alert('Maximum 5 photos allowed.'); return;
    }
    selectedFiles = [...selectedFiles, ...files];
    renderPreviews();
}

function renderPreviews() {
    const grid  = document.getElementById('photoPreviewGrid');
    const count = document.getElementById('photoCount');
    grid.innerHTML = '';
    if (!selectedFiles.length) { grid.style.display='none'; count.textContent=''; return; }
    grid.style.display = '';
    count.textContent  = selectedFiles.length + ' photo(s) selected';
    selectedFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = e => {
            const col = document.createElement('div');
            col.className = 'col-4';
            col.innerHTML = `
                <div class="position-relative rounded overflow-hidden" style="height:80px;">
                    <img src="${e.target.result}" class="w-100 h-100" style="object-fit:cover;">
                    <button type="button" onclick="removePhoto(${index})"
                            class="position-absolute top-0 end-0 btn btn-danger btn-sm m-1 p-0"
                            style="width:20px;height:20px;font-size:11px;">&times;</button>
                </div>`;
            grid.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('photoInput').files = dt.files;
}

function removePhoto(index) {
    selectedFiles.splice(index, 1);
    renderPreviews();
}

document.getElementById('maintenanceForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
});
</script>
@endpush
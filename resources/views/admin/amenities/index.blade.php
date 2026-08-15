{{--
|--------------------------------------------------------------------------
| Admin — Amenities & Categories Management
|--------------------------------------------------------------------------
| File: resources/views/admin/amenities/index.blade.php
| Route: GET /admin/amenities → name('admin.amenities.index')
|
| FEATURES:
|   - View all amenities grouped by category
|   - Add new amenity (inline modal)
|   - Edit amenity name, icon, category
|   - Toggle active/inactive
|   - Delete amenity (with protection if in use)
|   - Each category shown as a coloured section card
--}}
@extends('layouts.admin')

@section('title', 'Amenities & Categories')
@section('page_title', 'Amenities & Categories')

@section('breadcrumb')
    <li class="breadcrumb-item active">Amenities</li>
@endsection

@section('content')

{{-- ================================================================
     FLASH MESSAGES
================================================================ --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <iconify-icon icon="solar:check-circle-bold"
                      class="me-2 fs-16 align-middle"></iconify-icon>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <iconify-icon icon="solar:close-circle-bold"
                      class="me-2 fs-16 align-middle"></iconify-icon>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================================================================
     TOP STATS BAR
================================================================ --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="card border-0 h-100"
             style="background:linear-gradient(135deg,#4361ee,#3a0ca3);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center
                             flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.15);">
                    <iconify-icon icon="solar:tag-bold-duotone"
                                  class="text-white fs-22"></iconify-icon>
                </div>
                <div>
                    <p class="text-white-50 mb-0" style="font-size:12px;">Total Amenities</p>
                    <h4 class="text-white fw-bold mb-0">{{ $amenities->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 h-100"
             style="background:linear-gradient(135deg,#2ec4b6,#0a9396);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center
                             flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.15);">
                    <iconify-icon icon="solar:checklist-minimalistic-bold-duotone"
                                  class="text-white fs-22"></iconify-icon>
                </div>
                <div>
                    <p class="text-white-50 mb-0" style="font-size:12px;">Active</p>
                    <h4 class="text-white fw-bold mb-0">
                        {{ $amenities->where('is_active', true)->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 h-100"
             style="background:linear-gradient(135deg,#f77f00,#d62828);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center
                             flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.15);">
                    <iconify-icon icon="solar:layers-bold-duotone"
                                  class="text-white fs-22"></iconify-icon>
                </div>
                <div>
                    <p class="text-white-50 mb-0" style="font-size:12px;">Categories</p>
                    <h4 class="text-white fw-bold mb-0">
                        {{ $amenities->groupBy('category')->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 h-100"
             style="background:linear-gradient(135deg,#7b2d8b,#4a148c);">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center
                             flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.15);">
                    <iconify-icon icon="solar:home-bold-duotone"
                                  class="text-white fs-22"></iconify-icon>
                </div>
                <div>
                    <p class="text-white-50 mb-0" style="font-size:12px;">Used on Properties</p>
                    <h4 class="text-white fw-bold mb-0">
                        {{ \App\Models\Property::has('amenities')->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ================================================================
     MAIN CONTENT AREA
================================================================ --}}
<div class="row g-4">

    {{-- ============================================================
         LEFT — Category Grouped Amenities
    ============================================================ --}}
    <div class="col-xl-8">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-semibold mb-0">
                <iconify-icon icon="solar:list-bold-duotone"
                              class="me-2 text-primary fs-20"></iconify-icon>
                All Amenities
            </h5>
            <button class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#addAmenityModal">
                <iconify-icon icon="solar:add-circle-bold"
                              class="me-1 fs-16"></iconify-icon>
                Add Amenity
            </button>
        </div>

        {{-- Category colour map (cycles through 6 accent colours) --}}
        @php
            $categoryColors = [
                'Utilities'    => ['bg' => '#ffe8cc', 'text' => '#e76f00', 'icon' => 'solar:electricity-bold-duotone'],
                'Security'     => ['bg' => '#ffd6d6', 'text' => '#c62828', 'icon' => 'solar:shield-bold-duotone'],
                'Interior'     => ['bg' => '#d4edda', 'text' => '#2e7d32', 'icon' => 'solar:home-smile-bold-duotone'],
                'Outdoor'      => ['bg' => '#cfe8ff', 'text' => '#0277bd', 'icon' => 'solar:tree-bold-duotone'],
                'Connectivity' => ['bg' => '#e8d5f7', 'text' => '#6a0dad', 'icon' => 'solar:wifi-bold-duotone'],
                'Building'     => ['bg' => '#d1f0f0', 'text' => '#00695c', 'icon' => 'solar:buildings-bold-duotone'],
                'General'      => ['bg' => '#e8e8e8', 'text' => '#555555', 'icon' => 'solar:tag-bold-duotone'],
            ];
            $grouped = $amenities->groupBy('category');
        @endphp

        @forelse($grouped as $category => $items)
            @php
                $cat    = $category ?: 'General';
                $colors = $categoryColors[$cat] ?? $categoryColors['General'];
            @endphp

            <div class="card mb-3 border-0 shadow-sm">

                {{-- Category Header --}}
                <div class="card-header border-0 d-flex align-items-center
                             justify-content-between py-3"
                     style="background:{{ $colors['bg'] }};">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;
                                    background:{{ $colors['text'] }}20;
                                    color:{{ $colors['text'] }};">
                            <iconify-icon icon="{{ $colors['icon'] }}"
                                          class="fs-18"></iconify-icon>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-0"
                                style="color:{{ $colors['text'] }};">
                                {{ $cat }}
                            </h6>
                            <p class="mb-0" style="font-size:12px;color:{{ $colors['text'] }}80;">
                                {{ $items->count() }} amenit{{ $items->count() === 1 ? 'y' : 'ies' }}
                                &middot;
                                {{ $items->where('is_active', true)->count() }} active
                            </p>
                        </div>
                    </div>
                    {{-- Add to this category shortcut --}}
                    <button class="btn btn-sm fw-semibold"
                            style="background:{{ $colors['text'] }}15;
                                   color:{{ $colors['text'] }};
                                   border:1px solid {{ $colors['text'] }}30;"
                            data-bs-toggle="modal"
                            data-bs-target="#addAmenityModal"
                            onclick="prefillCategory('{{ $cat }}')">
                        <iconify-icon icon="solar:add-circle-broken"
                                      class="me-1 fs-14"></iconify-icon>
                        Add to {{ $cat }}
                    </button>
                </div>

                {{-- Amenities Grid --}}
                <div class="card-body p-3">
                    <div class="row g-2">
                        @foreach($items->sortBy('name') as $amenity)
                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center gap-2 p-2 rounded-3
                                             border position-relative amenity-card"
                                     style="background:{{ $amenity->is_active ? '#fafafa' : '#f0f0f0' }};
                                            border-color:{{ $amenity->is_active ? '#e0e0e0' : '#d0d0d0' }} !important;
                                            opacity:{{ $amenity->is_active ? '1' : '0.65' }};">

                                    {{--
                                        Amenity Icon
                                        The icon field stores a Solar iconify key
                                        e.g. "solar:droplet-bold-duotone"
                                        We render it via iconify-icon tag.
                                        Fallback: solar:tag-bold-duotone
                                    --}}
                                    <div class="rounded-circle d-flex align-items-center
                                                justify-content-center flex-shrink-0"
                                         style="width:32px;height:32px;
                                                background:{{ $colors['bg'] }};
                                                color:{{ $colors['text'] }};">
                                        <iconify-icon
                                            icon="{{ $amenity->icon ?: 'solar:tag-bold-duotone' }}"
                                            style="font-size:16px;color:{{ $colors['text'] }};">
                                        </iconify-icon>
                                    </div>

                                    {{-- Name --}}
                                    <div class="flex-grow-1 min-width-0">
                                        <p class="fw-semibold mb-0"
                                           style="font-size:12px;
                                                  color:{{ $amenity->is_active ? '#222' : '#999' }};
                                                  white-space:nowrap;overflow:hidden;
                                                  text-overflow:ellipsis;">
                                            {{ $amenity->name }}
                                        </p>
                                        @if(!$amenity->is_active)
                                            <p class="mb-0" style="font-size:10px;color:#999;">
                                                Inactive
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Actions --}}
                                    <div class="dropdown amenity-actions">
                                        <button class="btn btn-sm p-0 border-0 bg-transparent"
                                                data-bs-toggle="dropdown"
                                                style="color:#999;">
                                            <i class="ri-more-2-fill fs-16"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                            style="min-width:160px;">

                                            {{-- Edit --}}
                                            <li>
                                                <button class="dropdown-item fz13"
                                                        onclick="openEditModal(
                                                            {{ $amenity->id }},
                                                            '{{ addslashes($amenity->name) }}',
                                                            '{{ $amenity->icon }}',
                                                            '{{ $amenity->category }}'
                                                        )">
                                                    <iconify-icon icon="solar:pen-broken"
                                                                  class="me-2 text-primary fs-15"></iconify-icon>
                                                    Edit
                                                </button>
                                            </li>

                                            {{-- Toggle Active --}}
                                            <li>
                                                <form method="POST"
                                                      action="{{ route('admin.amenities.toggle', $amenity) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="dropdown-item fz13">
                                                        @if($amenity->is_active)
                                                            <iconify-icon icon="solar:eye-closed-broken"
                                                                          class="me-2 text-warning fs-15"></iconify-icon>
                                                            Deactivate
                                                        @else
                                                            <iconify-icon icon="solar:eye-broken"
                                                                          class="me-2 text-success fs-15"></iconify-icon>
                                                            Activate
                                                        @endif
                                                    </button>
                                                </form>
                                            </li>

                                            <li><hr class="dropdown-divider my-1"></li>

                                            {{-- Delete --}}
                                            <li>
                                                <form method="POST"
                                                      action="{{ route('admin.amenities.destroy', $amenity) }}"
                                                      onsubmit="return confirm('Delete {{ $amenity->name }}? This cannot be undone.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item fz13 text-danger">
                                                        <iconify-icon icon="solar:trash-bin-2-broken"
                                                                      class="me-2 fs-15"></iconify-icon>
                                                        Delete
                                                    </button>
                                                </form>
                                            </li>

                                        </ul>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @empty
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <iconify-icon icon="solar:tag-bold-duotone"
                                  class="fs-64 text-muted d-block mb-3"></iconify-icon>
                    <h5 class="text-muted">No amenities yet</h5>
                    <p class="text-muted small mb-3">
                        Add amenities that landlords can assign to their properties.
                    </p>
                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#addAmenityModal">
                        Add First Amenity
                    </button>
                </div>
            </div>
        @endforelse

    </div>
    {{-- END Left Column --}}

    {{-- ============================================================
         RIGHT — Quick Add + Categories Overview
    ============================================================ --}}
    <div class="col-xl-4">

        {{-- Quick Add Form --}}
        <div class="card border-0 shadow-sm mb-4"
             style="border-top:3px solid #4361ee !important;">
            <div class="card-header border-0 pb-0 pt-3 px-4">
                <h6 class="fw-semibold mb-0">
                    <iconify-icon icon="solar:add-square-bold-duotone"
                                  class="me-2 text-primary fs-18"></iconify-icon>
                    Quick Add Amenity
                </h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form method="POST" action="{{ route('admin.amenities.store') }}">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Amenity Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Swimming Pool"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category"
                                class="form-select {{ $errors->has('category') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select —</option>
                            @foreach(['Utilities','Security','Interior','Outdoor','Connectivity','Building'] as $cat)
                                <option value="{{ $cat }}"
                                        {{ old('category') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                            <option value="General"
                                    {{ old('category') === 'General' ? 'selected' : '' }}>
                                General
                            </option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Icon --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Icon
                            <span class="text-muted fw-normal">(Solar Iconify)</span>
                        </label>
                        {{-- Live preview circle --}}
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="rounded-circle d-flex align-items-center
                                        justify-content-center"
                                 id="iconPreviewCircle"
                                 style="width:40px;height:40px;
                                        background:#e8f0fe;color:#4361ee;
                                        font-size:20px;flex-shrink:0;">
                                <iconify-icon id="iconPreviewEl"
                                              icon="solar:star-bold-duotone">
                                </iconify-icon>
                            </div>
                            <input type="text"
                                   name="icon"
                                   id="iconInput"
                                   value="{{ old('icon', 'solar:star-bold-duotone') }}"
                                   class="form-control"
                                   placeholder="solar:droplet-bold-duotone"
                                   oninput="updateIconPreview(this.value)">
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">
                            Browse at
                            <a href="https://icon-sets.iconify.design/solar/"
                               target="_blank">Solar icons</a>
                            — copy the name e.g.
                            <code>solar:shield-bold-duotone</code>
                        </p>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <iconify-icon icon="solar:add-circle-broken"
                                      class="me-1 fs-16"></iconify-icon>
                        Add Amenity
                    </button>
                </form>
            </div>
        </div>

        {{-- Categories Overview Card --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 pb-0 pt-3 px-4">
                <h6 class="fw-semibold mb-0">
                    <iconify-icon icon="solar:layers-bold-duotone"
                                  class="me-2 text-primary fs-18"></iconify-icon>
                    Categories Overview
                </h6>
            </div>
            <div class="card-body px-4 pb-4">
                @foreach($grouped as $category => $items)
                    @php
                        $cat    = $category ?: 'General';
                        $colors = $categoryColors[$cat] ?? $categoryColors['General'];
                        $active = $items->where('is_active', true)->count();
                        $total  = $items->count();
                        $pct    = $total > 0 ? round(($active / $total) * 100) : 0;
                    @endphp
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;
                                    background:{{ $colors['bg'] }};
                                    color:{{ $colors['text'] }};">
                            <iconify-icon icon="{{ $colors['icon'] }}"
                                          class="fs-16"></iconify-icon>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold" style="font-size:13px;">
                                    {{ $cat }}
                                </span>
                                <span class="text-muted" style="font-size:12px;">
                                    {{ $active }}/{{ $total }}
                                </span>
                            </div>
                            <div class="progress" style="height:4px;border-radius:2px;">
                                <div class="progress-bar"
                                     style="width:{{ $pct }}%;
                                            background:{{ $colors['text'] }};
                                            border-radius:2px;">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($grouped->isEmpty())
                    <p class="text-muted small text-center mb-0">
                        No categories yet.
                    </p>
                @endif
            </div>
        </div>

    </div>
    {{-- END Right Column --}}

</div>

{{-- ================================================================
     ADD AMENITY MODAL (full-featured)
================================================================ --}}
<div class="modal fade" id="addAmenityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">
                    <iconify-icon icon="solar:add-square-bold-duotone"
                                  class="me-2 text-primary fs-20"></iconify-icon>
                    Add New Amenity
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.amenities.store') }}">
                @csrf
                <div class="modal-body px-4 pb-0">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Amenity Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name"
                               class="form-control"
                               placeholder="e.g. CCTV Cameras"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category" id="modalCategory" class="form-select" required>
                            <option value="">— Select Category —</option>
                            @foreach(['Utilities','Security','Interior','Outdoor','Connectivity','Building','General'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Icon (Solar Iconify)</label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="rounded-circle d-flex align-items-center
                                        justify-content-center flex-shrink-0"
                                 style="width:40px;height:40px;
                                        background:#e8f0fe;color:#4361ee;font-size:20px;">
                                <iconify-icon id="modalIconPreview"
                                              icon="solar:star-bold-duotone">
                                </iconify-icon>
                            </div>
                            <input type="text" name="icon"
                                   id="modalIconInput"
                                   class="form-control"
                                   placeholder="solar:shield-bold-duotone"
                                   value="solar:star-bold-duotone"
                                   oninput="updateModalIconPreview(this.value)">
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">
                            Browse at
                            <a href="https://icon-sets.iconify.design/solar/"
                               target="_blank">icon-sets.iconify.design/solar</a>
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <iconify-icon icon="solar:add-circle-broken"
                                      class="me-1 fs-16"></iconify-icon>
                        Add Amenity
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================================================================
     EDIT AMENITY MODAL
================================================================ --}}
<div class="modal fade" id="editAmenityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">
                    <iconify-icon icon="solar:pen-bold-duotone"
                                  class="me-2 text-primary fs-20"></iconify-icon>
                    Edit Amenity
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editAmenityForm" action="">
                @csrf @method('PUT')
                <div class="modal-body px-4 pb-0">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Amenity Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="editName"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category" id="editCategory"
                                class="form-select" required>
                            @foreach(['Utilities','Security','Interior','Outdoor','Connectivity','Building','General'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Icon (Solar Iconify)</label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="rounded-circle d-flex align-items-center
                                        justify-content-center flex-shrink-0"
                                 style="width:40px;height:40px;
                                        background:#e8f0fe;color:#4361ee;font-size:20px;">
                                <iconify-icon id="editIconPreview"
                                              icon="solar:star-bold-duotone">
                                </iconify-icon>
                            </div>
                            <input type="text" name="icon" id="editIcon"
                                   class="form-control"
                                   placeholder="solar:shield-bold-duotone"
                                   oninput="updateEditIconPreview(this.value)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <iconify-icon icon="solar:check-circle-broken"
                                      class="me-1 fs-16"></iconify-icon>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
/**
 * Update the icon preview in the quick-add sidebar form.
 * iconify-icon uses the 'icon' attribute, not class.
 */
function updateIconPreview(iconName) {
    const el = document.getElementById('iconPreviewEl');
    if (el) el.setAttribute('icon', iconName || 'solar:star-bold-duotone');
}

/**
 * Update the icon preview in the Add modal.
 */
function updateModalIconPreview(iconName) {
    const el = document.getElementById('modalIconPreview');
    if (el) el.setAttribute('icon', iconName || 'solar:star-bold-duotone');
}

/**
 * Update the icon preview in the Edit modal.
 */
function updateEditIconPreview(iconName) {
    const el = document.getElementById('editIconPreview');
    if (el) el.setAttribute('icon', iconName || 'solar:star-bold-duotone');
}

/**
 * Prefill the category select in the Add modal.
 * Called when clicking "Add to {Category}" button.
 */
function prefillCategory(category) {
    const select = document.getElementById('modalCategory');
    if (select) {
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === category) {
                select.selectedIndex = i;
                break;
            }
        }
    }
}

/**
 * Open the Edit modal and populate all fields.
 */
function openEditModal(id, name, icon, category) {
    document.getElementById('editAmenityForm').action =
        '/admin/amenities/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editIcon').value = icon || 'solar:star-bold-duotone';

    const preview = document.getElementById('editIconPreview');
    if (preview) preview.setAttribute('icon', icon || 'solar:star-bold-duotone');

    const cat = document.getElementById('editCategory');
    for (let i = 0; i < cat.options.length; i++) {
        if (cat.options[i].value === category) {
            cat.selectedIndex = i;
            break;
        }
    }

    new bootstrap.Modal(document.getElementById('editAmenityModal')).show();
}
</script>
@endpush
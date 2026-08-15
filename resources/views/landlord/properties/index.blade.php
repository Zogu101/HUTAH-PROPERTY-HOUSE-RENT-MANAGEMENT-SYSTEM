{{--
|--------------------------------------------------------------------------
| My Properties — Landlord Property List
|--------------------------------------------------------------------------
| Shows all properties owned by the logged-in landlord.
| Allows status changes, editing, and deletion.
--}}
@extends('layouts.landlord')

@section('title', 'My Properties')
@section('page_title', 'My Properties')

@section('breadcrumb')
    <li class="breadcrumb-item active">My Properties</li>
@endsection

@section('content')

{{-- Header Row: Stats + Add Button --}}
<div class="row mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 bg-primary bg-opacity-10">
            <div class="card-body text-center py-3">
                <h3 class="fw-bold text-primary mb-0">{{ $properties->total() }}</h3>
                <p class="text-muted small mb-0">Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 bg-success bg-opacity-10">
            <div class="card-body text-center py-3">
                <h3 class="fw-bold text-success mb-0">
                    {{ $properties->getCollection()->where('status', 'available')->count() }}
                </h3>
                <p class="text-muted small mb-0">Available</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 bg-info bg-opacity-10">
            <div class="card-body text-center py-3">
                <h3 class="fw-bold text-info mb-0">
                    {{ $properties->getCollection()->where('status', 'occupied')->count() }}
                </h3>
                <p class="text-muted small mb-0">Occupied</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 bg-warning bg-opacity-10">
            <div class="card-body text-center py-3">
                <h3 class="fw-bold text-warning mb-0">
                    {{ $properties->getCollection()->where('status', 'draft')->count() }}
                </h3>
                <p class="text-muted small mb-0">Drafts</p>
            </div>
        </div>
    </div>
</div>

{{-- Main Table Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">All Properties</h4>
        <a href="{{ route('landlord.properties.create') }}" class="btn btn-primary btn-sm">
            <i class="ri-add-line me-1"></i> Add Property
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th style="min-width:280px;">Property</th>
                        <th>Location</th>
                        <th>Rent</th>
                        <th>Apps</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            {{-- Property Name + Type + Photo --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0 rounded overflow-hidden"
                                         style="width:52px;height:52px;">
                                        <img src="{{ $property->getCoverPhotoUrl() }}"
                                             alt=""
                                             class="w-100 h-100"
                                             style="object-fit:cover;">
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold text-dark">
                                            {{ Str::limit($property->title, 40) }}
                                        </p>
                                        <p class="mb-0 text-muted fs-12">
                                            <i class="ri-home-line me-1"></i>
                                            {{ $property->property_type }}
                                            &middot;
                                            {{ $property->bedrooms == 0 ? 'Self-Con' : $property->bedrooms . ' bed' }}
                                            / {{ $property->bathrooms }} bath
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Location --}}
                            <td>
                                <p class="mb-0 text-dark fs-13">{{ $property->city }}</p>
                                <p class="mb-0 text-muted fs-12">{{ $property->state }}</p>
                            </td>

                            {{-- Rent --}}
                            <td>
                                <span class="fw-semibold text-dark">
                                    {{ $property->formattedRent() }}
                                </span>
                            </td>

                            {{-- Applications Count --}}
                            <td>
                                <span class="badge bg-primary-subtle text-primary px-2 py-1">
                                    {{ $property->applications_count }}
                                </span>
                            </td>

                            {{-- Status Badge + Quick Change Dropdown --}}
                            <td>
                                @php
                                    $statusConfig = [
                                        'available'   => ['color' => 'success',   'label' => 'Available'],
                                        'occupied'    => ['color' => 'primary',   'label' => 'Occupied'],
                                        'draft'       => ['color' => 'warning',   'label' => 'Draft'],
                                        'unavailable' => ['color' => 'secondary', 'label' => 'Unavailable'],
                                    ];
                                    $sc = $statusConfig[$property->status] ?? $statusConfig['draft'];
                                @endphp

                                @if($property->status === 'occupied')
                                    {{-- Occupied can't be changed manually --}}
                                    <span class="badge bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }} px-2 py-1 fs-12">
                                        {{ $sc['label'] }}
                                    </span>
                                @else
                                    {{-- Dropdown to change status --}}
                                    <div class="dropdown">
                                        <button class="badge bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }} border-0 px-2 py-1 fs-12 dropdown-toggle"
                                                data-bs-toggle="dropdown">
                                            {{ $sc['label'] }}
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-sm">
                                            @if($property->status !== 'available')
                                                <li>
                                                    <form method="POST"
                                                          action="{{ route('landlord.properties.status', $property) }}">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="available">
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="ri-check-line me-2"></i> Publish
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            @if($property->status !== 'draft')
                                                <li>
                                                    <form method="POST"
                                                          action="{{ route('landlord.properties.status', $property) }}">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="draft">
                                                        <button type="submit" class="dropdown-item text-warning">
                                                            <i class="ri-draft-line me-2"></i> Move to Draft
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            @if($property->status !== 'unavailable')
                                                <li>
                                                    <form method="POST"
                                                          action="{{ route('landlord.properties.status', $property) }}">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="unavailable">
                                                        <button type="submit" class="dropdown-item text-secondary">
                                                            <i class="ri-eye-off-line me-2"></i> Hide
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </td>

                            {{-- Date Added --}}
                            <td class="text-muted fs-12">
                                {{ $property->created_at->format('d M Y') }}
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex gap-1">
                                    {{-- View (public detail — Phase 2 step 3) --}}
                                    <a href="{{ route('properties.show', $property) }}"
                                        class="btn btn-light btn-sm"
                                        title="View Public Listing"
                                        target="_blank">
                                            <iconify-icon icon="solar:eye-broken" class="fs-16"></iconify-icon>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('landlord.properties.edit', $property) }}"
                                       class="btn btn-soft-primary btn-sm"
                                       title="Edit">
                                        <iconify-icon icon="solar:pen-2-broken" class="fs-16"></iconify-icon>
                                    </a>

                                    <a href="{{ route('landlord.properties.calendar', $property) }}"
                                        class="btn btn-light btn-sm"
                                        title="Vacancy Calendar">
                                        <iconify-icon icon="solar:calendar-broken" class="fs-16"></iconify-icon>
                                    </a>


                                    {{-- Delete (only if draft or unavailable) --}}
                                    @if(in_array($property->status, ['draft', 'unavailable']))
                                        <button type="button"
                                                class="btn btn-soft-danger btn-sm"
                                                title="Delete"
                                                onclick="confirmDelete({{ $property->id }}, '{{ addslashes($property->title) }}')">
                                            <iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="fs-16"></iconify-icon>
                                        </button>

                                        {{-- Hidden delete form --}}
                                        <form id="deleteForm_{{ $property->id }}"
                                              method="POST"
                                              action="{{ route('landlord.properties.destroy', $property) }}"
                                              class="d-none">
                                            @csrf @method('DELETE')
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <iconify-icon icon="solar:buildings-2-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No properties yet</h5>
                                <p class="text-muted mb-3">
                                    Add your first property listing to get started.
                                </p>
                                <a href="{{ route('landlord.properties.create') }}"
                                   class="btn btn-primary">
                                    <i class="ri-add-line me-1"></i> Add Your First Property
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($properties->hasPages())
        <div class="card-footer border-top">
            {{ $properties->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
/**
 * Delete confirmation.
 * Shows a native confirm dialog before submitting the delete form.
 * We use the native dialog here — SweetAlert can replace this in Phase 7.
 */
function confirmDelete(id, title) {
    if (confirm(`Are you sure you want to delete "${title}"?\n\nThis action cannot be undone.`)) {
        document.getElementById('deleteForm_' + id).submit();
    }
}
</script>
@endpush
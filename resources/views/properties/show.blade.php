{{--
|--------------------------------------------------------------------------
| Public Property Detail Page
|--------------------------------------------------------------------------
| Shows full details of a single available property.
| Accessible by everyone — logged in or not.
| Route: GET /properties/{property}
| Controller: PropertyListingController@show
--}}
@extends('layouts.app')

@section('title', $property->title . ' — Hutah')

@section('content')

{{-- ================================================================
     BREADCRUMB BAR
================================================================ --}}
{{-- <section style="background: #f8f9fa; padding: 15px 0; border-bottom: 1px solid #dee2e6; z-index: 500;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('properties.index') }}">Properties</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('properties.index', ['state' => $property->state]) }}">
                        {{ $property->state }}
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    {{ Str::limit($property->title, 40) }}
                </li>
            </ol>
        </nav>
    </div>
</section> --}}

{{-- ================================================================
     MAIN CONTENT
================================================================ --}}
<section style="padding: 40px 0;">
    <div class="container">
        <div class="row g-4">

            {{-- ============================================================
                 LEFT COLUMN — Photos + Details
            ============================================================ --}}
            <div class="col-lg-8">

                {{-- ── PHOTO GALLERY ───────────────────────────────────── --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">

                    @if($property->photos->isEmpty())
                        {{-- Placeholder if no photos --}}
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height: 400px;">
                            <div class="text-center text-muted">
                                <i class="ri-image-line" style="font-size: 64px;"></i>
                                <p class="mt-2">No photos available</p>
                            </div>
                        </div>
                    @else
                        {{-- Main cover photo --}}
                        <div class="position-relative" style="height: 420px; overflow: hidden;">
                            <img id="mainPhoto"
                                 src="{{ $property->getCoverPhotoUrl() }}"
                                 alt="{{ $property->title }}"
                                 class="w-100 h-100"
                                 style="object-fit: cover; cursor: zoom-in;"
                                 onclick="openLightbox(0)">

                            {{-- Photo count badge --}}
                            <span class="position-absolute bottom-0 end-0 m-3 badge bg-dark bg-opacity-75">
                                <i class="ri-image-line me-1"></i>
                                {{ $property->photos->count() }} Photos
                            </span>
                        </div>

                        {{-- Thumbnail strip (if more than 1 photo) --}}
                        @if($property->photos->count() > 1)
                            <div class="d-flex gap-2 p-2 bg-light overflow-auto">
                                @foreach($property->photos->sortBy('sort_order') as $index => $photo)
                                    <img src="{{ $photo->url }}"
                                         alt=""
                                         class="rounded flex-shrink-0 thumbnail-img {{ $photo->is_cover ? 'border border-primary border-2' : '' }}"
                                         style="width: 80px; height: 60px; object-fit: cover; cursor: pointer; transition: opacity 0.2s;"
                                         onclick="switchPhoto('{{ $photo->url }}', this)"
                                         data-index="{{ $index }}">
                                @endforeach
                            </div>
                        @endif
                    @endif

                </div>

                {{-- ── PROPERTY TITLE & QUICK INFO ─────────────────────── --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h2 class="fw-bold text-dark mb-1">{{ $property->title }}</h2>
                                <p class="text-muted mb-0">
                                    <i class="ri-map-pin-line me-1 text-primary"></i>
                                    {{ $property->address }}, {{ $property->city }}, {{ $property->state }}
                                </p>
                            </div>
                            <div class="text-end">
                                <h3 class="text-primary fw-bold mb-0">
                                    {{ $property->formattedRent() }}
                                </h3>
                                @if($property->caution_deposit)
                                    <small class="text-muted">
                                        + ₦{{ number_format($property->caution_deposit, 0) }} caution deposit
                                    </small>
                                @endif
                            </div>
                        </div>

                        {{-- Quick specs row --}}
                        <div class="row g-3 py-3 border-top border-bottom">
                            <div class="col-6 col-md-3 text-center">
                                <div class="text-primary mb-1">
                                    <i class="ri-hotel-bed-line" style="font-size: 24px;"></i>
                                </div>
                                <p class="fw-semibold mb-0">
                                    {{ $property->bedrooms == 0 ? 'Self-Con' : $property->bedrooms }}
                                </p>
                                <p class="text-muted small mb-0">Bedrooms</p>
                            </div>
                            <div class="col-6 col-md-3 text-center">
                                <div class="text-primary mb-1">
                                    <i class="ri-home-line" style="font-size: 24px;"></i>
                                </div>
                                <p class="fw-semibold mb-0">{{ $property->bathrooms }}</p>
                                <p class="text-muted small mb-0">Bathrooms</p>
                            </div>
                            <div class="col-6 col-md-3 text-center">
                                <div class="text-primary mb-1">
                                    <i class="ri-group-line" style="font-size: 24px;"></i>
                                </div>
                                <p class="fw-semibold mb-0">{{ $property->max_occupants }}</p>
                                <p class="text-muted small mb-0">Max Occupants</p>
                            </div>
                            <div class="col-6 col-md-3 text-center">
                                <div class="text-primary mb-1">
                                    <i class="ri-calendar-line" style="font-size: 24px;"></i>
                                </div>
                                <p class="fw-semibold mb-0">
                                    {{ $property->available_from->format('d M Y') }}
                                </p>
                                <p class="text-muted small mb-0">Available From</p>
                            </div>
                        </div>

                        {{-- Tags row --}}
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                <i class="ri-home-gear-line me-1"></i>
                                {{ $property->property_type }}
                            </span>
                            <span class="badge bg-success-subtle text-success px-3 py-2">
                                <i class="ri-archive-line me-1"></i>
                                {{ ucfirst(str_replace('_', ' ', $property->furnishing)) }}
                            </span>
                            <span class="badge px-3 py-2
                                {{ $property->pet_policy === 'allowed' ? 'bg-success-subtle text-success' : ($property->pet_policy === 'negotiable' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }}">
                                <i class="ri-bear-smile-line me-1"></i>
                                Pets: {{ ucfirst(str_replace('_', ' ', $property->pet_policy)) }}
                            </span>
                        </div>

                    </div>
                </div>

                {{-- ── DESCRIPTION ─────────────────────────────────────── --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <h4 class="fw-semibold mb-3">
                            <i class="ri-file-text-line me-2 text-primary"></i>
                            About This Property
                        </h4>
                        <div class="text-muted lh-lg" style="white-space: pre-line;">{{ $property->description }}</div>
                    </div>
                </div>

                {{-- ── AMENITIES ────────────────────────────────────────── --}}
                @if($property->amenities->isNotEmpty())
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <h4 class="fw-semibold mb-4">
                                <i class="ri-service-line me-2 text-primary"></i>
                                Amenities & Features
                            </h4>

                            {{--
                                Group amenities by category for cleaner display.
                                Each category gets its own section with a heading.
                            --}}
                            @foreach($property->amenities->groupBy('category') as $category => $items)
                                <div class="mb-4">
                                    <h6 class="text-muted fw-semibold text-uppercase mb-3"
                                        style="font-size: 11px; letter-spacing: 1px;">
                                        {{ $category ?: 'General' }}
                                    </h6>
                                    <div class="row g-2">
                                        @foreach($items as $amenity)
                                            <div class="col-6 col-md-4">
                                                <div class="d-flex align-items-center gap-2 p-2 rounded bg-light">
                                                    @if($amenity->icon)
                                                        <i class="{{ $amenity->icon }} text-primary"></i>
                                                    @else
                                                        <i class="ri-check-line text-success"></i>
                                                    @endif
                                                    <span style="font-size: 13px;">{{ $amenity->name }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @unless($loop->last)
                                    <hr class="my-3">
                                @endunless
                            @endforeach

                        </div>
                    </div>
                @endif

                {{-- ── HOUSE RULES ──────────────────────────────────────── --}}
                @if($property->rules)
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <h4 class="fw-semibold mb-3">
                                <i class="ri-list-check me-2 text-primary"></i>
                                House Rules
                            </h4>
                            <div class="text-muted lh-lg" style="white-space: pre-line;">{{ $property->rules }}</div>
                        </div>
                    </div>
                @endif

            </div>
            {{-- END LEFT COLUMN --}}


            {{-- ============================================================
                 RIGHT COLUMN — Apply Box + Financial Summary
            ============================================================ --}}
            <div class="col-lg-4">

                {{-- ── APPLY / CONTACT BOX ─────────────────────────────── --}}
                <div class="card border-0 shadow-sm mb-4 sticky-top" style="border-radius: 12px; top: 20px; z-index: 1;">
                    <div class="card-body p-4">

                        <h4 class="fw-bold text-dark mb-1">
                            {{ $property->formattedRent() }}
                        </h4>
                        <p class="text-muted small mb-4">
                            Available from {{ $property->available_from->format('d M Y') }}
                        </p>

                        @auth
                            @if(auth()->user()->isTenant())
                                @if($hasApplied)
                                    <div class="alert alert-success p-3 mb-3 text-center fz14">
                                        <i class="ri-check-circle-line me-2"></i>
                                        You have already applied for this property.
                                    </div>
                                @else
                                    <a href="{{ route('applications.create', $property) }}"
                                       class="ud-btn btn-thm w-100 mb-3 text-center">
                                        <i class="flaticon-document me-2"></i>
                                        Apply Now
                                    </a>
                                @endif
                            @elseif(auth()->user()->isLandlord())
                                {{-- Landlord viewing their own property --}}
                                @if($property->landlord_id === auth()->id())
                                    <a href="{{ route('landlord.properties.edit', $property) }}"
                                       class="ud-btn btn-white2 w-100 mb-3 text-center">
                                        <i class="flaticon-edit me-2"></i>
                                        Edit This Property
                                    </a>
                                @else
                                    <div class="p-3 bdrs8 text-center mb-3"
                                         style="background:#fff8e1;border:1px solid #ffd54f;">
                                        <p class="fz13 mb-0">
                                            <i class="ri-information-line me-1 text-warning"></i>
                                            Landlords cannot apply for properties.
                                        </p>
                                    </div>
                                @endif
                            @elseif(auth()->user()->isAdmin())
                                <div class="p-3 bdrs8 text-center mb-3"
                                     style="background:#e8f4fd;border:1px solid #90caf9;">
                                    <p class="fz13 mb-0">
                                        <i class="ri-shield-user-line me-1 text-info"></i>
                                        Viewing as Admin.
                                        <a href="{{ route('admin.dashboard') }}" class="fw600">
                                            Go to Dashboard
                                        </a>
                                    </p>
                                </div>
                            @endif
                        
                            {{--
                                GUEST CTA
                                Store the current property URL in session BEFORE
                                redirecting to register or login.
                                This way, after they register/login as a tenant,
                                OtpVerificationController / AuthenticatedSessionController
                                will send them back here to complete the application.
                            --}}
                            
@else
    {{--
        NO @php SESSION LINE HERE ANYMORE.
        url.intended is now set in PropertyListingController@show
        for all guests — cleaner and more reliable.
    --}}
 
    <div class="mb-3 p-3 bdrs8 text-center"
         style="background:#fff3e0;border:1px solid #ffcc80;">
        <p class="fz13 fw600 mb-1">
            <i class="ri-lock-2-line me-1 text-warning"></i>
            Create a tenant account to apply
        </p>
        <p class="text fz12 mb-0">
            Registration is free and takes under 2 minutes.
            After verifying your email you'll be brought
            straight back here.
        </p>
    </div>
 
    {{--
        CHANGE: Added ?context=apply to the register URL.
        This tells RegisteredUserController@create to pass $lockRole=true
        to the view, which hides the Landlord option and pre-selects Tenant.
        Prevents guests from accidentally registering as a Landlord.
    --}}
    <a href="{{ route('register') }}?context=apply"
       class="ud-btn btn-thm w-100 mb-2 text-center">
        <i class="ri-user-add-line me-2"></i>
        Register to Apply — Free
    </a>
 
    <div class="text-center">
        <span class="text fz13">Already have an account?</span>
        <a href="{{ route('login') }}"
           class="text-thm fw600 fz13 ms-1">Sign in</a>
    </div>
 
@endauth


                        <hr>

                        {{-- Financial breakdown --}}
                        <h6 class="fw-semibold mb-3">Financial Summary</h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Rent</span>
                            <span class="fw-semibold">{{ $property->formattedRent() }}</span>
                        </div>

                        @if($property->caution_deposit)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Caution Deposit</span>
                                <span class="fw-semibold">
                                    ₦{{ number_format($property->caution_deposit, 0) }}
                                </span>
                            </div>
                        @endif

                        @if($property->service_charge)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Service Charge</span>
                                <span class="fw-semibold">
                                    ₦{{ number_format($property->service_charge, 0) }}
                                </span>
                            </div>
                        @endif

                        @if($property->late_penalty_type)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Late Payment Penalty</span>
                                <span class="fw-semibold text-danger">
                                    @if($property->late_penalty_type === 'percentage')
                                        {{ $property->late_penalty_value }}% / week
                                    @else
                                        ₦{{ number_format($property->late_penalty_value, 0) }} / week
                                    @endif
                                </span>
                            </div>
                        @endif

                        {{-- Move-in estimate --}}
                        @if($property->caution_deposit || $property->service_charge)
                            <div class="border-top pt-2 mt-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold">Est. Move-in Cost</span>
                                    <span class="fw-bold text-primary">
                                        ₦{{ number_format(
                                            $property->rent_amount +
                                            ($property->caution_deposit ?? 0) +
                                            ($property->service_charge ?? 0),
                                            0
                                        ) }}
                                    </span>
                                </div>
                                <p class="text-muted" style="font-size:11px;">
                                    First rent + deposit + service charge
                                </p>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- ── SIMILAR PROPERTIES ───────────────────────────────── --}}
                @if($similarProperties->isNotEmpty())
                    <div class="card border-0 shadow-sm" style="border-radius: 12px; z-index: 1;">
                        <div class="card-header bg-white border-bottom" >
                            <h6 class="fw-semibold mb-0">Similar Properties</h6>
                        </div>
                        <div class="card-body p-3" >
                            @foreach($similarProperties as $similar)
                                <a href="{{ route('properties.show', $similar) }}"
                                   class="d-flex gap-3 text-decoration-none mb-3 pb-3
                                          {{ !$loop->last ? 'border-bottom' : '' }}">
                                    {{-- Thumbnail --}}
                                    <div class="flex-shrink-0 rounded overflow-hidden"
                                         style="width: 70px; height: 60px;">
                                        <img src="{{ $similar->getCoverPhotoUrl() }}"
                                             alt=""
                                             class="w-100 h-100"
                                             style="object-fit: cover;">
                                    </div>
                                    {{-- Info --}}
                                    <div>
                                        <p class="fw-semibold text-dark mb-0"
                                           style="font-size: 13px; line-height: 1.3;">
                                            {{ Str::limit($similar->title, 35) }}
                                        </p>
                                        <p class="text-muted mb-0" style="font-size: 12px;">
                                            <i class="ri-map-pin-line me-1"></i>
                                            {{ $similar->city }}
                                        </p>
                                        <p class="text-primary fw-semibold mb-0" style="font-size: 13px;">
                                            {{ $similar->formattedRent() }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
            {{-- END RIGHT COLUMN --}}

        </div>
    </div>
</section>

{{-- Lightbox modal for full-size photo viewing --}}
<div class="modal fade" id="lightboxModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-2 text-center">
                <img id="lightboxImg" src="" alt="" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
/**
 * Switch the main photo when a thumbnail is clicked.
 * Highlights the selected thumbnail with a border.
 *
 * @param {string} url  - The full URL of the selected photo
 * @param {HTMLElement} thumb - The clicked thumbnail element
 */
function switchPhoto(url, thumb) {
    // Update main photo src
    document.getElementById('mainPhoto').src = url;

    // Remove active border from all thumbnails
    document.querySelectorAll('.thumbnail-img').forEach(t => {
        t.classList.remove('border', 'border-primary', 'border-2');
        t.style.opacity = '0.7';
    });

    // Add active border to clicked thumbnail
    thumb.classList.add('border', 'border-primary', 'border-2');
    thumb.style.opacity = '1';
}

/**
 * Open the lightbox modal with the clicked photo.
 * Shows the full-size version of the cover photo.
 *
 * @param {number} index - Index of the photo to show (0 = cover)
 */
function openLightbox(index) {
    const src = document.getElementById('mainPhoto').src;
    document.getElementById('lightboxImg').src = src;
    new bootstrap.Modal(document.getElementById('lightboxModal')).show();
}
</script>
@endpush
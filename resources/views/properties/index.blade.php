{{--
|--------------------------------------------------------------------------
| Public — Property Listings (Homez banner-v2 design)
|--------------------------------------------------------------------------
| Updated UI using page-property-banner-v2.html template.
| Route: GET /properties
| Controller: PropertyListingController@index
--}}
@extends('layouts.app')

@section('title', 'Browse Properties — Hutah')

@section('content')

{{-- ================================================================
     HERO BANNER with Search (from banner-v2 template)
================================================================ --}}
<section class="property-banner-style2 bdrs24 maxw1600 mx-auto mt60 p-0">
    <div class="inner-style1">
        <div class="container">
            <div class="row">
                <div class="col-xl-11 mx-auto">
                    <div class="inner-banner-style1 text-center">
                        <h2 class="hero-title">Find Your Perfect Home</h2>
                        <p class="hero-text">
                            Browse verified rental properties across Nigeria.
                        </p>

                        <div class="advance-search-tab mt-5 mx-auto">
                            <ul class="nav nav-tabs p-0 m-0" id="searchTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab"
                                            data-bs-target="#rentTab" type="button">Rent</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab"
                                            data-bs-target="#allTab" type="button">All Types</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="searchTabContent">
                                <div class="tab-pane fade show active" id="rentTab">
                                    <div class="advance-content-style1">
                                        <form method="GET"
                                              action="{{ route('properties.index') }}"
                                              class="row g-0 align-items-center">
                                            <div class="col-md-8 col-lg-9">
                                                <div class="advance-search-field position-relative text-start">
                                                    <div class="box-search">
                                                        <span class="icon flaticon-home-1"></span>
                                                        <input class="form-control bgc-f7 bdrs12"
                                                               type="text"
                                                               name="search"
                                                               value="{{ request('search') }}"
                                                               placeholder="Enter city, state or property name...">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-3">
                                                <div class="d-flex align-items-center justify-content-start
                                                             justify-content-md-center mt-3 mt-md-0">
                                                    <button type="submit"
                                                            class="advance-search-icon ud-btn btn-thm ms-4">
                                                        <span class="flaticon-search"></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="allTab">
                                    <div class="advance-content-style1">
                                        <form method="GET" action="{{ route('properties.index') }}"
                                              class="row g-0 align-items-center">
                                            <div class="col-md-8 col-lg-9">
                                                <div class="advance-search-field position-relative text-start">
                                                    <div class="box-search">
                                                        <span class="icon flaticon-home-1"></span>
                                                        <input class="form-control bgc-f7 bdrs12"
                                                               type="text" name="search"
                                                               placeholder="Search all properties...">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-3">
                                                <div class="d-flex align-items-center justify-content-start
                                                             justify-content-md-center mt-3 mt-md-0">
                                                    <button type="submit"
                                                            class="advance-search-icon ud-btn btn-thm ms-4">
                                                        <span class="flaticon-search"></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     BREADCRUMB + FILTER BAR
================================================================ --}}
<section class="breadcumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcumb-style1">
                    <h2 class="title">
                        @if(request('search'))
                            Results for "{{ request('search') }}"
                        @elseif(request('state'))
                            Properties in {{ request('state') }}
                        @else
                            Available Properties
                        @endif
                    </h2>
                    <div class="breadcumb-list">
                        <a href="{{ url('/') }}">Home</a>
                        <a href="{{ route('properties.index') }}">For Rent</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     PROPERTY LISTINGS
================================================================ --}}
<section class="pt0 pb90">
    <div class="container">

        {{-- Filters + Sort --}}
        <div class="row align-items-center mb20">
            <div class="col-sm-6">
                <div class="text-center text-sm-start">
                    <p class="pagination_page_count mb-0">
                        Showing {{ $properties->firstItem() }}–{{ $properties->lastItem() }}
                        of {{ $properties->total() }} results
                    </p>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="page_control_shorting d-flex align-items-center
                             justify-content-center justify-content-sm-end">
                    <form method="GET" action="{{ route('properties.index') }}"
                          class="d-flex align-items-center gap-2">
                        {{-- Preserve existing search --}}
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <div class="pcs_dropdown pr10">
                            <span>Sort by</span>
                            <select class="selectpicker show-tick" name="sort"
                                    onchange="this.form.submit()">
                                <option value="newest"  {{ request('sort','newest') === 'newest'    ? 'selected' : '' }}>Newest</option>
                                <option value="price_low"  {{ request('sort') === 'price_low'  ? 'selected' : '' }}>Price Low</option>
                                <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price High</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Filter Pills --}}
        <div class="row mb20">
            <div class="col-12">
                <form method="GET" action="{{ route('properties.index') }}"
                      class="d-flex flex-wrap gap-2 align-items-center">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    {{-- Property Type --}}
                    <select class="form-select form-select-sm bdrs60"
                            style="width:auto;" name="type"
                            onchange="this.form.submit()">
                        <option value="">All Types</option>
                        @foreach(['flat','duplex','bungalow','self_contained','room','detached_house','semi_detached'] as $type)
                            <option value="{{ $type }}"
                                    {{ request('type') === $type ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $type)) }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Bedrooms --}}
                    <select class="form-select form-select-sm bdrs60"
                            style="width:auto;" name="bedrooms"
                            onchange="this.form.submit()">
                        <option value="">Bedrooms</option>
                        @foreach([0,1,2,3,4,5] as $bed)
                            <option value="{{ $bed }}"
                                    {{ request('bedrooms') == $bed ? 'selected' : '' }}>
                                {{ $bed == 0 ? 'Self Contain' : $bed . ' Bed' }}
                            </option>
                        @endforeach
                    </select>

                    {{-- State --}}
                    <select class="form-select form-select-sm bdrs60"
                            style="width:auto;" name="state"
                            onchange="this.form.submit()">
                        <option value="">All States</option>
                        @foreach($states ?? [] as $state)
                            <option value="{{ $state }}"
                                    {{ request('state') === $state ? 'selected' : '' }}>
                                {{ $state }}
                            </option>
                        @endforeach
                    </select>

                    @if(request()->hasAny(['type','bedrooms','state','search']))
                        <a href="{{ route('properties.index') }}"
                           class="ud-btn btn-white2 bdrs60 btn-sm fz12">
                            <span class="flaticon-turn-back me-1"></span> Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- Property Grid --}}
        <div class="row mt15">

            @forelse($properties as $property)
                <div class="col-sm-6 col-lg-4">
                    <div class="listing-style1 style4">

                        {{-- Thumbnail --}}
                        <div class="list-thumb">
                            <a href="{{ route('properties.show', $property) }}">
                                <img class="w-100"
                                     src="{{ $property->getCoverPhotoUrl() }}"
                                     alt="{{ $property->title }}"
                                     style="height:220px;object-fit:cover;">
                            </a>

                            {{-- Featured badge --}}
                            @if($property->is_featured ?? false)
                                <div class="list-tag fz12">
                                    <span class="flaticon-electricity me-2"></span>FEATURED
                                </div>
                            @endif

                            {{-- Price tag --}}
                            <div class="list-price">
                                ₦{{ number_format($property->rent_amount, 0) }} /
                                <span>{{ str_replace(['_','annually','monthly','quarterly','bi_annually'],
                                    ['-','yr','mo','qtr','6mo'], $property->rent_frequency) }}</span>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="list-content">
                            <h6 class="list-title">
                                <a href="{{ route('properties.show', $property) }}">
                                    {{ $property->title }}
                                </a>
                            </h6>
                            <p class="list-text">
                                <span class="flaticon-pin me-1"></span>
                                {{ $property->city }}, {{ $property->state }}
                            </p>

                            <div class="list-meta d-flex align-items-center">
                                @if($property->bedrooms == 0)
                                    <a href="#"><span class="flaticon-home-1"></span> Self-Contain</a>
                                @else
                                    <a href="#">
                                        <span class="flaticon-bed"></span>{{ $property->bedrooms }} bed
                                    </a>
                                @endif
                                <a href="#">
                                    <span class="flaticon-shower"></span>{{ $property->bathrooms }} bath
                                </a>
                                @if($property->size)
                                    <a href="#">
                                        <span class="flaticon-expand"></span>{{ $property->size }} sqm
                                    </a>
                                @endif
                            </div>

                            <hr class="mt-2 mb-2">

                            <div class="list-meta2 d-flex justify-content-between align-items-center">
                                <span class="for-what">For Rent</span>
                                <div class="icons d-flex align-items-center">
                                    <a href="{{ route('properties.show', $property) }}">
                                        <span class="flaticon-new-tab"></span>
                                    </a>
                                    @auth
                                        @if(auth()->user()->isTenant())
                                            <a href="{{ route('applications.create', $property) }}">
                                                <span class="flaticon-document"></span>
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="flaticon-home fz50 d-block mb20" style="color:#ccc;"></i>
                    <h4 class="dark-color mb10">No properties found</h4>
                    <p class="text mb20">Try adjusting your search filters.</p>
                    <a href="{{ route('properties.index') }}"
                       class="ud-btn btn-thm bdrs60">
                        View All Properties
                    </a>
                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        @if($properties->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="mbp_pagination text-center mt30">
                        {{ $properties->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
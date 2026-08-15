{{--
|--------------------------------------------------------------------------
| Landlord — Property Vacancy Calendar
|--------------------------------------------------------------------------
| File: resources/views/landlord/properties/calendar.blade.php
| Route: GET /landlord/properties/{property}/calendar
| Controller: VacancyCalendarController@landlordCalendarPage
|
| Uses Lahomes FullCalendar (fullcalendar/main.min.js) for the calendar.
| FullCalendar assets are already in public/dashboard_assets/vendor/fullcalendar/
|
| LEGEND:
|   🟢 Green background  = Available / Vacant
|   🔴 Red background    = Occupied (active lease)
|   ⚫ Grey background   = Unavailable / Under maintenance
--}}
@extends('layouts.landlord')

@section('title', 'Vacancy Calendar — ' . $property->title)
@section('page_title', 'Vacancy Calendar')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.properties.index') }}">Properties</a>
    </li>
    <li class="breadcrumb-item active">
        {{ Str::limit($property->title, 30) }} — Calendar
    </li>
@endsection

@push('styles')
    {{-- FullCalendar CSS — already bundled in Lahomes template --}}
    <link href="{{ asset('dashboard_assets/vendor/fullcalendar/main.min.css') }}"
          rel="stylesheet" type="text/css">
@endpush

@section('content')

<div class="row g-4">

    {{-- ================================================================
         LEFT SIDEBAR — Property info + Status card + Legend
    ================================================================ --}}
    <div class="col-xl-3">

        {{-- Property Status Card --}}
        <div class="card mb-4">
            <div class="card-body text-center py-4">

                {{-- Property thumbnail --}}
                <div class="rounded overflow-hidden mb-3" style="height:120px;">
                    <img src="{{ $property->getCoverPhotoUrl() }}"
                         alt="{{ $property->title }}"
                         class="w-100 h-100" style="object-fit:cover;">
                </div>

                <h5 class="fw-semibold dark-color mb-1 fz14">
                    {{ Str::limit($property->title, 35) }}
                </h5>
                <p class="text-muted fz13 mb-3">
                    <i class="ri-map-pin-line me-1"></i>
                    {{ $property->city }}, {{ $property->state }}
                </p>

                {{-- Current Status Badge --}}
                @php
                    $statusConfig = [
                        'available'   => ['color' => 'success',   'icon' => 'solar:check-circle-bold', 'label' => 'Available'],
                        'occupied'    => ['color' => 'danger',    'icon' => 'solar:home-bold',          'label' => 'Occupied'],
                        'unavailable' => ['color' => 'secondary', 'icon' => 'solar:lock-bold',          'label' => 'Unavailable'],
                        'draft'       => ['color' => 'warning',   'icon' => 'solar:pen-bold',           'label' => 'Draft'],
                    ];
                    $sc = $statusConfig[$property->status] ?? $statusConfig['draft'];
                @endphp

                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill
                             bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }} fw-semibold fz13">
                    <iconify-icon icon="{{ $sc['icon'] }}" class="fs-16"></iconify-icon>
                    {{ $sc['label'] }}
                </div>

            </div>

            {{-- Active Lease Summary (if occupied) --}}
            @if($activeLease)
                <div class="card-footer border-top px-3 py-3">
                    <p class="text-muted small fw-semibold mb-2 text-uppercase fz11">
                        Current Tenant
                    </p>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-circle bg-danger d-flex align-items-center
                                    justify-content-center text-white fw-bold flex-shrink-0"
                             style="width:32px;height:32px;font-size:13px;">
                            {{ strtoupper(substr($activeLease->tenant->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="fw-semibold mb-0 fz13">{{ $activeLease->tenant->name }}</p>
                            <p class="text-muted fz12 mb-0">{{ $activeLease->tenant->email }}</p>
                        </div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-6 text-center p-2 bg-light rounded">
                            <p class="text-muted fz11 mb-1">Lease Start</p>
                            <p class="fw-semibold fz12 mb-0">
                                {{ $activeLease->start_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="col-6 text-center p-2 bg-light rounded">
                            <p class="text-muted fz11 mb-1">Lease End</p>
                            <p class="fw-semibold fz12 mb-0
                                {{ $activeLease->isExpiringSoon(60) ? 'text-warning' : '' }}">
                                {{ $activeLease->end_date->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                    @if($activeLease->isExpiringSoon(60))
                        <div class="alert alert-warning p-2 mt-2 mb-0 fz12 text-center">
                            <iconify-icon icon="solar:clock-circle-bold"
                                          class="me-1"></iconify-icon>
                            Expires in {{ $activeLease->daysUntilExpiry() }} days
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Calendar Legend --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0 fz14">
                    <iconify-icon icon="solar:info-circle-bold"
                                  class="me-2 text-primary fs-16"></iconify-icon>
                    Calendar Legend
                </h5>
            </div>
            <div class="card-body pb-2">

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded flex-shrink-0"
                         style="width:32px;height:32px;background:#28a74540;
                                border-left:4px solid #28a745;">
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 fz13 text-success">Available</p>
                        <p class="text-muted fz12 mb-0">Property is vacant and ready</p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded flex-shrink-0"
                         style="width:32px;height:32px;background:#dc354540;
                                border-left:4px solid #dc3545;">
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 fz13 text-danger">Occupied</p>
                        <p class="text-muted fz12 mb-0">Active or past tenancy</p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded flex-shrink-0"
                         style="width:32px;height:32px;background:#6c757d40;
                                border-left:4px solid #6c757d;">
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 fz13 text-secondary">Unavailable</p>
                        <p class="text-muted fz12 mb-0">Under maintenance or renovation</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0 fz14">
                    <iconify-icon icon="solar:bolt-bold"
                                  class="me-2 text-primary fs-16"></iconify-icon>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('landlord.properties.edit', $property) }}"
                       class="btn btn-outline-primary btn-sm">
                        <iconify-icon icon="solar:pen-broken"
                                      class="me-2 fs-16"></iconify-icon>
                        Edit Property
                    </a>
                    <a href="{{ route('landlord.leases.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        <iconify-icon icon="solar:document-broken"
                                      class="me-2 fs-16"></iconify-icon>
                        View Leases
                    </a>
                    @if($property->status === 'available')
                        <a href="{{ route('landlord.applications.index') }}"
                           class="btn btn-outline-success btn-sm">
                            <iconify-icon icon="solar:file-check-broken"
                                          class="me-2 fs-16"></iconify-icon>
                            View Applications
                        </a>
                    @endif
                    @if($activeLease)
                        <a href="{{ route('landlord.leases.renew', $activeLease) }}"
                           class="btn btn-outline-warning btn-sm">
                            <iconify-icon icon="solar:refresh-broken"
                                          class="me-2 fs-16"></iconify-icon>
                            Renew Lease
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>
    {{-- END Sidebar --}}

    {{-- ================================================================
         RIGHT — FullCalendar
    ================================================================ --}}
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:calendar-bold-duotone"
                                  class="me-2 text-primary fs-20"></iconify-icon>
                    Vacancy Calendar
                </h4>
                <div class="d-flex gap-2 align-items-center">
                    {{-- Today button --}}
                    <button class="btn btn-light btn-sm" id="calToday">
                        <iconify-icon icon="solar:calendar-minimalistic-broken"
                                      class="me-1 fs-14"></iconify-icon>
                        Today
                    </button>
                    {{-- Prev/Next nav --}}
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-light" id="calPrev">
                            <i class="ri-arrow-left-s-line"></i>
                        </button>
                        <button class="btn btn-light" id="calNext">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>
                    {{-- Current month display --}}
                    <span class="fw-semibold fz14" id="calTitle"></span>
                </div>
            </div>

            <div class="card-body">
                {{-- FullCalendar mounts here --}}
                <div id="vacancyCalendar"></div>
            </div>

            {{-- Event detail tooltip / info bar --}}
            <div class="card-footer border-top" id="eventInfo" style="display:none;">
                <div class="d-flex align-items-center gap-3">
                    <div id="eventColorDot" class="rounded-circle flex-shrink-0"
                         style="width:14px;height:14px;"></div>
                    <div>
                        <p class="fw-semibold mb-0 fz13" id="eventTitle"></p>
                        <p class="text-muted fz12 mb-0" id="eventDates"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
{{-- FullCalendar JS --}}
<script src="{{ asset('dashboard_assets/vendor/fullcalendar/main.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('vacancyCalendar');

    /*
     * Initialise FullCalendar.
     * events URL → our JSON endpoint that returns lease periods.
     * display: 'background' on events makes them full-cell background blocks.
     */
    const calendar = new FullCalendar.Calendar(calendarEl, {

        /*
        | headerToolbar: false → we use our own custom header buttons
        | (calToday, calPrev, calNext, calTitle) defined above
        */
        headerToolbar: false,

        /*
        | initialView: dayGridMonth → standard month grid
        | Works best for showing multi-day availability periods
        */
        initialView: 'dayGridMonth',

        /*
        | height: auto → calendar grows with content
        | Prevents overflow issues in the card layout
        */
        height: 'auto',

        /*
        | JSON endpoint that returns the events array.
        | VacancyCalendarController@events returns FullCalendar-formatted JSON.
        */
        events: '{{ route('landlord.properties.calendar.events', $property) }}',

        /*
        | eventClick: show info bar at the bottom of the card
        | when the user clicks on an event label.
        */
        eventClick: function (info) {
            const props  = info.event.extendedProps;
            const start  = info.event.startStr;
            const end    = info.event.endStr;
            const color  = info.event.backgroundColor;
            const title  = info.event.title;

            document.getElementById('eventInfo').style.display  = 'flex';
            document.getElementById('eventTitle').textContent   = title;
            document.getElementById('eventColorDot').style.background = color;
            document.getElementById('eventDates').textContent   =
                (props.start_label || start) + ' → ' + (props.end_label || end);
        },

        /*
        | Customize the day cell to show a subtle indicator
        | when hovering over a day that has an event.
        */
        dayCellDidMount: function (info) {
            info.el.style.cursor = 'default';
        },

    });

    calendar.render();

    // Update the title display
    document.getElementById('calTitle').textContent = calendar.view.title;

    // Wire up custom navigation buttons
    document.getElementById('calToday').addEventListener('click', function () {
        calendar.today();
        document.getElementById('calTitle').textContent = calendar.view.title;
    });

    document.getElementById('calPrev').addEventListener('click', function () {
        calendar.prev();
        document.getElementById('calTitle').textContent = calendar.view.title;
    });

    document.getElementById('calNext').addEventListener('click', function () {
        calendar.next();
        document.getElementById('calTitle').textContent = calendar.view.title;
    });

});
</script>
@endpush
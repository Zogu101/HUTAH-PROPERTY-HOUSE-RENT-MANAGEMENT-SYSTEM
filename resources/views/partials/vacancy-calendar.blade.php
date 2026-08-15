{{--
|--------------------------------------------------------------------------
| Public Vacancy Calendar Widget
|--------------------------------------------------------------------------
| File: resources/views/partials/vacancy-calendar.blade.php
|
| Include this partial inside the property detail page (show.blade.php)
| for BOTH the public listing and the landlord preview.
|
| USAGE:
|   @include('partials.vacancy-calendar', ['property' => $property])
|
| The calendar loads events via AJAX from:
|   GET /properties/{property}/availability  (public JSON endpoint)
|
| DESIGN: Compact calendar card — fits in the sidebar of property detail.
| Uses FullCalendar with Homez public assets (assets/js).
| Since the public template doesn't have FullCalendar bundled,
| we load it from cdnjs.
--}}

<div class="widget-wrapper" id="vacancyCalendarWidget">

    {{-- Widget Header --}}
    <div class="d-flex align-items-center justify-content-between mb15">
        <h6 class="widget-title mb-0">
            <iconify-icon icon="solar:calendar-bold-duotone"
                          class="me-2 text-thm fs-18"
                          style="vertical-align:middle;"></iconify-icon>
            Availability Calendar
        </h6>
        <a href="#vacancyCalendarWidget" class="fz12 text-thm">
            <iconify-icon icon="solar:info-circle-broken" class="fs-14"></iconify-icon>
        </a>
    </div>

    {{-- Legend --}}
    <div class="d-flex gap-3 mb15 flex-wrap">
        <div class="d-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block flex-shrink-0"
                  style="width:10px;height:10px;background:#28a745;"></span>
            <span class="fz12 text">Available</span>
        </div>
        <div class="d-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block flex-shrink-0"
                  style="width:10px;height:10px;background:#dc3545;"></span>
            <span class="fz12 text">Occupied</span>
        </div>
        <div class="d-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block flex-shrink-0"
                  style="width:10px;height:10px;background:#6c757d;"></span>
            <span class="fz12 text">Unavailable</span>
        </div>
    </div>

    {{-- Calendar container --}}
    <div id="publicVacancyCalendar_{{ $property->id }}"
         style="min-height:280px;">
        {{-- FullCalendar renders here --}}
        <div class="text-center py-4">
            <div class="spinner-border spinner-border-sm text-thm" role="status"></div>
            <p class="text fz12 mt-2 mb-0">Loading calendar...</p>
        </div>
    </div>

    {{-- Status summary --}}
    <div class="mt15 p-2 bdrs8 text-center"
         id="calStatusBar_{{ $property->id }}"
         style="background:#f9f9f9;display:none;">
        <p class="fz12 mb-0 text" id="calStatusText_{{ $property->id }}"></p>
    </div>

</div>

{{--
    Load FullCalendar from CDN only if not already loaded.
    The landlord dashboard already has fullcalendar bundled.
    For the public Homez template pages, we load from CDN.
--}}
@once
    @push('styles')
        <link rel="stylesheet"
              href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css">
    @endpush

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.js"></script>

        {{-- Also load iconify for the icons in this partial --}}
        <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    @endpush
@endonce

@push('scripts')
<script>
(function () {
    'use strict';

    const propertyId = {{ $property->id }};
    const calEl      = document.getElementById('publicVacancyCalendar_' + propertyId);
    const statusBar  = document.getElementById('calStatusBar_' + propertyId);
    const statusText = document.getElementById('calStatusText_' + propertyId);

    /*
     * Wait until FullCalendar is available — it may be loaded async.
     * Poll every 100ms for up to 5s then give up.
     */
    let attempts = 0;
    const tryInit = setInterval(function () {
        attempts++;
        if (typeof FullCalendar !== 'undefined') {
            clearInterval(tryInit);
            initCalendar();
        } else if (attempts > 50) {
            clearInterval(tryInit);
            calEl.innerHTML = '<p class="text fz12 text-center py-3 text-muted">Calendar unavailable.</p>';
        }
    }, 100);

    function initCalendar() {
        // Clear the loading spinner
        calEl.innerHTML = '';

        const calendar = new FullCalendar.Calendar(calEl, {
            headerToolbar: {
                left:   'prev',
                center: 'title',
                right:  'next',
            },
            initialView:    'dayGridMonth',
            height:         280,
            contentHeight:  280,
            aspectRatio:    1.5,

            /*
            | Load events from the public JSON endpoint.
            | Returns green (available) and red (occupied) background events.
            */
            events: '/properties/' + propertyId + '/availability',

            /*
            | Show a status summary when user clicks an event.
            */
            eventClick: function (info) {
                const type  = info.event.extendedProps.type;
                const title = info.event.title;
                const start = info.event.extendedProps.start_label || info.event.startStr;
                const end   = info.event.extendedProps.end_label   || info.event.endStr;

                statusBar.style.display  = 'block';
                statusText.textContent   = title + (start ? ' · ' + start + ' → ' + end : '');
            },

            /*
            | Minimal date cell styling for the compact widget
            */
            dayMaxEvents: true,
        });

        calendar.render();
    }
})();
</script>
@endpush
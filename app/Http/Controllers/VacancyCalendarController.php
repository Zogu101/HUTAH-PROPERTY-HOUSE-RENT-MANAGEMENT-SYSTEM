<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * VacancyCalendarController
 * --------------------------
 * Provides calendar event data for property vacancy calendars.
 *
 * USED ON:
 *   - Landlord property detail page (landlord dashboard)
 *   - Public property detail page (tenant/guest browsing)
 *
 * ROUTES:
 *   GET /landlord/properties/{property}/calendar
 *       → landlordCalendarPage() — full calendar page view
 *
 *   GET /landlord/properties/{property}/calendar/events (JSON)
 *       → events() — FullCalendar JSON feed
 *
 *   GET /properties/{property}/availability (JSON)
 *       → publicEvents() — same JSON feed for public property page
 *
 * CALENDAR COLOUR LOGIC:
 *   🟢 Green  (color:#28a745) — property is vacant/available
 *   🔴 Red    (color:#dc3545) — property is occupied (active lease)
 *   ⚫ Grey   (color:#6c757d) — property is unavailable/under maintenance
 *
 * DATA SOURCE:
 *   Events are built from:
 *     1. All leases on this property (occupied periods)
 *     2. Current property status (available/unavailable/draft)
 *     3. Gap periods between leases = available
 */
class VacancyCalendarController extends Controller
{
    /*
    |==========================================================================
    | LANDLORD — Full Calendar Page
    |==========================================================================
    */

    /**
     * Show the vacancy calendar page for a landlord's property.
     * Route: GET /landlord/properties/{property}/calendar
     */
    public function landlordCalendarPage(Property $property)
    {
        // Security: only the landlord who owns this property
        if ($property->landlord_id !== Auth::id()) {
            abort(403);
        }

        $property->load(['photos', 'leases' => fn($q) => $q->orderBy('start_date')]);

        /*
        | Get the active lease for the status summary card
        */
        $activeLease = $property->leases
            ->where('status', 'active')
            ->first();

        return view('landlord.properties.calendar', compact(
            'property',
            'activeLease'
        ));
    }

    /*
    |==========================================================================
    | JSON EVENTS — For FullCalendar (Landlord)
    |==========================================================================
    */

    /**
     * Return FullCalendar-formatted events for a property.
     * Route: GET /landlord/properties/{property}/calendar/events
     *
     * FullCalendar expects an array of objects:
     * [
     *   {
     *     "title": "Occupied — John Doe",
     *     "start": "2025-04-01",
     *     "end":   "2026-03-31",
     *     "color": "#dc3545",
     *     "extendedProps": { "status": "occupied", ... }
     *   },
     *   ...
     * ]
     */
    public function events(Property $property): \Illuminate\Http\JsonResponse
    {
        if ($property->landlord_id !== Auth::id()) {
            abort(403);
        }

        return response()->json($this->buildEvents($property));
    }

    /*
    |==========================================================================
    | JSON EVENTS — For FullCalendar (Public/Tenant)
    |==========================================================================
    */

    /**
     * Return calendar events for the public property page.
     * Route: GET /properties/{property}/availability
     *
     * Same data as the landlord version but accessible publicly.
     * Tenant names are hidden for privacy — just shows "Occupied".
     */
    public function publicEvents(Property $property): \Illuminate\Http\JsonResponse
    {
        // Only show for available/occupied properties (not drafts)
        if ($property->status === 'draft') {
            abort(404);
        }

        return response()->json($this->buildEvents($property, isPublic: true));
    }

    /*
    |==========================================================================
    | SHARED — Build Events Array
    |==========================================================================
    */

    /**
     * Build the FullCalendar events array from the property's lease history.
     *
     * @param Property $property
     * @param bool     $isPublic — hide tenant names if true
     * @return array
     */
    private function buildEvents(Property $property, bool $isPublic = false): array
    {
        $events = [];
        $today  = Carbon::today();

        /*
        | Load all leases for this property sorted by start date.
        | We include all statuses so we can show historical occupied periods.
        */
        $leases = Lease::where('property_id', $property->id)
            ->with('tenant')
            ->orderBy('start_date', 'asc')
            ->get();

        /*
        | Step 1: Add OCCUPIED events for each lease.
        | Each lease = a red block on the calendar.
        */
        foreach ($leases as $lease) {
            $title = match($lease->status) {
                'active'     => $isPublic ? 'Occupied'  : 'Occupied — ' . $lease->tenant->name,
                'terminated' => $isPublic ? 'Ended Early' : 'Ended Early — ' . $lease->tenant->name,
                'expired'    => $isPublic ? 'Past Tenancy' : 'Past Tenancy — ' . $lease->tenant->name,
                default      => 'Occupied',
            };

            $events[] = [
                'title'         => $title,
                'start'         => $lease->start_date->format('Y-m-d'),
                /*
                | FullCalendar end dates are EXCLUSIVE — add 1 day.
                | So a lease ending March 31 needs end: April 1 to
                | include March 31 in the highlighted range.
                */
                'end'           => $lease->end_date->addDay()->format('Y-m-d'),
                'color'         => '#dc3545',  // Red — occupied
                'textColor'     => '#fff',
                'display'       => 'background',
                'extendedProps' => [
                    'status'      => $lease->status,
                    'lease_id'    => $lease->id,
                    'start_label' => $lease->start_date->format('d M Y'),
                    'end_label'   => $lease->end_date->format('d M Y'),
                    'tenant'      => $isPublic ? null : $lease->tenant->name,
                    'type'        => 'occupied',
                ],
            ];
        }

        /*
        | Step 2: Add AVAILABLE events in gaps between leases.
        | Any gap between lease end and next lease start = available.
        | Also add available event for the future if property is available now.
        */
        if ($leases->isNotEmpty()) {

            /*
            | Check the gap BEFORE the first lease
            */
            $firstLease = $leases->first();
            if ($firstLease->start_date->isAfter($today)) {
                // There's time before the first ever lease — show as available
                $events[] = $this->availableEvent(
                    $today,
                    $firstLease->start_date->subDay(),
                    'Available Now'
                );
            }

            /*
            | Check gaps BETWEEN leases
            */
            for ($i = 0; $i < $leases->count() - 1; $i++) {
                $currentEnd  = $leases[$i]->end_date;
                $nextStart   = $leases[$i + 1]->start_date;

                if ($nextStart->isAfter($currentEnd->addDay())) {
                    $events[] = $this->availableEvent(
                        $currentEnd->addDay(),
                        $nextStart->subDay(),
                        'Available'
                    );
                }
            }

            /*
            | Check gap AFTER the last lease (future availability)
            */
            $lastLease = $leases->last();
            if (in_array($lastLease->status, ['expired', 'terminated'])) {
                // Last lease ended — property is available going forward
                $fromDate = $lastLease->end_date->addDay();
                if (!$fromDate->isFuture()) {
                    $fromDate = $today;
                }
                $events[] = $this->availableEvent(
                    $fromDate,
                    Carbon::today()->addYear(),
                    'Available'
                );
            } elseif ($lastLease->status === 'active') {
                // Active lease — show available AFTER it ends
                $afterEnd = $lastLease->end_date->copy()->addDay();
                $events[] = $this->availableEvent(
                    $afterEnd,
                    $afterEnd->copy()->addYear(),
                    'Available from ' . $lastLease->end_date->format('d M Y')
                );
            }

        } else {
            /*
            | No leases at all — show based on property status
            */
            if ($property->status === 'available') {
                $events[] = $this->availableEvent(
                    $today,
                    $today->copy()->addYear(),
                    'Available Now'
                );
            } elseif ($property->status === 'unavailable') {
                $events[] = [
                    'title'   => 'Unavailable',
                    'start'   => $today->format('Y-m-d'),
                    'end'     => $today->copy()->addMonths(6)->format('Y-m-d'),
                    'color'   => '#6c757d',
                    'display' => 'background',
                    'extendedProps' => ['type' => 'unavailable'],
                ];
            }
        }

        return $events;
    }

    /**
     * Helper to build a green "Available" event object.
     *
     * @param Carbon $start
     * @param Carbon $end
     * @param string $title
     */
    private function availableEvent(Carbon $start, Carbon $end, string $title): array
    {
        return [
            'title'         => $title,
            'start'         => $start->format('Y-m-d'),
            'end'           => $end->addDay()->format('Y-m-d'),
            'color'         => '#28a745',  // Green — available
            'textColor'     => '#fff',
            'display'       => 'background',
            'extendedProps' => ['type' => 'available'],
        ];
    }
}
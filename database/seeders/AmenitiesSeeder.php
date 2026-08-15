<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Amenity;

/**
 * AmenitiesSeeder
 * ----------------
 * Seeds 25 default amenities with Solar iconify icons and categories.
 * Solar icons are used because the admin template (Lahomes) already
 * loads Iconify — so these render without any extra CSS.
 *
 * Icon format: "solar:icon-name-style"
 * Browse: https://icon-sets.iconify.design/solar/
 *
 * RUN:
 *   php artisan db:seed --class=AmenitiesSeeder
 */
class AmenitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks so we can truncate safely
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Amenity::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $amenities = [

            // ── Utilities ────────────────────────────────────────────
            ['name' => 'Running Water',     'icon' => 'solar:drop-bold-duotone',         'category' => 'Utilities'],
            ['name' => 'Electricity (PHCN)','icon' => 'solar:electricity-bold-duotone',  'category' => 'Utilities'],
            ['name' => 'Solar Power',       'icon' => 'solar:sun-bold-duotone',           'category' => 'Utilities'],
            ['name' => 'Backup Generator',  'icon' => 'solar:battery-charge-bold-duotone','category' => 'Utilities'],
            ['name' => 'Borehole Water',    'icon' => 'solar:waterfall-down-bold-duotone','category' => 'Utilities'],
            ['name' => 'Gas Supply',        'icon' => 'solar:fire-bold-duotone',          'category' => 'Utilities'],

            // ── Security ─────────────────────────────────────────────
            ['name' => 'CCTV Cameras',      'icon' => 'solar:cctv-bold-duotone',          'category' => 'Security'],
            ['name' => 'Security Guard',    'icon' => 'solar:shield-user-bold-duotone',   'category' => 'Security'],
            ['name' => 'Gated Estate',      'icon' => 'solar:door-lock-bold-duotone',     'category' => 'Security'],
            ['name' => 'Intercom System',   'icon' => 'solar:phone-bold-duotone',         'category' => 'Security'],
            ['name' => 'Fence & Gate',      'icon' => 'solar:shield-bold-duotone',        'category' => 'Security'],

            // ── Interior ─────────────────────────────────────────────
            ['name' => 'Air Conditioning',  'icon' => 'solar:wind-bold-duotone',          'category' => 'Interior'],
            ['name' => 'Ceiling Fan',       'icon' => 'solar:airbuds-bold-duotone',       'category' => 'Interior'],
            ['name' => 'Wardrobe/Closet',   'icon' => 'solar:box-bold-duotone',           'category' => 'Interior'],
            ['name' => 'Tiled Floors',      'icon' => 'solar:layers-bold-duotone',        'category' => 'Interior'],
            ['name' => 'Kitchen Cabinets',  'icon' => 'solar:kitchen-bold-duotone',       'category' => 'Interior'],

            // ── Outdoor ──────────────────────────────────────────────
            ['name' => 'Parking Space',     'icon' => 'solar:parking-bold-duotone',       'category' => 'Outdoor'],
            ['name' => 'Swimming Pool',     'icon' => 'solar:swimming-bold-duotone',      'category' => 'Outdoor'],
            ['name' => 'Garden/Compound',   'icon' => 'solar:trees-bold-duotone',         'category' => 'Outdoor'],
            ['name' => 'Boys Quarters (BQ)','icon' => 'solar:home-bold-duotone',          'category' => 'Outdoor'],

            // ── Connectivity ─────────────────────────────────────────
            ['name' => 'Internet/WiFi Ready','icon' => 'solar:wifi-bold-duotone',         'category' => 'Connectivity'],
            ['name' => 'Cable TV Ready',    'icon' => 'solar:tv-bold-duotone',            'category' => 'Connectivity'],

            // ── Building ─────────────────────────────────────────────
            ['name' => 'Elevator/Lift',     'icon' => 'solar:elevator-bold-duotone',      'category' => 'Building'],
            ['name' => 'Rooftop Access',    'icon' => 'solar:buildings-bold-duotone',     'category' => 'Building'],
            ['name' => 'Pop Ceiling',       'icon' => 'solar:home-2-bold-duotone',        'category' => 'Building'],
        ];

        foreach ($amenities as $amenity) {
            Amenity::create([
                'name'      => $amenity['name'],
                'icon'      => $amenity['icon'],
                'category'  => $amenity['category'],
                'is_active' => true,
            ]);
        }
    }
}
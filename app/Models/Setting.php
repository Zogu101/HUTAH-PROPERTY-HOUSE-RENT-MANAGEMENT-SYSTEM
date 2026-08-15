<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Setting Model
 * --------------
 * Stores global platform configuration as key-value pairs.
 * Managed exclusively by the Super Admin.
 *
 * NO RELATIONSHIPS — this is a standalone configuration table.
 *
 * USAGE EXAMPLES:
 *   // Get a setting value:
 *   Setting::get('service_fee_type')    // returns 'percentage'
 *   Setting::get('service_fee_value')   // returns '2.5'
 *
 *   // Set a setting value:
 *   Setting::set('service_fee_value', '3.0')
 */
class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'description',
        'group',
    ];

    /*
    |==========================================================================
    | STATIC HELPER METHODS
    |==========================================================================
    | These make reading and writing settings very clean throughout your app.
    | Instead of: Setting::where('key', 'fee_type')->value('value')
    | You write:  Setting::get('fee_type')
    */

    /**
     * Get a setting value by key.
     * Returns the default value if the key does not exist.
     *
     * We cache settings for 60 minutes to avoid hitting the
     * database on every page load — settings rarely change.
     *
     * Usage: Setting::get('service_fee_type', 'percentage')
     *
     * @param string $key     — the setting key
     * @param mixed  $default — value to return if key not found
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value by key.
     * Creates the record if it does not exist (upsert).
     * Clears the cache for this key so the new value is used immediately.
     *
     * Usage: Setting::set('service_fee_value', '2.5')
     *
     * @param string $key
     * @param mixed  $value
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        // Clear the cached value so the new value takes effect immediately
        Cache::forget("setting_{$key}");
    }
}
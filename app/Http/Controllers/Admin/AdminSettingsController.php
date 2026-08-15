<?php
// FILE: app/Http/Controllers/Admin/AdminSettingsController.php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
 
/**
 * AdminSettingsController
 * ------------------------
 * Manages platform-wide settings — service fees, referrals, etc.
 * Uses the Setting model's static get() and set() methods.
 */
class AdminSettingsController extends Controller
{
    public function index()
    {
        /*
        | Load all settings grouped by their 'group' column.
        | Grouped view makes the settings page much easier to navigate.
        */
        $settings = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');
 
        return view('admin.settings.index', compact('settings'));
    }
 
    public function update(Request $request)
    {
        $request->validate([
            'settings'   => ['required', 'array'],
            'settings.*' => ['nullable', 'string'],
        ]);
 
        /*
        | Loop through the submitted settings and save each one.
        | Setting::set() handles upsert and cache clearing automatically.
        */
        foreach ($request->settings as $key => $value) {
            Setting::set($key, $value);
        }
 
        return back()->with('success', 'Platform settings updated successfully.');
    }
}
 

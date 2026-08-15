<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

/**
 * ProfileController
 * ------------------
 * Handles profile management for ALL roles (tenant, landlord, admin).
 * One controller, role-adaptive views.
 *
 * ROUTES (add to each role group + admin group):
 *   GET  /profile              → show()
 *   PUT  /profile              → update()        (name, phone, extra fields)
 *   POST /profile/photo        → updatePhoto()   (profile photo upload)
 *   PUT  /profile/password     → changePassword()
 *   PUT  /profile/bank         → updateBank()    (landlord payout details)
 */
class ProfileController extends Controller
{
    /**
     * Show the profile page.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Update name, phone, and role-specific fields.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ];

        // Tenant-only fields
        if ($user->isTenant()) {
            $rules['date_of_birth']    = ['nullable', 'date'];
            $rules['national_id']      = ['nullable', 'string', 'max:20'];
            $rules['income_range']     = ['nullable', 'string'];
            $rules['current_address']  = ['nullable', 'string', 'max:500'];
        }

        $validated = $request->validate($rules);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Upload a new profile photo.
     * Deletes the old photo from storage.
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $user = Auth::user();

        // Delete old photo if exists
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Store new photo
        $path = $request->file('photo')->store('profiles', 'public');

        $user->update(['profile_photo' => $path]);

        return back()->with('success', 'Profile photo updated.');
    }

    /**
     * Change password.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Update bank payout details (landlord only).
     */
    public function updateBank(Request $request)
    {
        $user = Auth::user();

        if (!$user->isLandlord()) {
            abort(403);
        }

        $request->validate([
            'bank_name'           => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'size:10', 'regex:/^[0-9]{10}$/'],
            'bank_account_name'   => ['required', 'string', 'max:255'],
        ], [
            'bank_account_number.size'  => 'Account number must be exactly 10 digits.',
            'bank_account_number.regex' => 'Account number must contain only digits.',
        ]);

        $user->update([
            'bank_name'           => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_account_name'   => $request->bank_account_name,
        ]);

        return back()->with('success', 'Bank details saved successfully.');
    }
}
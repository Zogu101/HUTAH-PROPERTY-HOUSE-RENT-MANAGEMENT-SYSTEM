<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * RegisterRequest
 * ----------------
 * Handles all validation for the registration form.
 *
 * By using a Form Request, we keep the controller clean —
 * all validation logic lives here, not in the controller method.
 *
 * If ANY rule fails, Laravel automatically redirects back
 * to the form with the errors — you do not need to handle
 * this manually in the controller.
 */
class RegisterRequest extends FormRequest
{
    /**
     * Anyone can access the registration form — no auth needed.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for the registration form.
     *
     * These run SERVER-SIDE — even if someone bypasses the
     * frontend validation, the server always validates.
     */
    public function rules(): array
    {
        return [
            /*
            | Full legal name.
            | 'string' = must be text
            | 'max:255' = no longer than 255 characters
            */
            'name' => ['required', 'string', 'max:255'],

            /*
            | Email must be unique in the users table.
            | 'email:rfc,dns' = validates format AND checks DNS record exists
            | 'unique:users' = no two accounts can share the same email
            */
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users'],

            /*
            | Phone number — basic Nigerian format validation.
            | regex allows: 08012345678, +2348012345678, 2348012345678
            */
            'phone' => ['required', 'string', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'max:15'],

            /*
            | Role — must be one of the two public roles.
            | 'super_admin' is NOT in this list — admin is created via seeder only.
            | 'in:landlord,tenant' ensures no one can register as admin via the form.
            */
            'role' => ['required', 'string', 'in:landlord,tenant'],

            /*
            | Password rules matching your project scope:
            |   ✓ Minimum 8 characters
            |   ✓ At least one uppercase letter
            |   ✓ At least one lowercase letter
            |   ✓ At least one number
            |   ✓ At least one special character (@, #, !, $, % etc.)
            |
            | Password::min(8) starts the chain.
            | ->mixedCase() requires upper + lower.
            | ->numbers()    requires at least one digit.
            | ->symbols()    requires at least one special character.
            | ->confirmed()  requires 'password_confirmation' field to match.
            */
            'password' => [
                'required',
                'string',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                'confirmed', // Requires a 'password_confirmation' field in the form
            ],

            /*
            | Optional referral code — if provided, must exist in users table.
            | 'exists:users,referral_code' checks the referral_code column.
            */
            'referral_code' => ['nullable', 'string', 'exists:users,referral_code'],
        ];
    }

    /**
     * Custom error messages shown to the user.
     * These override Laravel's default generic messages.
     */
    public function messages(): array
    {
        return [
            'name.required'          => 'Please enter your full name.',
            'email.required'         => 'Please enter your email address.',
            'email.email'            => 'Please enter a valid email address.',
            'email.unique'           => 'An account with this email already exists.',
            'phone.required'         => 'Please enter your phone number.',
            'phone.regex'            => 'Please enter a valid phone number.',
            'role.required'          => 'Please select whether you are a Landlord or Tenant.',
            'role.in'                => 'Please select a valid role: Landlord or Tenant.',
            'password.required'      => 'Please create a password.',
            'password.confirmed'     => 'The passwords you entered do not match.',
            'referral_code.exists'   => 'This referral code is not valid.',
        ];
    }
}
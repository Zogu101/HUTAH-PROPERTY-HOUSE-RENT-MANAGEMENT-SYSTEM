{{--
|--------------------------------------------------------------------------
| Avatar Partial
|--------------------------------------------------------------------------
| File: resources/views/partials/avatar.blade.php
|
| USAGE: @include('partials.avatar', ['user' => $user, 'size' => 40])
|
| Shows the user's profile photo if uploaded, otherwise shows
| a coloured circle with their initial.
|
| VARIABLES:
|   $user  — the User model instance
|   $size  — diameter in px (default: 40)
|   $class — extra CSS classes (optional)
--}}
@php
    $size    = $size ?? 40;
    $class   = $class ?? '';
    $initial = strtoupper(substr($user->name ?? '?', 0, 1));
    $color   = match($user->role ?? 'tenant') {
        'landlord'    => '#4361ee',
        'super_admin' => '#7b2d8b',
        default       => '#198754',
    };
@endphp

@if(!empty($user->profile_photo))
    <img src="{{ asset('storage/' . $user->profile_photo) }}"
         alt="{{ $user->name }}"
         class="rounded-circle {{ $class }}"
         style="width:{{ $size }}px;height:{{ $size }}px;object-fit:cover;flex-shrink:0;">
@else
    <div class="rounded-circle d-flex align-items-center justify-content-center
                text-white fw-bold flex-shrink-0 {{ $class }}"
         style="width:{{ $size }}px;height:{{ $size }}px;
                font-size:{{ round($size * 0.4) }}px;
                background:{{ $color }};">
        {{ $initial }}
    </div>
@endif
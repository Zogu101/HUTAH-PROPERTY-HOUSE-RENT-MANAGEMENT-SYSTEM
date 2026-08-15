@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ $user->name }}</h4>
        <p>{{ $user->email }} | {{ $user->phone }}</p>
        <p>Role: {{ ucfirst($user->role) }}</p>
        <p>Status: {{ $user->is_banned ? 'Banned' : ($user->is_active ? 'Active' : 'Suspended') }}</p>
        <p>Joined: {{ $user->created_at->format('d M Y') }}</p>
        <!-- Add suspend/ban/reactivate buttons same as list page -->
    </div>
</div>
@endsection

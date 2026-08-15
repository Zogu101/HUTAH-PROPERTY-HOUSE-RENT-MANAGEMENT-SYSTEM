{{--
| File: resources/views/landlord/messages/inbox.blade.php
| Route: GET /landlord/messages
--}}
@extends('layouts.landlord')
@section('title', 'Messages')
@section('page_title', 'Messages')
@section('breadcrumb')
    <li class="breadcrumb-item active">Messages</li>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">
            <iconify-icon icon="solar:chat-round-bold-duotone"
                          class="me-2 text-primary fs-20"></iconify-icon>
            Conversations
        </h4>
    </div>
    <div class="card-body p-0">
        @forelse($leases as $lease)
            <a href="{{ route('landlord.messages.conversation', $lease) }}"
               class="d-flex align-items-center gap-3 p-3 text-decoration-none border-bottom
                      {{ $lease->unread_count > 0 ? 'bg-primary bg-opacity-5' : '' }}"
               style="transition:background 0.15s;"
               onmouseover="this.style.background='#f8f9fa'"
               onmouseout="this.style.background='{{ $lease->unread_count > 0 ? 'rgba(13,110,253,0.05)' : 'transparent' }}'">

                {{-- Profile Photo or Initial --}}
                @include('partials.avatar', ['user' => $lease->tenant, 'size' => 46])

                {{-- Info --}}
                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="fw-semibold text-dark mb-0 fz14">
                            {{ $lease->tenant->name }}
                        </p>
                        <p class="text-muted fz12 mb-0 flex-shrink-0 ms-2">
                            {{ $lease->last_message?->created_at->diffForHumans() ?? '' }}
                        </p>
                    </div>
                    <p class="text-muted fz12 mb-0">
                        {{ Str::limit($lease->property->title, 40) }}
                    </p>
                    @if($lease->last_message)
                        <p class="fz13 mb-0 text-truncate
                                  {{ $lease->unread_count > 0 ? 'fw-semibold text-dark' : 'text-muted' }}">
                            {{ Str::limit($lease->last_message->body, 55) }}
                        </p>
                    @else
                        <p class="text-muted fz13 mb-0 fst-italic">No messages yet</p>
                    @endif
                </div>

                {{-- Unread Badge --}}
                @if($lease->unread_count > 0)
                    <span class="badge bg-danger rounded-pill flex-shrink-0">
                        {{ $lease->unread_count }}
                    </span>
                @endif
            </a>
        @empty
            <div class="text-center py-5">
                <iconify-icon icon="solar:chat-round-broken"
                              class="fs-48 text-muted d-block mb-3"></iconify-icon>
                <h5 class="text-muted">No conversations yet</h5>
                <p class="text-muted small mb-0">
                    Conversations appear here when you have active leases.
                </p>
            </div>
        @endforelse
    </div>
</div>

@endsection
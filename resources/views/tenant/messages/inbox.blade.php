{{--
|--------------------------------------------------------------------------
| Tenant — Messages (Inbox + Conversation in one page)
|--------------------------------------------------------------------------
| File: resources/views/tenant/messages/inbox.blade.php
| Route: GET /tenant/messages
|
| Tenants have ONE conversation thread — with their landlord.
| This page loads the full thread directly (no list needed).
| Uses the Homez tenant dashboard layout (.ps-widget style).
--}}
@extends('layouts.tenant')

@section('title', 'Messages')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Messages</h2>
            <p class="text">
                Your direct conversation with your landlord.
                All messages are private and secure.
            </p>
        </div>
    </div>
</div>

@if(!$lease)
    {{-- ================================================================
         NO ACTIVE LEASE STATE
    ================================================================ --}}
    <div class="row">
        <div class="col-lg-8 m-auto">
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p50 text-center">
                <div class="mb25">
                    <div class="d-inline-flex align-items-center justify-content-center
                                rounded-circle mb20"
                         style="width:80px;height:80px;
                                background:linear-gradient(135deg,#fff3e0,#ffe0b2);">
                        <i class="flaticon-chat-1"
                           style="font-size:36px;color:#e56a00;"></i>
                    </div>
                    <h4 class="title">No Active Lease</h4>
                    <p class="text fz15">
                        You need an active lease to message your landlord.
                        Browse available properties to find your next home.
                    </p>
                </div>
                <a href="{{ route('properties.index') }}"
                   class="ud-btn btn-thm bdrs60">
                    Browse Properties <i class="fal fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>

@else
    {{-- ================================================================
         ACTIVE LEASE — FULL CHAT UI
    ================================================================ --}}
    <div class="row">
        <div class="col-lg-12">

            {{-- Chat Card --}}
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 mb30"
                 style="overflow:hidden;display:flex;flex-direction:column;
                        height:calc(100vh - 280px);min-height:500px;">

                {{-- ─── CHAT HEADER ─────────────────────────────────── --}}
                <div class="d-flex align-items-center justify-content-between
                             p20 bdbt1"
                     style="background:#fafafa;flex-shrink:0;">

                    {{-- Landlord info --}}
                    <div class="d-flex align-items-center gap-3">

                        {{-- Landlord avatar --}}
                        @if($lease->landlord->profile_photo)
                            <img src="{{ asset('storage/' . $lease->landlord->profile_photo) }}"
                                 alt="{{ $lease->landlord->name }}"
                                 class="rounded-circle"
                                 style="width:48px;height:48px;object-fit:cover;
                                        border:2px solid #e56a00;flex-shrink:0;">
                        @else
                            <div class="rounded-circle d-flex align-items-center
                                        justify-content-center text-white fw600"
                                 style="width:48px;height:48px;font-size:18px;
                                        background:linear-gradient(135deg,#4361ee,#3a0ca3);
                                        flex-shrink:0;">
                                {{ strtoupper(substr($lease->landlord->name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <p class="fw600 dark-color fz15 mb0">
                                {{ $lease->landlord->name }}
                            </p>
                            <p class="text fz13 mb0 d-flex align-items-center gap-1">
                                <span class="d-inline-block rounded-circle bg-success"
                                      style="width:7px;height:7px;"></span>
                                Landlord &middot;
                                {{ Str::limit($lease->property->title, 35) }}
                            </p>
                        </div>
                    </div>

                    {{-- Property badge --}}
                    <div class="d-none d-md-block">
                        <span class="bdrs20 fz12 fw500 px-3 py-1"
                              style="background:#fff3e0;color:#e56a00;
                                     border:1px solid #ffd08a;">
                            <i class="flaticon-home mr5"></i>
                            {{ $lease->property->city }}, {{ $lease->property->state }}
                        </span>
                    </div>
                </div>

                {{-- ─── MESSAGES AREA ───────────────────────────────── --}}
                <div id="chatMessages"
                     style="flex:1;overflow-y:auto;padding:20px;
                            background:linear-gradient(180deg,#f8f9fa 0%,#ffffff 100%);">

                    @if($messages->isEmpty())
                        <div class="text-center py-5">
                            <div class="d-inline-flex align-items-center
                                        justify-content-center rounded-circle mb20"
                                 style="width:64px;height:64px;background:#f0f2f5;">
                                <i class="flaticon-chat-1"
                                   style="font-size:28px;color:#aaa;"></i>
                            </div>
                            <p class="text fz14 mb-0">
                                No messages yet. Say hello to your landlord!
                            </p>
                        </div>
                    @else
                        {{-- Date grouping + messages --}}
                        @php $lastDate = null; @endphp

                        @foreach($messages as $message)
                            @php
                                $msgDate = $message->created_at->format('Y-m-d');
                                $isMine  = $message->sender_id === Auth::id();
                            @endphp

                            {{-- Date divider --}}
                            @if($msgDate !== $lastDate)
                                <div class="text-center mb15 mt10">
                                    <span class="fz12 px-3 py-1 bdrs20"
                                          style="background:#f0f2f5;color:#999;">
                                        {{ $message->created_at->isToday()
                                            ? 'Today'
                                            : ($message->created_at->isYesterday()
                                                ? 'Yesterday'
                                                : $message->created_at->format('d M Y')) }}
                                    </span>
                                </div>
                                @php $lastDate = $msgDate; @endphp
                            @endif

                            {{-- Message bubble --}}
                            <div class="d-flex align-items-end gap-2 mb15
                                        {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}">

                                {{-- Other person avatar (left side only) --}}
                                @unless($isMine)
                                    @if($lease->landlord->profile_photo)
                                        <img src="{{ asset('storage/' . $lease->landlord->profile_photo) }}"
                                             alt=""
                                             class="rounded-circle flex-shrink-0"
                                             style="width:32px;height:32px;object-fit:cover;
                                                    border:1.5px solid #dee2e6;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center
                                                    justify-content-center text-white fw600 flex-shrink-0"
                                             style="width:32px;height:32px;font-size:12px;
                                                    background:linear-gradient(135deg,#4361ee,#3a0ca3);">
                                            {{ strtoupper(substr($lease->landlord->name, 0, 1)) }}
                                        </div>
                                    @endif
                                @endunless

                                {{-- Bubble --}}
                                <div style="max-width:65%;">
                                    <div style="
                                        padding:10px 14px;
                                        border-radius:{{ $isMine ? '16px 16px 4px 16px' : '16px 16px 16px 4px' }};
                                        background:{{ $isMine ? 'linear-gradient(135deg,#e56a00,#ff8f00)' : '#f0f2f5' }};
                                        color:{{ $isMine ? '#fff' : '#333' }};
                                        word-break:break-word;">
                                        <p class="mb0 fz14" style="line-height:1.5;">
                                            {{ $message->body }}
                                        </p>
                                    </div>
                                    <p class="mb0 mt5"
                                       style="font-size:11px;color:#aaa;
                                              text-align:{{ $isMine ? 'right' : 'left' }};">
                                        {{ $message->created_at->format('g:i A') }}
                                        @if($isMine)
                                            &nbsp;
                                            <i class="ri-check-double-line"
                                               style="color:{{ $message->is_read ? '#4CAF50' : '#aaa' }};"></i>
                                        @endif
                                    </p>
                                </div>

                                {{-- My avatar (right side only) --}}
                                @if($isMine)
                                    @if(auth()->user()->profile_photo)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                             alt=""
                                             class="rounded-circle flex-shrink-0"
                                             style="width:32px;height:32px;object-fit:cover;
                                                    border:1.5px solid #e56a00;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center
                                                    justify-content-center text-white fw600 flex-shrink-0"
                                             style="width:32px;height:32px;font-size:12px;
                                                    background:linear-gradient(135deg,#198754,#0d6e3d);">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                @endif

                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- ─── MESSAGE INPUT ───────────────────────────────── --}}
                <div style="flex-shrink:0;border-top:1px solid #f0f0f0;
                             background:#fff;padding:16px 20px;">

                    @error('body')
                        <p class="text-danger fz12 mb10">{{ $message }}</p>
                    @enderror

                    <form method="POST"
                          action="{{ route('tenant.messages.send', $lease) }}"
                          id="messageForm">
                        @csrf

                        <div class="d-flex align-items-end gap-2">
                            {{-- Input area --}}
                            <div style="flex:1;position:relative;">
                                <textarea
                                    name="body"
                                    id="messageInput"
                                    rows="1"
                                    placeholder="Type a message to {{ $lease->landlord->name }}..."
                                    class="form-control"
                                    style="resize:none;border-radius:24px;
                                           padding:10px 18px;
                                           border:1.5px solid #e0e0e0;
                                           font-size:14px;
                                           transition:border-color 0.2s;
                                           max-height:120px;overflow-y:auto;"
                                    onkeydown="handleKey(event)"
                                    oninput="autoResize(this)"
                                    required>{{ old('body') }}</textarea>
                            </div>

                            {{-- Send button --}}
                            <button type="submit"
                                    class="ud-btn btn-thm"
                                    style="border-radius:50%;width:46px;height:46px;
                                           padding:0;flex-shrink:0;
                                           display:flex;align-items:center;
                                           justify-content:center;">
                                <i class="ri-send-plane-fill fz18"></i>
                            </button>
                        </div>

                        <p class="text fz11 mt5 mb0 text-center" style="color:#ccc;">
                            Press Enter to send &middot; Shift+Enter for new line
                        </p>
                    </form>
                </div>

            </div>
            {{-- end chat card --}}

        </div>
    </div>

@endif

@endsection

@push('scripts')
<script>
// Auto-scroll to bottom on load
const chatMessages = document.getElementById('chatMessages');
if (chatMessages) {
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Enter to send, Shift+Enter for newline
function handleKey(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        document.getElementById('messageForm').submit();
    }
}

// Auto-resize textarea
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

// Focus style on textarea
const input = document.getElementById('messageInput');
if (input) {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#e56a00';
        this.style.boxShadow = '0 0 0 3px rgba(229,106,0,0.1)';
    });
    input.addEventListener('blur', function() {
        this.style.borderColor = '#e0e0e0';
        this.style.boxShadow = 'none';
    });
}
</script>
@endpush
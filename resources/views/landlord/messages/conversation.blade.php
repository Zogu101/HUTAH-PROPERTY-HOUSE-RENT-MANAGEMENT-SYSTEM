{{--
| File: resources/views/landlord/messages/conversation.blade.php
| Route: GET /landlord/messages/{lease}
--}}
@extends('layouts.landlord')
@section('title', 'Chat — ' . $lease->tenant->name)
@section('page_title', 'Conversation')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.messages.index') }}">Messages</a>
    </li>
    <li class="breadcrumb-item active">{{ $lease->tenant->name }}</li>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-8 mx-auto">
        <div class="card">

            {{-- Chat Header with photo --}}
            <div class="card-header d-flex align-items-center gap-3">
                @include('partials.avatar', ['user' => $lease->tenant, 'size' => 42])
                <div>
                    <p class="fw-semibold mb-0">{{ $lease->tenant->name }}</p>
                    <p class="text-muted fz12 mb-0">
                        {{ Str::limit($lease->property->title, 45) }}
                        &middot;
                        <span class="text-success">Active Lease</span>
                    </p>
                </div>
            </div>

            {{-- Messages --}}
            <div class="card-body p-3"
                 id="chatBox"
                 style="height:460px;overflow-y:auto;background:#f0f2f5;">

                @if($messages->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <iconify-icon icon="solar:chat-dots-broken"
                                      class="fs-48 d-block mb-3"></iconify-icon>
                        <p class="fz14">Start the conversation with {{ $lease->tenant->name }}</p>
                    </div>
                @else
                    @foreach($messages as $message)
                        @php $isMine = $message->sender_id === Auth::id(); @endphp

                        <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}
                                    align-items-end gap-2 mb-3">

                            {{-- Other person's avatar (left side) --}}
                            @unless($isMine)
                                @include('partials.avatar', [
                                    'user' => $message->sender,
                                    'size' => 32,
                                ])
                            @endunless

                            {{-- Bubble --}}
                            <div style="max-width:68%;
                                        background:{{ $isMine ? '#4361ee' : '#fff' }};
                                        color:{{ $isMine ? '#fff' : '#333' }};
                                        border:{{ $isMine ? 'none' : '1px solid #dee2e6' }};
                                        border-radius:{{ $isMine ? '16px 16px 4px 16px' : '16px 16px 16px 4px' }};
                                        padding:10px 14px;">
                                <p class="mb-1" style="font-size:14px;line-height:1.5;">
                                    {{ $message->body }}
                                </p>
                                <p class="mb-0"
                                   style="font-size:11px;text-align:right;
                                          color:{{ $isMine ? 'rgba(255,255,255,0.65)' : '#aaa' }};">
                                    {{ $message->created_at->format('d M, g:i A') }}
                                    @if($isMine)
                                        <i class="ri-check-double-line ms-1 {{ $message->is_read ? 'text-info' : '' }}"></i>
                                    @endif
                                </p>
                            </div>

                            {{-- My avatar (right side) --}}
                            @if($isMine)
                                @include('partials.avatar', [
                                    'user' => auth()->user(),
                                    'size' => 32,
                                ])
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Input --}}
            <div class="card-footer p-3 bg-white">
                <form method="POST"
                      action="{{ route('landlord.messages.send', $lease) }}"
                      id="messageForm">
                    @csrf
                    <div class="d-flex gap-2 align-items-end">
                        <textarea name="body"
                                  class="form-control {{ $errors->has('body') ? 'is-invalid' : '' }}"
                                  rows="2"
                                  placeholder="Type a message... (Enter to send, Shift+Enter for new line)"
                                  id="messageInput"
                                  style="resize:none;border-radius:12px;">{{ old('body') }}</textarea>
                        <button type="submit"
                                class="btn btn-primary px-4"
                                style="border-radius:12px;height:60px;">
                            <i class="ri-send-plane-fill fs-18"></i>
                        </button>
                    </div>
                    @error('body')
                        <p class="text-danger fz12 mt-1 mb-0">{{ $message }}</p>
                    @enderror
                </form>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const chatBox = document.getElementById('chatBox');
chatBox.scrollTop = chatBox.scrollHeight;

document.getElementById('messageInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        document.getElementById('messageForm').submit();
    }
});
</script>
@endpush
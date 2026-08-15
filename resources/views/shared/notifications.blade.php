{{--
|--------------------------------------------------------------------------
| Shared — Full Notifications Page
|--------------------------------------------------------------------------
| Works for both landlord (extends layouts.landlord) and tenant
| (extends layouts.tenant). The layout is detected from the user role.
| Route: GET /notifications
--}}

@php
    $layout = auth()->user()->isLandlord() ? 'layouts.landlord'
        : (auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.tenant');
@endphp

@extends($layout)

@section('title', 'Notifications')
@section('page_title', 'All Notifications')

@section('breadcrumb')
    <li class="breadcrumb-item active">Notifications</li>
@endsection

@section('content')

@if(auth()->user()->isTenant())
    {{-- Tenant header style --}}
    <div class="row pb30">
        <div class="col-lg-12">
            <div class="dashboard_title_area">
                <h2>Notifications</h2>
                <p class="text">All your recent notifications.</p>
            </div>
        </div>
    </div>
@endif

@php
    $wrapClass = auth()->user()->isTenant()
        ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30'
        : 'card';
@endphp

<div class="{{ $wrapClass }}">
    @if(!auth()->user()->isTenant())
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">All Notifications</h4>
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                {{ $notifications->total() }} total
            </span>
        </div>
    @endif

    <div class="{{ auth()->user()->isTenant() ? '' : 'card-body p-0' }}">
        @forelse($notifications as $notif)
            @php
                $isUnread = is_null($notif->read_at);
                $data = $notif->data;
                $icons = [
                    'payment'     => ['ri-money-dollar-circle-line', '#27ae60'],
                    'lease'       => ['ri-file-paper-2-line', '#2980b9'],
                    'maintenance' => ['ri-tools-line', '#f39c12'],
                    'message'     => ['ri-discuss-line', '#8e44ad'],
                    'application' => ['ri-file-list-3-line', '#16a085'],
                    'system'      => ['ri-information-line', '#7f8c8d'],
                ];
                $icon = $icons[$data['type'] ?? 'system'] ?? $icons['system'];
            @endphp

            <div class="d-flex align-items-start gap-3 p-3
                         {{ $isUnread ? (auth()->user()->isTenant() ? '' : 'bg-primary bg-opacity-5') : '' }}
                         border-bottom">

                {{-- Icon --}}
                <div class="flex-shrink-0 rounded-circle d-flex align-items-center
                             justify-content-center"
                     style="width:40px;height:40px;background:{{ $icon[1] }}20;
                            color:{{ $icon[1] }};font-size:18px;">
                    <i class="{{ $icon[0] }}"></i>
                </div>

                {{-- Content --}}
                <div class="flex-grow-1">
                    <p class="fw-semibold mb-0 fz14 {{ $isUnread ? 'text-dark' : 'text-muted' }}">
                        {{ $data['title'] ?? 'Notification' }}
                    </p>
                    <p class="text-muted mb-1 fz13">
                        {{ $data['message'] ?? '' }}
                    </p>
                    <p class="text-muted mb-0 fz12">
                        {{ $notif->created_at->format('d M Y, g:i A') }}
                        · {{ $notif->created_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Unread dot + action --}}
                <div class="flex-shrink-0 d-flex align-items-center gap-2">
                    @if($isUnread)
                        <span class="bg-primary rounded-circle"
                              style="width:8px;height:8px;display:inline-block;"></span>
                    @endif
                    @if(!empty($data['url']))
                        <a href="{{ $data['url'] }}"
                           class="{{ auth()->user()->isTenant() ? 'ud-btn btn-thm2 bdrs60' : 'btn btn-light btn-sm' }}"
                           style="{{ auth()->user()->isTenant() ? 'font-size:11px;padding:4px 12px;' : '' }}">
                            View
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="text-center py-5">
                @if(auth()->user()->isTenant())
                    <i class="flaticon-bell fz50 d-block mb20" style="color:#ccc;"></i>
                    <h4 class="fw600 dark-color mb10">No notifications yet</h4>
                    <p class="text">Notifications about your lease, payments, and maintenance will appear here.</p>
                @else
                    <iconify-icon icon="solar:bell-off-broken" class="fs-48 text-muted d-block mb-3"></iconify-icon>
                    <h5 class="text-muted">No notifications yet</h5>
                @endif
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="{{ auth()->user()->isTenant() ? 'mt20' : 'card-footer border-top' }}">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@endsection
{{-- Tenant Sidebar Navigation --}}
<ul class="list-unstyled px-3">

    <li class="mb-1">
        <a href="{{ route('tenant.dashboard') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.dashboard') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-home fz16"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.application') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.application*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-document fz16"></i>
            <span>My Application</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.lease') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.lease*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-home-1 fz16"></i>
            <span>My Lease</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.payments.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.payments*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-money fz16"></i>
            <span>Payments</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.maintenance.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.maintenance*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-settings fz16"></i>
            <span>Maintenance</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.messages') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.messages*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="far fa-envelope fz16"></i>
            <span>Messages</span>
            @if(Auth::user()->unreadMessageCount() > 0)
                <span class="badge bg-danger ms-auto">
                    {{ Auth::user()->unreadMessageCount() }}
                </span>
            @endif
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tenant.disputes.create') }}"
        class="{{ request()->routeIs('tenant.disputes*') ? 'active' : '' }}">
            <i class="flaticon-flag"></i> Disputes
        </a>
    </li>

    <li class="mt-3 mb-1">
        <p class="text-muted fz12 px-3 mb-1" style="text-transform: uppercase; letter-spacing: 1px;">Account</p>
    </li>

    <li class="mb-1">
        <a href="{{ route('tenant.profile') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('tenant.profile*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="far fa-user-circle fz16"></i>
            <span>My Profile</span>
        </a>
    </li>

    <li class="mb-1">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none text-danger border-0 bg-transparent w-100">
                <i class="fas fa-sign-out-alt fz16"></i>
                <span>Logout</span>
            </button>
        </form>
    </li>

</ul>
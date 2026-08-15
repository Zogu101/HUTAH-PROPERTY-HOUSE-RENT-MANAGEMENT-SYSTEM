{{-- Landlord Sidebar Navigation --}}
<ul class="list-unstyled px-3">

    <li class="mb-1">
        <a href="{{ route('landlord.dashboard') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.dashboard') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-home fz16"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.properties.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.properties*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-home-1 fz16"></i>
            <span>My Properties</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.tenants.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.tenants*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="far fa-user fz16"></i>
            <span>My Tenants</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.payments.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.payments*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-money fz16"></i>
            <span>Payments</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.maintenance.index') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.maintenance*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-settings fz16"></i>
            <span>Maintenance</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.messages') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.messages*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="far fa-envelope fz16"></i>
            <span>Messages</span>
            @if(Auth::user()->unreadMessageCount() > 0)
                <span class="badge bg-danger ms-auto">
                    {{ Auth::user()->unreadMessageCount() }}
                </span>
            @endif
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.reports') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.reports*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-document fz16"></i>
            <span>Reports</span>
        </a>
    </li>

    <li class="mt-3 mb-1">
        <p class="text-muted fz12 px-3 mb-1" style="text-transform: uppercase; letter-spacing: 1px;">Account</p>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.profile') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.profile*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="far fa-user-circle fz16"></i>
            <span>My Profile</span>
        </a>
    </li>

    <li class="mb-1">
        <a href="{{ route('landlord.account') }}"
           class="d-flex align-items-center gap-2 py-2 px-3 rounded text-decoration-none
                  {{ request()->routeIs('landlord.account*') ? 'bg-primary text-white' : 'text-dark' }}">
            <i class="flaticon-bank fz16"></i>
            <span>Bank Account</span>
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
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('fav.png') }}" class="logo-icon" style="width:25px">
        </div>
        <div>
            <h4 class="logo-text">TowTrackWhiz</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-menu'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class='bx bxs-dashboard'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}">
                <div class="parent-icon"><i class='bx bx-user'></i></div>
                <div class="menu-title">Users</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.vehicles.index') }}">
                <div class="parent-icon"><i class='bx bx-car'></i></div>
                <div class="menu-title">Vehicles</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.alerts.index') }}">
                <div class="parent-icon"><i class='fa-solid fa-triangle-exclamation'></i></div>
                <div class="menu-title">Alerts</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.payouts.index') }}" class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="parent-icon"><i class='bx bx-task'></i></div>
                    <div class="menu-title">Payout Requests</div>
                </div>
                @if (pendingPayoutCount() > 0)
                    <span class="badge bg-danger  ms-2">{{ pendingPayoutCount() }}</span>
                @endif
            </a>
        </li>
        {{-- <li>
					<a href="{{ route('admin.logs.index') }}">
						<div class="parent-icon"><i class='bx bx-history'></i></div>
						<div class="menu-title">Activity Logs</div>
					</a>
				</li> --}}
        <li>
            <a href="{{ route('admin.lookups.index') }}">
                <div class="parent-icon"><i class='bx bx-history'></i></div>
                <div class="menu-title">Lookups</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.towing-patterns.index') }}">
                <div class="parent-icon"><i class='bx bx-map-alt'></i></div>
                <div class="menu-title">Towing Patterns</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.dispute-tow.index') }}">
                <div class="parent-icon"><i class='bx bx-list-check'></i></div>
                <div class="menu-title">Dispute a Tow</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.newsletter.index') }}">
                <div class="parent-icon"><i class='bx bx-envelope'></i></div>
                <div class="menu-title">Newsletter Subscriptions</div>
            </a>
        </li>


        <hr>
        <li>
            <a href="{{ route('logout') }}">
                <div class="parent-icon"><i class='bx bx-log-out-circle'></i>
                </div>
                <div class="menu-title">Logout</div>
            </a>
        </li>
    </ul>
    <!--end navigation-->
</div>

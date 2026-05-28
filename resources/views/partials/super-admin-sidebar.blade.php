<div class="page-sidebar">
    <ul class="x-navigation">
        <li class="xn-logo">
            <a href="{{ route('super-admin.dashboard') }}">
                <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink" class="brand-logo-mark">
                <span class="brand-logo-text">Super Admin</span>
            </a>
            <a href="#" class="x-navigation-control"></a>
        </li>

        <li class="xn-profile">
            <a href="#" class="profile-mini">
                <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink">
            </a>
            <div class="profile">
                <div class="profile-image">
                    <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink">
                </div>
                <div class="profile-data">
                    <div class="profile-data-name">wEkO_Scholink</div>
                    <div class="profile-data-title">System Control Center</div>
                </div>
            </div>
        </li>

        <li class="active">
            <a href="{{ route('super-admin.dashboard') }}">
                <span class="fa fa-dashboard"></span>
                <span class="xn-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="#schools-panel">
                <span class="fa fa-university"></span>
                <span class="xn-text">List of Schools</span>
            </a>
        </li>
        <li>
            <a href="#packages-panel">
                <span class="fa fa-signal"></span>
                <span class="xn-text">Package Metrics</span>
            </a>
        </li>
        <li>
            <a href="#users-panel">
                <span class="fa fa-users"></span>
                <span class="xn-text">User Governance</span>
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;background:none;border:none;color:#fff;text-align:left;padding:12px 15px;">
                    <span class="fa fa-sign-out"></span>
                    Logout
                </button>
            </form>
        </li>
    </ul>
</div>

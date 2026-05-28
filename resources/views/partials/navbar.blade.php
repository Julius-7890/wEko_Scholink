<!-- START X-NAVIGATION VERTICAL -->
<ul class="x-navigation x-navigation-horizontal x-navigation-panel">
    <li class="xn-icon-button">
        <a href="#" class="x-navigation-minimize"><span class="fa fa-dedent"></span></a>
    </li>

    <li class="xn-search">
        <div style="color:#fff;padding:13px 15px;font-weight:600;">
            wEkO_Scholink
            @if(auth()->user()?->school)
                <span style="font-weight:400;">| {{ auth()->user()->school->name }}</span>
            @endif
        </div>
    </li>

    <li class="xn-icon-button pull-right">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;color:#fff;padding:14px 15px;">
                <span class="fa fa-sign-out"></span>
            </button>
        </form>
    </li>
</ul>
<!-- END X-NAVIGATION VERTICAL -->

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible"
          content="IE=edge">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        wEkO_Scholink | Gifted Hands Inc
    </title>

    <!-- CSS -->
    <link rel="stylesheet"
          href="{{ asset('assets/css/theme-default.css') }}">

    <style>
        .x-navigation > li.xn-logo > a:first-child,
        .x-navigation.x-navigation-minimized > li.xn-logo > a:first-child {
            background: #0b2d63 !important;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 58px;
            padding: 7px 12px !important;
            text-indent: 0 !important;
            font-size: 18px !important;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 0;
            text-decoration: none;
        }

        .x-navigation > li.xn-logo > a:first-child:hover {
            background: #0a2755 !important;
        }

        .brand-logo-mark {
            width: 38px;
            height: 38px;
            object-fit: contain;
            flex: 0 0 auto;
            border-radius: 4px;
            background: #ffffff;
        }

        .brand-logo-text {
            display: block;
            white-space: nowrap;
        }

        .x-navigation.x-navigation-minimized > li.xn-logo > a:first-child {
            justify-content: center;
            width: 50px;
            padding: 6px !important;
        }

        .x-navigation.x-navigation-minimized .brand-logo-text {
            display: none;
        }

        .mobile-brand-bar {
            display: none;
        }

        .mobile-menu-button {
            border: 0;
            background: #0b2d63;
            color: #ffffff;
            border-radius: 4px;
            padding: 10px 12px;
            line-height: 1;
        }

        .table-mobile-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        body {
            background: #f7faff;
            color: #07133f;
        }

        .page-sidebar,
        .x-navigation,
        .x-navigation li,
        .x-navigation li > a,
        .x-navigation .xn-logo > a:first-child {
            background: #061b45 !important;
        }

        .x-navigation li.active > a,
        .x-navigation li > a:hover,
        .portal-nav-active {
            background: linear-gradient(135deg, #0b63ff, #1d4ed8) !important;
            color: #ffffff !important;
            border-radius: 7px;
        }

        .x-navigation li > a,
        .x-navigation button {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600;
        }

        .x-navigation li {
            padding: 2px 10px;
        }

        .x-navigation li > a {
            border-radius: 7px;
            font-size: 14px;
        }

        .portal-shell {
            clear: right;
            padding: 22px;
            background: #f7faff;
        }

        .portal-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 22px;
        }

        .portal-eyebrow {
            color: #536487;
            font-size: 14px;
            margin: 5px 0 0;
        }

        .portal-title {
            margin: 0;
            color: #061242;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .portal-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 32px;
            padding: 6px 11px;
            border: 1px solid #d7e0ef;
            border-radius: 7px;
            background: #ffffff;
            color: #14244f;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(15, 35, 80, 0.05);
        }

        .portal-grid {
            display: grid;
            gap: 14px;
        }

        .portal-grid.metrics {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 16px;
        }

        .portal-grid.two {
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
        }

        .portal-grid.three {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .portal-card {
            border: 1px solid #dce4f1;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 35, 80, 0.06);
        }

        .portal-card.pad {
            padding: 18px;
        }

        .metric-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 118px;
            padding: 18px;
        }

        .metric-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            font-size: 24px;
        }

        .metric-icon.blue { background: #eaf2ff; color: #0b63ff; }
        .metric-icon.green { background: #eafaf1; color: #16a34a; }
        .metric-icon.purple { background: #f2eaff; color: #7c3aed; }
        .metric-icon.orange { background: #fff4e5; color: #f97316; }
        .metric-icon.pink { background: #fff0f6; color: #db2777; }

        .metric-label {
            color: #52627e;
            font-size: 13px;
            font-weight: 700;
        }

        .metric-value {
            margin: 3px 0;
            color: #061242;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .metric-sub {
            color: #60708e;
            font-size: 12px;
        }

        .portal-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .portal-card-title {
            margin: 0;
            color: #07133f;
            font-size: 18px;
            font-weight: 800;
        }

        .portal-link {
            color: #0057ff;
            font-size: 13px;
            font-weight: 800;
        }

        .portal-table {
            width: 100%;
            border-collapse: collapse;
        }

        .portal-table th,
        .portal-table td {
            padding: 11px 10px;
            border-bottom: 1px solid #e8edf5;
            color: #17234d;
            font-size: 13px;
            vertical-align: middle;
        }

        .portal-table th {
            color: #65728e;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .portal-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .portal-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px;
            border: 1px solid #e5ebf5;
            border-radius: 7px;
            background: #fbfdff;
        }

        .portal-list-title {
            color: #07133f;
            font-weight: 800;
        }

        .portal-list-sub {
            margin-top: 3px;
            color: #667390;
            font-size: 12px;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 70px;
            padding: 5px 9px;
            border-radius: 6px;
            background: #eef4ff;
            color: #0b56d9;
            font-size: 12px;
            font-weight: 800;
        }

        .portal-badge.green { background: #e8f8ed; color: #138a3d; }
        .portal-badge.orange { background: #fff3e3; color: #d55b00; }
        .portal-badge.red { background: #ffecec; color: #d21f1f; }

        .portal-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .portal-action {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 54px;
            padding: 12px;
            border: 1px solid #dce4f1;
            border-radius: 7px;
            background: #ffffff;
            color: #0b2d63;
            font-weight: 800;
        }

        .portal-action:hover {
            border-color: #0b63ff;
            color: #0b63ff;
            text-decoration: none;
        }

        .portal-progress {
            height: 9px;
            border-radius: 999px;
            background: #e7ecf5;
            overflow: hidden;
        }

        .portal-progress > span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #22c55e, #0b63ff);
        }

        @media (max-width: 767px) {
            body {
                background: #f4f6f9;
                font-size: 15px;
            }

            .page-container {
                padding-top: 58px;
            }

            .mobile-brand-bar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 2000;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-height: 58px;
                padding: 8px 12px;
                background: #0b2d63;
                color: #ffffff;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
            }

            .mobile-brand-title {
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
                font-weight: 700;
            }

            .mobile-brand-title img {
                width: 36px;
                height: 36px;
                object-fit: contain;
                border-radius: 4px;
                background: #ffffff;
            }

            .mobile-brand-title span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .page-sidebar {
                position: fixed !important;
                top: 58px;
                left: 0;
                bottom: 0;
                z-index: 1900;
                width: 260px !important;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
                overflow-y: auto;
                box-shadow: 8px 0 22px rgba(0, 0, 0, 0.25);
            }

            body.mobile-nav-open .page-sidebar {
                transform: translateX(0);
            }

            body.mobile-nav-open::after {
                content: "";
                position: fixed;
                inset: 58px 0 0 0;
                z-index: 1800;
                background: rgba(15, 23, 42, 0.42);
            }

            .page-content {
                margin-left: 0 !important;
                width: 100% !important;
                min-height: calc(100vh - 58px);
            }

            .x-navigation-horizontal {
                display: none !important;
            }

            .page-content-wrap {
                padding: 10px !important;
            }

            .breadcrumb {
                margin: 0 0 10px;
                padding: 8px 10px;
                white-space: nowrap;
                overflow-x: auto;
            }

            .page-title {
                font-size: 22px !important;
                line-height: 1.25;
            }

            .panel {
                margin-bottom: 12px;
                border-radius: 6px;
                overflow: hidden;
            }

            .panel-heading,
            .panel-body {
                padding: 12px !important;
            }

            .panel-body {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .widget {
                margin-bottom: 12px !important;
                min-height: 92px;
            }

            .widget .widget-int {
                font-size: 28px !important;
            }

            .table {
                min-width: 680px;
                font-size: 13px;
            }

            .table th,
            .table td {
                white-space: nowrap;
            }

            .btn {
                min-height: 40px;
                margin-bottom: 6px;
                white-space: normal;
            }

            .form-inline,
            .form-inline .form-control,
            .form-inline .btn,
            .input-group,
            .input-group .form-control,
            .input-group-btn,
            .input-group-btn .btn {
                display: block;
                width: 100%;
            }

            .input-group-btn .btn {
                margin-top: 6px;
            }

            .form-control {
                min-height: 42px;
                font-size: 16px;
            }

            .profile,
            .xn-profile,
            .xn-logo {
                display: none !important;
            }
        }

        @media (max-width: 1100px) {
            .portal-grid.metrics,
            .portal-grid.three {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .portal-grid.two {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .portal-shell {
                padding: 14px;
            }

            .portal-topline {
                align-items: flex-start;
                flex-direction: column;
            }

            .portal-grid.metrics,
            .portal-grid.three,
            .portal-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>
    <div class="mobile-brand-bar">
        <button type="button" class="mobile-menu-button" aria-label="Open navigation" data-mobile-nav-toggle>
            <span class="fa fa-bars"></span>
        </button>
        <div class="mobile-brand-title">
            <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink">
            <span>{{ auth()->user()?->school?->name ?? 'wEkO_Scholink' }}</span>
        </div>
    </div>

    <!-- PAGE CONTAINER -->
    <div class="page-container">

        <!-- SIDEBAR -->
        @if(auth()->user()?->isSuperAdmin())
            @include('partials.super-admin-sidebar')
        @else
            @include('partials.sidebar')
        @endif

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <!-- TOP NAVIGATION -->
            @include('partials.navbar')

            <!-- MAIN CONTENT -->
            @yield('content')

        </div>
        <!-- END PAGE CONTENT -->

    </div>
    <!-- END PAGE CONTAINER -->

    <!-- SCRIPTS -->

    <script src="{{ asset('assets/js/plugins/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('assets/js/plugins/jquery/jquery-ui.min.js') }}"></script>

    <script src="{{ asset('assets/js/plugins/bootstrap/bootstrap.min.js') }}"></script>

    <script src="{{ asset('assets/js/plugins.js') }}"></script>

    <script src="{{ asset('assets/js/actions.js') }}"></script>

    <script>
        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-mobile-nav-toggle]')) {
                document.body.classList.toggle('mobile-nav-open');
                return;
            }

            if (document.body.classList.contains('mobile-nav-open') && !event.target.closest('.page-sidebar')) {
                document.body.classList.remove('mobile-nav-open');
            }
        });
    </script>

</body>

</html>

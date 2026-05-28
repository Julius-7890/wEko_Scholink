@php
    $user = auth()->user();
    $role = $user?->role;
    $portalLabel = match ($role) {
        \App\Models\User::ROLE_TEACHER => 'Teacher Portal',
        \App\Models\User::ROLE_STUDENT => 'Student Portal',
        \App\Models\User::ROLE_PARENT => 'Parents Portal',
        \App\Models\User::ROLE_REGISTRAR => 'Registrar Portal',
        default => $user?->isSchoolAdmin() ? 'Admin Portal' : 'School Portal',
    };

    $dashboardRoute = route($user?->dashboardRoute() ?? 'dashboard');
    $navItems = match ($role) {
        \App\Models\User::ROLE_STUDENT => [
            ['icon' => 'fa fa-dashboard', 'label' => 'Dashboard', 'url' => $dashboardRoute, 'active' => true],
            ['icon' => 'fa fa-user', 'label' => 'My Profile', 'url' => route('profile.edit')],
            ['icon' => 'fa fa-calendar', 'label' => 'My Timetable', 'url' => '#'],
            ['icon' => 'fa fa-check-square-o', 'label' => 'Attendance', 'url' => '#'],
            ['icon' => 'fa fa-book', 'label' => 'Academics', 'url' => '#'],
            ['icon' => 'fa fa-file-text-o', 'label' => 'Assignments', 'url' => '#'],
            ['icon' => 'fa fa-trophy', 'label' => 'Exams & Results', 'url' => '#'],
            ['icon' => 'fa fa-bullhorn', 'label' => 'Announcements', 'url' => '#'],
            ['icon' => 'fa fa-money', 'label' => 'Fees & Payments', 'url' => route('fee-payments.index')],
            ['icon' => 'fa fa-cog', 'label' => 'Settings', 'url' => route('profile.edit')],
        ],
        \App\Models\User::ROLE_PARENT => [
            ['icon' => 'fa fa-dashboard', 'label' => 'Dashboard', 'url' => $dashboardRoute, 'active' => true],
            ['icon' => 'fa fa-users', 'label' => 'My Children', 'url' => '#'],
            ['icon' => 'fa fa-check-square-o', 'label' => 'Attendance', 'url' => '#'],
            ['icon' => 'fa fa-book', 'label' => 'Academics', 'url' => '#'],
            ['icon' => 'fa fa-file-text-o', 'label' => 'Assignments', 'url' => '#'],
            ['icon' => 'fa fa-trophy', 'label' => 'Exams & Grades', 'url' => '#'],
            ['icon' => 'fa fa-money', 'label' => 'Fees & Payments', 'url' => route('fee-payments.index')],
            ['icon' => 'fa fa-comments-o', 'label' => 'Communication', 'url' => '#'],
            ['icon' => 'fa fa-calendar', 'label' => 'Events & Calendar', 'url' => '#'],
            ['icon' => 'fa fa-cog', 'label' => 'Profile Settings', 'url' => route('profile.edit')],
        ],
        \App\Models\User::ROLE_TEACHER => [
            ['icon' => 'fa fa-dashboard', 'label' => 'Dashboard', 'url' => $dashboardRoute, 'active' => true],
            ['icon' => 'fa fa-building', 'label' => 'My Classes', 'url' => route('classes.index')],
            ['icon' => 'fa fa-users', 'label' => 'Students', 'url' => route('students.index')],
            ['icon' => 'fa fa-check-square-o', 'label' => 'Attendance', 'url' => route('attendances.index')],
            ['icon' => 'fa fa-book', 'label' => 'Lesson Plans', 'url' => '#'],
            ['icon' => 'fa fa-file-text-o', 'label' => 'Assignments', 'url' => '#'],
            ['icon' => 'fa fa-pencil', 'label' => 'Exams & Grading', 'url' => route('exams.index')],
            ['icon' => 'fa fa-bar-chart-o', 'label' => 'Results & Reports', 'url' => route('results.index')],
            ['icon' => 'fa fa-comments-o', 'label' => 'Communication', 'url' => '#'],
            ['icon' => 'fa fa-cog', 'label' => 'Settings', 'url' => route('profile.edit')],
        ],
        \App\Models\User::ROLE_REGISTRAR => [
            ['icon' => 'fa fa-dashboard', 'label' => 'Dashboard', 'url' => $dashboardRoute, 'active' => true],
            ['icon' => 'fa fa-users', 'label' => 'Student Management', 'url' => route('students.index')],
            ['icon' => 'fa fa-plus-square-o', 'label' => 'Enrollment & Admissions', 'url' => route('students.create')],
            ['icon' => 'fa fa-folder-open-o', 'label' => 'Academic Records', 'url' => route('results.index')],
            ['icon' => 'fa fa-building', 'label' => 'Courses & Sections', 'url' => route('classes.index')],
            ['icon' => 'fa fa-calendar', 'label' => 'Timetable Management', 'url' => '#'],
            ['icon' => 'fa fa-pencil', 'label' => 'Examinations', 'url' => route('exams.index')],
            ['icon' => 'fa fa-money', 'label' => 'Fees Management', 'url' => route('fee-payments.index')],
            ['icon' => 'fa fa-line-chart', 'label' => 'Reports & Analytics', 'url' => '#'],
            ['icon' => 'fa fa-cog', 'label' => 'Settings', 'url' => route('profile.edit')],
        ],
        default => [
            ['icon' => 'fa fa-dashboard', 'label' => 'Dashboard', 'url' => $dashboardRoute, 'active' => true],
            ['icon' => 'fa fa-id-badge', 'label' => 'Staff & Roles', 'url' => $user?->isSchoolAdmin() ? route('school-admin.staff.index') : '#'],
            ['icon' => 'fa fa-users', 'label' => 'Students', 'url' => route('students.index')],
            ['icon' => 'fa fa-user', 'label' => 'Teachers', 'url' => route('teachers.index')],
            ['icon' => 'fa fa-building', 'label' => 'Classes', 'url' => route('classes.index')],
            ['icon' => 'fa fa-book', 'label' => 'Subjects', 'url' => route('subjects.index')],
            ['icon' => 'fa fa-calendar', 'label' => 'Attendance', 'url' => route('attendances.index')],
            ['icon' => 'fa fa-pencil', 'label' => 'Exams', 'url' => route('exams.index')],
            ['icon' => 'fa fa-bar-chart-o', 'label' => 'Results', 'url' => route('results.index')],
            ['icon' => 'fa fa-money', 'label' => 'Finance', 'url' => route('fee-payments.index')],
        ],
    };
@endphp

<div class="page-sidebar">
    <ul class="x-navigation">
        <li class="xn-logo">
            <a href="{{ $dashboardRoute }}">
                <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink" class="brand-logo-mark">
                <span class="brand-logo-text">wEkO_<span style="color:#facc15;">Scholink</span></span>
            </a>
            <a href="#" class="x-navigation-control"></a>
        </li>

        <li class="xn-profile">
            <div class="profile">
                <div class="profile-image">
                    <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="wEkO_Scholink">
                </div>
                <div class="profile-data">
                    <div class="profile-data-name">{{ $portalLabel }}</div>
                    <div class="profile-data-title">{{ $user?->school?->name ?? 'From Traditional to Digital' }}</div>
                </div>
            </div>
        </li>

        @foreach($navItems as $item)
            <li class="{{ !empty($item['active']) ? 'active' : '' }}">
                <a href="{{ $item['url'] }}">
                    <span class="{{ $item['icon'] }}"></span>
                    <span class="xn-text">{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach

        <li style="margin-top:18px;border-top:1px solid rgba(255,255,255,0.16);padding-top:12px;">
            <a href="#">
                <span class="fa fa-question-circle"></span>
                <span class="xn-text">Help & Support</span>
            </a>
        </li>

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;background:none;border:none;text-align:left;padding:12px 15px;border-radius:7px;">
                    <span class="fa fa-sign-out"></span>
                    <span class="xn-text">Logout</span>
                </button>
            </form>
        </li>
    </ul>
</div>

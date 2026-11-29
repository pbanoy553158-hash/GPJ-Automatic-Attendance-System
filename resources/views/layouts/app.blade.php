
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Attendance System</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        /* SIDEBAR SECTION HEADINGS */
        .sidebar-section-label {
            display: block;
            padding: 0 18px;
            margin: 22px 0 10px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
            line-height: 1.5;
        }

        .sidebar-nav > .sidebar-section-label:first-child {
            margin-top: 12px;
        }

        /* SIDEBAR NAVIGATION */
        .sidebar-link {
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-title {
            display: block;
            min-width: 0;
        }

        .topbar-title h6 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: var(--text-primary, #1e293b);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        /* DATE DESIGN */
        .topbar-date {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 11px;
            border: 1px solid var(--border-color, #e5e7eb);
            border-radius: 9px;
            background: var(--card-bg, #ffffff);
        }

        .topbar-date i {
            color: #d97706;
            font-size: 17px;
        }

        .topbar-date-info {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .topbar-date-day {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 600;
        }

        .topbar-date-value {
            color: var(--text-primary, #334155);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* PAGE CONTENT */
        .page-content {
            padding-top: 25px;
        }

        .app-footer {
            font-size: 12px;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .sidebar-section-label {
                font-size: 10px;
                padding-left: 16px;
            }

            .topbar-title h6 {
                font-size: 13px;
            }

            .topbar {
                gap: 9px;
            }

            .topbar-date {
                padding: 6px 8px;
                gap: 6px;
            }

            .topbar-date i {
                font-size: 15px;
            }

            .topbar-date-value {
                font-size: 11px;
            }

            .page-content {
                padding-top: 18px;
            }
        }

        @media (max-width: 380px) {
            .topbar-title h6 {
                font-size: 11px;
            }

            .topbar {
                gap: 6px;
            }
        }
    </style>
</head>

<body class="app-body">

    <div class="app-shell">

        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">

            <!-- SIDEBAR BRAND -->
            <!-- KEEP FINGERPRINT SCAN ICON -->
            <div class="sidebar-brand">

                <div class="sidebar-brand-icon">
                    <i class="bi bi-fingerprint"></i>
                </div>

                <div>
                    <h5>Attendance</h5>
                    <span>Monitoring System</span>
                </div>

            </div>

            <div class="sidebar-divider"></div>

            <!-- NAVIGATION -->
            <nav class="sidebar-nav">

                <!-- MAIN MENU -->
                <div class="sidebar-section-label">
                    MAIN MENU
                </div>

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('students.index') }}"
                   class="sidebar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Student Management</span>
                </a>

                <a href="{{ route('guardians.index') }}"
                   class="sidebar-link {{ request()->routeIs('guardians.*') ? 'active' : '' }}">
                    <i class="bi bi-person-hearts"></i>
                    <span>Guardian Management</span>
                </a>

                <a href="{{ route('rfid.index') }}"
                   class="sidebar-link {{ request()->routeIs('rfid.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>RFID Management</span>
                </a>

                <a href="{{ route('fingerprints.index') }}"
                   class="sidebar-link {{ request()->routeIs('fingerprints.*') ? 'active' : '' }}">
                    <i class="bi bi-fingerprint"></i>
                    <span>Fingerprint Registration</span>
                </a>

                <!-- ATTENDANCE -->
                <div class="sidebar-section-label">
                    ATTENDANCE
                </div>

                <a href="{{ route('modules.placeholder', ['module' => 'monitoring']) }}"
                   class="sidebar-link {{ request()->is('modules/monitoring') ? 'active' : '' }}">
                    <i class="bi bi-display"></i>
                    <span>Attendance Monitoring</span>
                </a>

                <a href="{{ route('modules.placeholder', ['module' => 'records']) }}"
                   class="sidebar-link {{ request()->is('modules/records') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Attendance Records</span>
                </a>

                <a href="{{ route('modules.placeholder', ['module' => 'schedules']) }}"
                   class="sidebar-link {{ request()->is('modules/schedules') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>Schedule Management</span>
                </a>

                <!-- CLASSROOM AUTOMATION -->
                <a href="{{ route('classroom-automation.index') }}"
                   class="sidebar-link {{ request()->routeIs('classroom-automation.*') ? 'active' : '' }}">
                    <i class="bi bi-lightning-charge"></i>
                    <span>Classroom Automation</span>
                </a>

                <!-- SYSTEM -->
                <div class="sidebar-section-label">
                    SYSTEM
                </div>

                <a href="{{ route('modules.placeholder', ['module' => 'reports']) }}"
                   class="sidebar-link {{ request()->is('modules/reports') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports and Analytics</span>
                </a>

                <a href="{{ route('modules.placeholder', ['module' => 'sms']) }}"
                   class="sidebar-link {{ request()->is('modules/sms') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span>SMS Notifications</span>
                </a>

                <a href="{{ route('modules.placeholder', ['module' => 'devices']) }}"
                   class="sidebar-link {{ request()->is('modules/devices') ? 'active' : '' }}">
                    <i class="bi bi-cpu"></i>
                    <span>Device Management</span>
                </a>

                <!-- ADMINISTRATION -->
                @if(auth()->user()->isAdmin())

                    <div class="sidebar-section-label">
                        ADMINISTRATION
                    </div>

                    <a href="{{ route('modules.placeholder', ['module' => 'users']) }}"
                       class="sidebar-link {{ request()->is('modules/users') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>User Management</span>
                    </a>

                    <a href="{{ route('modules.placeholder', ['module' => 'settings']) }}"
                       class="sidebar-link {{ request()->is('modules/settings') ? 'active' : '' }}">
                        <i class="bi bi-gear"></i>
                        <span>System Settings</span>
                    </a>

                    <a href="{{ route('modules.placeholder', ['module' => 'audit-logs']) }}"
                       class="sidebar-link {{ request()->is('modules/audit-logs') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Audit Logs</span>
                    </a>

                @endif

            </nav>

            <!-- SIDEBAR BOTTOM -->
            <div class="sidebar-bottom">

                <div class="sidebar-user">

                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="sidebar-user-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ ucfirst(auth()->user()->role) }}</span>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="sidebar-logout">
                        <i class="bi bi-box-arrow-left"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <!-- SIDEBAR BACKDROP -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOPBAR -->
            <header class="topbar">

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>

                <!-- PERMANENT HEADER -->
                <div class="topbar-title">
                    <h6>Automatic Student Attendance System</h6>
                </div>

                <!-- DATE ONLY: NO USER INITIAL BESIDE IT -->
                <div class="topbar-right">

                    <div class="topbar-date">

                        <i class="bi bi-calendar3"></i>

                        <div class="topbar-date-info">

                            <span class="topbar-date-day">
                                {{ now()->format('l') }}
                            </span>

                            <span class="topbar-date-value">
                                {{ now()->format('F d, Y') }}
                            </span>

                        </div>

                    </div>

                </div>

            </header>

            <!-- PAGE CONTENT -->
            <div class="page-content">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">

                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"></button>

                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">

                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"></button>

                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">

                        <strong>Please correct the following errors:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"></button>

                    </div>
                @endif

                @yield('content')

            </div>

            <!-- FOOTER -->
            <footer class="app-footer">
                <span>Automatic Student Attendance Monitoring System</span>
                <span>© {{ date('Y') }}</span>
            </footer>

        </main>

    </div>

    @stack('scripts')

</body>
</html>

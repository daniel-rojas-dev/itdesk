<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — IT Desk Manager</title>

    {{-- Google Font: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --itd-graphite: #09090b;
            --itd-graphite-soft: #141417;
            --itd-graphite-hover: #1f1f24;
            --itd-border: #27272a;
            --itd-red: #FF2D20;
            --itd-red-hover: #e02418;
            --itd-sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f4f4f5;
            color: #18181b;
            min-height: 100vh;
        }

        /* Sidebar */
        .itd-sidebar {
            width: var(--itd-sidebar-width);
            background-color: var(--itd-graphite);
            border-right: 1px solid var(--itd-border);
            color: #e4e4e7;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
        }

        .itd-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid var(--itd-border);
            text-decoration: none;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .itd-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: var(--itd-red);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .itd-nav-section {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #71717a;
            padding: 1rem 1.25rem 0.4rem;
        }

        .itd-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            color: #a1a1aa;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }

        .itd-nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .itd-nav-link:hover {
            color: #fff;
            background-color: var(--itd-graphite-hover);
        }

        .itd-nav-link.active {
            color: #fff;
            background-color: rgba(255, 45, 32, 0.12);
            border-left-color: var(--itd-red);
        }

        .itd-nav-link.active i {
            color: var(--itd-red);
        }

        .itd-sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--itd-border);
            background-color: var(--itd-graphite-soft);
        }

        .itd-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--itd-graphite-hover);
            border: 1px solid var(--itd-border);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        /* Main Area */
        .itd-main {
            margin-left: var(--itd-sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .itd-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e4e4e7;
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .itd-search-input {
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            font-size: 0.875rem;
        }

        .itd-search-input:focus {
            background-color: #fff;
            border-color: var(--itd-red);
            box-shadow: 0 0 0 0.2rem rgba(255, 45, 32, 0.15);
        }

        .btn-itd-primary {
            background-color: var(--itd-red);
            border-color: var(--itd-red);
            color: #fff;
            font-weight: 500;
        }

        .btn-itd-primary:hover,
        .btn-itd-primary:focus {
            background-color: var(--itd-red-hover);
            border-color: var(--itd-red-hover);
            color: #fff;
        }

        .itd-card {
            background-color: #fff;
            border: 1px solid #e4e4e7;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(9, 9, 11, 0.04);
        }

        @media (max-width: 991.98px) {
            .itd-sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }
            .itd-main {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $initials = collect(explode(' ', $authUser->name))
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    {{-- Desktop Sidebar --}}
    <aside class="itd-sidebar d-none d-lg-flex">
        <a href="{{ route('dashboard') }}" class="itd-brand">
            <span class="itd-brand-icon">
                <i class="bi bi-pc-display-horizontal"></i>
            </span>
            <div class="lh-sm">
                <div class="fw-bold fs-6">IT Desk Manager</div>
                <small class="text-secondary" style="font-size: 0.72rem;">Help Desk &amp; Assets</small>
            </div>
        </a>

        <nav class="py-2 flex-grow-1 overflow-auto">
            <div class="itd-nav-section">General</div>
            <a href="{{ route('dashboard') }}" class="itd-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            @if($authUser->isEmployee())
                <div class="itd-nav-section">My Workspace</div>
                <a href="{{ route('employee.assets.index') }}" class="itd-nav-link {{ request()->routeIs('employee.assets.*') ? 'active' : '' }}">
                    <i class="bi bi-laptop"></i>
                    <span>My Assets</span>
                </a>
                <a href="{{ route('employee.tickets.index') }}" class="itd-nav-link {{ request()->routeIs('employee.tickets.index', 'employee.tickets.show') ? 'active' : '' }}">
                    <i class="bi bi-ticket-detailed"></i>
                    <span>My Tickets</span>
                </a>
                <a href="{{ route('employee.tickets.create') }}" class="itd-nav-link {{ request()->routeIs('employee.tickets.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    <span>Report Issue</span>
                </a>
            @endif

            @if($authUser->hasRole('technician', 'admin'))
                <div class="itd-nav-section">Operations</div>
                <a href="{{ route('tech.serial-lookup') }}" class="itd-nav-link {{ request()->routeIs('tech.serial-lookup') ? 'active' : '' }}">
                    <i class="bi bi-upc-scan"></i>
                    <span>Serial Lookup</span>
                </a>
                <a href="{{ route('tech.tickets.index') }}" class="itd-nav-link {{ request()->routeIs('tech.tickets.*') ? 'active' : '' }}">
                    <i class="bi bi-inboxes"></i>
                    <span>Ticket Queue</span>
                </a>
                <a href="{{ route('tech.assets.index') }}" class="itd-nav-link {{ request()->routeIs('tech.assets.*') ? 'active' : '' }}">
                    <i class="bi bi-hdd-stack"></i>
                    <span>Hardware Assets</span>
                </a>
            @endif

            @if($authUser->isAdmin())
                <div class="itd-nav-section">Administration</div>
                <a href="{{ route('admin.users.index') }}" class="itd-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Users &amp; Roles</span>
                </a>
                <a href="{{ route('admin.departments.index') }}" class="itd-nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    <span>Departments</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="itd-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <span>Reports</span>
                </a>
            @endif
        </nav>

        <div class="itd-sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="itd-avatar">{{ $initials }}</div>
                <div class="overflow-hidden">
                    <div class="text-white fw-semibold small text-truncate">{{ $authUser->name }}</div>
                    <span class="badge {{ $authUser->role->badgeClass() }}" style="font-size: 0.65rem;">
                        {{ $authUser->role->label() }}
                    </span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100 text-light border-secondary">
                    <i class="bi bi-box-arrow-left me-1"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" style="background-color: var(--itd-graphite); color: #e4e4e7; width: 270px;">
        <div class="offcanvas-header border-bottom" style="border-color: var(--itd-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="itd-brand-icon" style="width: 30px; height: 30px; font-size: 0.95rem;">
                    <i class="bi bi-pc-display-horizontal"></i>
                </span>
                <span class="fw-bold text-white">IT Desk Manager</span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            <nav class="py-2 flex-grow-1">
                <div class="itd-nav-section">General</div>
                <a href="{{ route('dashboard') }}" class="itd-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>

                @if($authUser->isEmployee())
                    <div class="itd-nav-section">My Workspace</div>
                    <a href="{{ route('employee.assets.index') }}" class="itd-nav-link {{ request()->routeIs('employee.assets.*') ? 'active' : '' }}">
                        <i class="bi bi-laptop"></i><span>My Assets</span>
                    </a>
                    <a href="{{ route('employee.tickets.index') }}" class="itd-nav-link {{ request()->routeIs('employee.tickets.index', 'employee.tickets.show') ? 'active' : '' }}">
                        <i class="bi bi-ticket-detailed"></i><span>My Tickets</span>
                    </a>
                    <a href="{{ route('employee.tickets.create') }}" class="itd-nav-link {{ request()->routeIs('employee.tickets.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i><span>Report Issue</span>
                    </a>
                @endif

                @if($authUser->hasRole('technician', 'admin'))
                    <div class="itd-nav-section">Operations</div>
                    <a href="{{ route('tech.serial-lookup') }}" class="itd-nav-link {{ request()->routeIs('tech.serial-lookup') ? 'active' : '' }}">
                        <i class="bi bi-upc-scan"></i><span>Serial Lookup</span>
                    </a>
                    <a href="{{ route('tech.tickets.index') }}" class="itd-nav-link {{ request()->routeIs('tech.tickets.*') ? 'active' : '' }}">
                        <i class="bi bi-inboxes"></i><span>Ticket Queue</span>
                    </a>
                    <a href="{{ route('tech.assets.index') }}" class="itd-nav-link {{ request()->routeIs('tech.assets.*') ? 'active' : '' }}">
                        <i class="bi bi-hdd-stack"></i><span>Hardware Assets</span>
                    </a>
                @endif

                @if($authUser->isAdmin())
                    <div class="itd-nav-section">Administration</div>
                    <a href="{{ route('admin.users.index') }}" class="itd-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i><span>Users &amp; Roles</span>
                    </a>
                    <a href="{{ route('admin.departments.index') }}" class="itd-nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i><span>Departments</span>
                    </a>
                @endif
            </nav>

            <div class="itd-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100 text-light border-secondary">
                        <i class="bi bi-box-arrow-left me-1"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Main Content Wrapper --}}
    <div class="itd-main">
        <header class="itd-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark">IT Desk Manager</span>
                    <span class="rounded-circle d-inline-block" style="width: 7px; height: 7px; background-color: var(--itd-red);"></span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                {{-- Quick Serial Lookup Bar (Technician & Admin only) --}}
                @if($authUser->hasRole('technician', 'admin'))
                    <form action="{{ route('tech.serial-lookup') }}" method="GET" class="d-none d-md-flex" style="width: 280px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text itd-search-input border-end-0 text-secondary">
                                <i class="bi bi-upc-scan"></i>
                            </span>
                            <input
                                type="text"
                                name="serial"
                                value="{{ request('serial') }}"
                                class="form-control itd-search-input border-start-0"
                                placeholder="Lookup serial (e.g. PC-DELL-001)"
                                autocomplete="off"
                            >
                        </div>
                    </form>
                @endif

                <div class="d-none d-sm-flex align-items-center gap-2 text-end">
                    <div class="lh-sm">
                        <div class="small fw-semibold text-dark">{{ $authUser->name }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ $authUser->role->label() }}</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Please check the following errors:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 py-3 border-top bg-white text-muted small d-flex justify-content-between align-items-center">
            <span>IT Desk Manager</span>
            <span>Laravel 13 &bull; Help Desk &amp; Asset Tracking</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
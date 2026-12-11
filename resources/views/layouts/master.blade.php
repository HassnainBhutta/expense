<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Expense Tracker')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Dashboard styles -->
    <link href="{{ asset('css/dashboard-styles.css') }}" rel="stylesheet">
</head>

<body>
    @php
        $currentUser = Auth::user();
        $userName = $currentUser?->name ?? 'User';
        $userEmail = $currentUser?->email ?? '';
        $userInitial = strtoupper(mb_substr($userName, 0, 1));
    @endphp

    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <div class="brand">
            <i class="bi bi-wallet2 me-2"></i> ExpenseFlow
        </div>

        <div class="nav-label">Main Menu</div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard.index') }}"
                class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Categories
            </a>

            <span class="nav-link disabled opacity-50" aria-disabled="true">
                <i class="bi bi-arrow-left-right"></i> Transactions
                <span class="ms-auto badge bg-light text-muted">Soon</span>
            </span>

            <span class="nav-link disabled opacity-50" aria-disabled="true">
                <i class="bi bi-wallet"></i> Budgets
                <span class="ms-auto badge bg-light text-muted">Soon</span>
            </span>

            <span class="nav-link disabled opacity-50" aria-disabled="true">
                <i class="bi bi-bar-chart"></i> Reports
                <span class="ms-auto badge bg-light text-muted">Soon</span>
            </span>
        </nav>

        <div class="nav-label">Preferences</div>

        <nav class="nav flex-column">
            <span class="nav-link disabled opacity-50" aria-disabled="true">
                <i class="bi bi-gear"></i> Settings
                <span class="ms-auto badge bg-light text-muted">Soon</span>
            </span>

            <span class="nav-link disabled opacity-50" aria-disabled="true">
                <i class="bi bi-question-circle"></i> Help & Support
                <span class="ms-auto badge bg-light text-muted">Soon</span>
            </span>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-light d-lg-none" id="sidebarToggle" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <h5>@yield('page-title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button type="button" class="profile-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="avatar">{{ $userInitial }}</div>

                        <div class="text-start d-none d-sm-block">
                            <div class="fw-semibold">{{ $userName }}</div>
                            <small class="text-muted">{{ $userEmail }}</small>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                            <span class="dropdown-item-text small text-muted">
                                Signed in as <strong>{{ $userName }}</strong>
                            </span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('auth.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('appSidebar')?.classList.toggle('show');
        });
    </script>

    @stack('scripts')
</body>

</html>

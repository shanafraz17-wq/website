<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'சிகரம் News CMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="bi bi-newspaper me-2"></i>சிகரம் News
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a href="{{ route('admin.articles.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-pencil-square me-2"></i>Articles</a>
                <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-tags me-2"></i>Categories</a>
                <a href="{{ route('admin.tags.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-tag me-2"></i>Tags</a>
                <a href="{{ route('admin.breaking-news.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Breaking News</a>
                <a href="{{ route('admin.media-library.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-images me-2"></i>Media Library</a>
                <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-people me-2"></i>Users & Roles</a>
                <a href="{{ route('admin.activity-logs.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-journal-text me-2"></i>Activity Logs</a>
                <a href="{{ route('admin.settings.index') }}" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="bi bi-gear me-2"></i>Settings</a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-list fs-4 me-3" id="menu-toggle"></i>
                    <h2 class="fs-2 m-0">@yield('title', 'Dashboard')</h2>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle second-text fw-bold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-2"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="container-fluid px-4">
                @yield('content')
            </main>

            <footer class="footer mt-auto py-3 bg-light">
                <div class="container-fluid text-center">
                    <span class="text-muted">சிகரம் News CMS | System Status: <span class="text-success">Online</span></span>
                </div>
            </footer>
        </div>
    </div>
    <!-- /#page-content-wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");

        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    </script>
    @stack('scripts')
</body>
</html>
<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="supported-color-schemes" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

    <!--Title, Meta Title dan Meta Desc-->
    <title>C task | @yield('title')</title>
    <meta name="title" content="C task - Kelola Tugas dan Catatanmu" />
    <meta name="description" content="Yuk kelola tugas dan catatanmu dengan lebih terorganisir dengan aplikasi C-Task ini. Dengan aplikasi C-Task, Anda dapat mengubah cara Anda mendekati produktivitas dan manajemen waktu, memastikan tidak ada lagi tugas yang terlewat dan catatan penting yang terlewat" />

    <!--Style-->
    <link rel="preload" href="{{ asset('dist/css/adminlte.css') }}" as="style" />
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}" />
    <!--Datetime Picker-->
    <link href="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.css" rel="stylesheet"/>
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <!--Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print" onload="this.media='all'" />
    <!--OverlayScrollbars-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <!-- apexcharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
        <!--Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <!-- burger button (penting) -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <!-- samping kanan burger button -->
                <ul class="navbar-nav ms-auto">
                    <!--Dropdown Menu-->
                    <div class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#">
                            <i class="bi bi-bell-fill"></i>
                            <span class="navbar-badge badge text-bg-warning">15</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <span class="dropdown-item dropdown-header">15 Notifications</span>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-envelope me-2"></i> 4 new messages
                                <span class="float-end text-secondary fs-7">3 mins</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-people-fill me-2"></i> 8 friend requests
                                <span class="float-end text-secondary fs-7">12 hours</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-file-earmark-fill me-2"></i> 3 new reports
                                <span class="float-end text-secondary fs-7">2 days</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer"> See All Notifications </a>
                        </div>
                    </div>
                    <!--User Menu Dropdown-->
                </ul>
            </div>
        </nav>

        <!--Sidebar-->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!--Sidebar Brand-->
            <div class="sidebar-brand">
                <a href="./index.html" class="brand-link">
                    <img src="{{asset('Logo.png')}}" alt="AdminLTE Logo" class="brand-image-xl rounded bg-white" />
                    <span class="brand-text fw-light">Ctask</span>
                </a>
            </div>
            <!--Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <!--begin::Sidebar Menu-->
                    @if(auth()->user()->is_admin === 'tidak')   
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
                        <li class="nav-item">
                            <a href="{{route("home")}}" class="nav-link {{ Route::is('home') ? 'active' : '' }}">
                                <i class="bi bi-house"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route("tugas.home")}}" class="nav-link {{ Route::is('tugas.*') ? 'active' : '' }}">
                                <i class="bi bi-card-checklist"></i>
                                <p>Tugas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route("catatan")}}" class="nav-link {{ Route::is('catatan') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark"></i>
                                <p>Catatan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route("profil")}}" class="nav-link {{ Route::is('profil') ? 'active' : '' }}">
                                <i class="bi bi-person-fill"></i>
                                <p>Profil</p>
                            </a>
                        </li>
                        <li class="nav-item bg-danger rounded">
                            <a href="{{route('logout')}}" class="nav-link">
                                <i class="bi bi-box-arrow-right"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                    @else
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
                        <li class="nav-item">
                            <a href="{{route("homeAdmin")}}" class="nav-link {{ Route::is('homeAdmin') ? 'active' : '' }}">
                                <i class="bi bi-columns-gap"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route("statistikAdmin")}}" class="nav-link {{ Route::is('statistikAdmin') ? 'active' : '' }}">
                                <i class="bi bi-graph-up"></i>
                                <p>Statistik Sistem</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route("kelolaUserAdmin")}}" class="nav-link {{ Route::is('kelolaUserAdmin') ? 'active' : '' }}">
                                <i class="bi bi-person-up"></i>
                                <p>kelola Pengguna</p>
                            </a>
                        </li>
                        <li class="nav-item bg-danger rounded">
                            <a href="{{route('logout')}}" class="nav-link">
                                <i class="bi bi-box-arrow-right"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                    @endif
                </nav>
            </div>
        </aside>

        <!--App Main-->
        <main class="app-main">
            @yield('content')
        </main>
        <footer class="app-footer text-black">
            <p>Copyright &copy; 2026&nbsp;<a href="https://fattanportofolio.framer.website/" class="text-decoration-none text-black">FH</a></p>
        </footer>

        <!--OverlayScrollbars-->
        <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"crossorigin="anonymous"></script>
        <!--popperjs for Bootstrap 5-->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
        <!--Bootstrap 5-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
        <!--AdminLTE-->
        <script src="{{ asset('dist/js/adminlte.js') }}"></script>
        <!--OverlayScrollbars-->
        <script>
            const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
            const Default = {
                scrollbarTheme: 'os-theme-light',
                scrollbarAutoHide: 'leave',
                scrollbarClickScroll: true,
            };
            document.addEventListener('DOMContentLoaded', function () {
                const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
                if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
                    OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                        scrollbars: {
                          theme: Default.scrollbarTheme,
                          autoHide: Default.scrollbarAutoHide,
                          clickScroll: Default.scrollbarClickScroll,
                        },
                    });
                }
            });
        </script>
        <!--apexcharts-->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
        
    </div>
</body>
</html>

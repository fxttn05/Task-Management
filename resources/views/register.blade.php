<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="supported-color-schemes" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--Title, Meta Title dan Meta Desc-->
    <title>C task | Register</title>
    <meta name="title" content="C task - Kelola Tugas dan Catatanmu" />
    <meta name="description" content="Yuk kelola tugas dan catatanmu dengan lebih terorganisir dengan aplikasi C-Task ini. Dengan aplikasi C-Task, Anda dapat mengubah cara Anda mendekati produktivitas dan manajemen waktu, memastikan tidak ada lagi tugas yang terlewat dan catatan penting yang terlewat" />
    <!--Style-->
    <link rel="preload" href="{{ asset('dist/css/adminlte.css') }}" as="style" />
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}" />
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <!--Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print" onload="this.media='all'" />
    <!--OverlayScrollbars-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
</head>
<!--end::Head-->
<!--begin::Body-->

<body>
    <div class="d-sm-block d-md-flex d-flex bg-body-secondary border h-full">
        <div class="bg-white w-50 ps-5 d-flex align-items-center">
            <div class="w-100 ms-5">
                <img src="{{asset('Logo_big.png')}}" alt="AdminLTE Logo" class="rounded bg-white" style="width: 20vw; height 20vh;" />
            </div>
        </div>
        <div class="bg-body-secondary w-50 ms-5 me-5 d-flex align-items-center">
            <div class="w-100">
                <div>
                    <h1 class="mb-5 text-white font-bold font-baloo" style="font-size:6rem;">Hello Friend!</h1>
                </div>
                <div>
                    <p class="login-box-msg text-white">Register untuk membuat akun</p>
                    <form action="/registeruser" method="post">
                        @csrf
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="loginName" type="text" class="form-control" name="name" placeholder="Masukkan Nama"/>
                                <label for="loginEmail">Nama</label>
                            </div>
                            <div class="input-group-text"><span class="bi bi-person-fill"></span></div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="loginEmail" type="email" class="form-control" name="email" placeholder="Masukkan Email"/>
                                <label for="loginEmail">Email</label>
                            </div>
                            <div class="input-group-text"><span class="bi bi-envelope-fill"></span></div>
                        </div>
                        <div class="input-group mb-1">
                            <div class="form-floating">
                                <input id="loginPassword" type="password" class="form-control" name="password" placeholder="Masukkan password"/>
                                <label for="loginPassword">Password</label>
                            </div>
                            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Register</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <p class="mb-0 mt-2"><a href="{{route('login')}}" class="text-center text-white"> Login Untuk menuju ke Dashboard </a></p></div>
                </div>
            </div>
        </div>
    </div>

    <!--OverlayScrollbars-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <!--popperjs for Bootstrap 5-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <!--Bootstrap 5-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous">
    </script>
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
            if (sidebarWrapper && OverlayScrollbarsGlobal ? .OverlayScrollbars !== undefined) {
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
</body>
<!--end::Body-->

</html>

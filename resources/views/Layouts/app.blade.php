<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

    <style>
        .content-wrapper {
            background: #f4f6f9;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- ================= NAVBAR ================= -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <!-- LEFT -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <!-- RIGHT -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link">
                    👤 {{ auth()->user()->name ?? 'User' }}
                </span>
            </li>

            <li class="nav-item">
                <a href="/logout" class="nav-link text-danger">
                    Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- ================= SIDEBAR ================= -->
    @include('components.sidebar')

    <!-- ================= CONTENT ================= -->
    <div class="content-wrapper">

        <!-- HEADER -->
        <section class="content-header">
            <div class="container-fluid">
                <h4 class="mb-0">@yield('title', 'Dashboard')</h4>
            </div>
        </section>

        <!-- MAIN CONTENT -->
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>

    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="main-footer text-center">
        <strong>© {{ date('Y') }} Peminjaman Alat</strong>
    </footer>

</div>

<!-- ================= JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
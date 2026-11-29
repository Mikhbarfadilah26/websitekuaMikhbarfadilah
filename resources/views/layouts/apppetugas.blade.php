
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard Petugas - KUA Karang Baru')
    </title>

    {{-- FAVICON --}}
    <link rel="icon" type="image/png" href="{{ asset('7.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('7.png') }}?v=2">

    {{-- ADMINLTE CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">

    {{-- BOOTSTRAP ICONS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- GOOGLE FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- PETUGAS NAVY BLUE THEME --}}
    <style>
        :root {
            --petugas-navy-dark: #243447;
            --petugas-navy: #344b63;
            --petugas-blue: #52718e;
            --petugas-blue-light: #dce8f2;
            --petugas-blue-soft: #edf3f8;
            --petugas-bg: #f3f6f9;
            --petugas-border: #dce5ed;
            --petugas-text: #344454;
            --petugas-muted: #8291a0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            color: var(--petugas-text);
            background: var(--petugas-bg);
        }

        .app-wrapper {
            background: var(--petugas-bg);
        }

        /* SIDEBAR */
        .kua-sidebar {
            background: var(--petugas-navy-dark) !important;
            border-right: 1px solid rgba(255,255,255,.06);
            box-shadow: 3px 0 15px rgba(31,48,68,.08) !important;
        }

        .kua-sidebar .sidebar-brand {
            background: var(--petugas-navy-dark);
            border-bottom: 1px solid rgba(255,255,255,.10);
            min-height: 65px;
        }

        .kua-sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff !important;
            text-decoration: none;
            padding: 0 16px;
        }

        .kua-sidebar .brand-image {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .kua-sidebar .brand-text {
            color: #fff;
            font-size: 15px;
            letter-spacing: .5px;
        }

        .kua-sidebar .sidebar-menu {
            padding: 0 10px;
        }

        .kua-sidebar .nav-header {
            color: #aebfd0 !important;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 18px 12px 6px;
        }

        .kua-sidebar .nav-item {
            width: 100%;
        }

        .kua-sidebar .nav-link {
            display: flex;
            align-items: center;
            width: 100%;
            margin: 3px 0;
            padding: 10px 12px;
            border-radius: 9px;
            color: #dce5ee !important;
            transition: all .25s ease;
        }

        .kua-sidebar .nav-link .nav-icon {
            color: #a9bfd3;
            font-size: 16px;
            width: 24px;
            text-align: center;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .kua-sidebar .nav-link p {
            margin: 0 !important;
            font-size: 12.5px;
            font-weight: 400;
            line-height: 1.2;
            flex-grow: 1;
        }

        .kua-sidebar .nav-link:hover {
            background: rgba(125,166,205,.18) !important;
            color: #fff !important;
        }

        .kua-sidebar .nav-link:hover .nav-icon {
            color: #fff;
        }

        .kua-sidebar .nav-link.active {
            background: #dce8f2 !important;
            color: var(--petugas-navy-dark) !important;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(0,0,0,.08);
        }

        .kua-sidebar .nav-link.active .nav-icon {
            color: var(--petugas-navy-dark) !important;
        }

        .kua-sidebar .nav-link.active p {
            font-weight: 600;
        }

        /* NAVBAR */
        .app-header {
            background: #fff !important;
            border-bottom: 1px solid var(--petugas-border);
            box-shadow: 0 2px 10px rgba(36,52,71,.04);
        }

        .app-header .nav-link {
            color: var(--petugas-navy) !important;
        }

        /* CONTENT */
        .app-main {
            background: var(--petugas-bg) !important;
            min-height: 100vh;
        }

        .app-content-header {
            padding-top: 22px;
            padding-bottom: 10px;
        }

        .app-content-header h3 {
            color: var(--petugas-navy-dark);
            font-size: 20px;
            font-weight: 600;
        }

        .breadcrumb {
            font-size: 12px;
        }

        .breadcrumb a {
            color: var(--petugas-blue);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--petugas-muted);
        }

        /* CARD */
        .card {
            background: #fff;
            border: 1px solid #e5ebf1;
            border-radius: 13px;
            box-shadow: 0 3px 14px rgba(36,52,71,.045);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--petugas-border);
            padding: 15px 18px;
        }

        .card-header h3,
        .card-header h4,
        .card-header h5 {
            color: var(--petugas-navy-dark);
            font-weight: 600;
        }

        .card-body {
            padding: 18px;
        }

        /* BUTTON */
        .btn {
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 500;
            padding: 8px 14px;
            transition: all .2s ease;
        }

        .btn-primary {
            background: var(--petugas-navy);
            border-color: var(--petugas-navy);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--petugas-navy-dark);
            border-color: var(--petugas-navy-dark);
        }

        /* TABLE */
        .table {
            vertical-align: middle;
            color: var(--petugas-text);
            margin-bottom: 0;
        }

        .table thead th {
            background: #edf3f8;
            color: var(--petugas-navy-dark);
            font-size: 12px;
            font-weight: 600;
            border-bottom: 1px solid var(--petugas-border);
            padding: 13px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px;
            border-color: #edf1f5;
            font-size: 12.5px;
        }

        /* FORM */
        .form-label {
            color: var(--petugas-navy-dark);
            font-size: 12.5px;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce5ed;
            border-radius: 8px;
            font-size: 12.5px;
            padding: 9px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--petugas-blue);
            box-shadow: 0 0 0 .2rem rgba(82,113,142,.12);
        }

        /* BADGE */
        .badge {
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 500;
            padding: 6px 9px;
        }

        a {
            text-decoration: none;
        }

        /* ALERT */
        .alert {
            border-radius: 10px;
            font-size: 12.5px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .app-content-header h3 {
                font-size: 17px;
            }

            .app-content-header {
                padding-top: 16px;
            }

            .card-body {
                padding: 14px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        {{-- NAVBAR --}}
        @include('layouts.petugas.navbar')

        {{-- SIDEBAR --}}
        @include('layouts.petugas.sidebar')

        {{-- MAIN CONTENT --}}
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">

                        <div class="col-sm-6">
                            <h3 class="mb-0">
                                @yield('page-title', 'Dashboard Petugas')
                            </h3>
                        </div>

                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item">
                                    Petugas
                                </li>
                                <li class="breadcrumb-item active">
                                    @yield('breadcrumb', 'Dashboard')
                                </li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')

                </div>
            </div>

        </main>

        {{-- FOOTER --}}
        @include('layouts.petugas.footer')

    </div>

    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

    @stack('scripts')

</body>
</html>


<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>@yield('title', 'Sistem Informasi Jurusan TI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        :root {
            --app-bg: #f6f7fb;
            --app-text: #202938;
            --app-muted: #6b7280;
            --app-primary: #2563eb;
            --app-border: #e5e7eb;
            --app-surface: #ffffff;
            --app-soft: #f9fafb;
            --app-nav: rgba(255, 255, 255, .92);
            --app-nav-active: #eff6ff;
            --app-shadow: rgba(15, 23, 42, .05);
        }

        body {
            background: var(--app-bg);
            color: var(--app-text);
            font-size: .92rem;
        }

        main > .container {
            max-width: 1120px;
            padding: 78px 16px 28px;
        }

        .navbar {
            background: var(--app-nav) !important;
            border-bottom: 1px solid var(--app-border);
            backdrop-filter: blur(14px);
            box-shadow: 0 8px 24px var(--app-shadow);
        }

        .navbar .container-fluid {
            max-width: 1120px;
            padding-left: 16px;
            padding-right: 16px;
        }

        .navbar-brand {
            color: var(--app-text) !important;
            font-size: .98rem;
            font-weight: 700;
            letter-spacing: 0;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: var(--app-muted);
            font-size: .86rem;
            font-weight: 500;
            padding: .45rem .7rem;
            border-radius: 7px;
        }

        .navbar-dark .navbar-nav .nav-link.active,
        .navbar-dark .navbar-nav .nav-link:hover {
            color: var(--app-primary);
            background: var(--app-nav-active);
        }

        .navbar-dark .navbar-toggler {
            border-color: var(--app-border);
        }

        .navbar-dark .navbar-toggler-icon {
            filter: invert(1);
        }

        h1, h2, h3, h4 {
            letter-spacing: 0;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 700;
        }

        h3 {
            font-size: 1.1rem;
            font-weight: 700;
        }

        h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .card {
            background: var(--app-surface);
            border: 1px solid var(--app-border) !important;
            border-radius: 8px;
            box-shadow: 0 10px 28px var(--app-shadow) !important;
        }

        .card-header {
            border-bottom: 1px solid var(--app-border);
            padding: .75rem 1rem;
        }

        .card-body {
            padding: 1rem;
        }

        .table {
            color: var(--app-text);
            font-size: .86rem;
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * {
            padding: .55rem .65rem;
        }

        .table thead th {
            background: var(--app-soft);
            color: var(--app-muted);
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .table-bordered > :not(caption) > * {
            border-color: var(--app-border);
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            color: var(--app-text);
            background-color: rgba(148, 163, 184, .08);
        }

        .table-hover > tbody > tr:hover > * {
            color: var(--app-text);
            background-color: rgba(96, 165, 250, .10);
        }

        .btn {
            border-radius: 7px;
            font-size: .85rem;
            font-weight: 600;
            padding: .42rem .72rem;
        }

        .btn-sm {
            font-size: .78rem;
            padding: .28rem .5rem;
        }

        .form-control,
        .form-select {
            background-color: var(--app-surface);
            border-color: var(--app-border);
            color: var(--app-text);
            border-radius: 7px;
            font-size: .88rem;
            padding: .48rem .7rem;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--app-surface);
            color: var(--app-text);
        }

        .form-control::placeholder {
            color: var(--app-muted);
        }

        .form-label {
            color: var(--app-text);
            font-size: .84rem;
            font-weight: 600;
            margin-bottom: .35rem;
        }

        .text-muted {
            color: var(--app-muted) !important;
        }

        .alert {
            border: 0;
            border-radius: 8px;
            font-size: .88rem;
            padding: .75rem 1rem;
        }

        .hero-panel {
            position: relative;
            overflow: hidden;
            border: 1px solid #dbe4ff;
            border-radius: 14px;
            background:
                linear-gradient(135deg, rgba(37, 99, 235, .12), rgba(20, 184, 166, .10)),
                var(--app-surface);
            padding: 1.4rem;
        }

        .hero-panel::after {
            content: "";
            position: absolute;
            right: 2rem;
            bottom: -3rem;
            width: 180px;
            height: 180px;
            background: rgba(37, 99, 235, .08);
            border-radius: 50%;
        }

        .hero-title {
            max-width: 620px;
            font-size: clamp(1.55rem, 3vw, 2.35rem);
            font-weight: 800;
            line-height: 1.15;
        }

        .hero-copy {
            max-width: 560px;
            color: var(--app-muted);
        }

        .hero-visual {
            position: relative;
            z-index: 1;
            max-width: 210px;
            filter: drop-shadow(0 18px 28px rgba(37, 99, 235, .18));
        }

        .mini-stat {
            border: 1px solid var(--app-border);
            border-radius: 10px;
            background: var(--app-surface);
            padding: .85rem;
        }

        .mini-stat .label {
            color: var(--app-muted);
            font-size: .78rem;
            font-weight: 700;
        }

        .mini-stat .value {
            font-size: 1.3rem;
            font-weight: 800;
            margin: .15rem 0 0;
        }

        .feature-card {
            min-height: 150px;
        }

        .feature-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            color: #ffffff;
            font-size: .82rem;
            font-weight: 800;
            margin-bottom: .8rem;
        }

        .mark-blue {
            background: #2563eb;
        }

        .mark-teal {
            background: #0f766e;
        }

        .mark-amber {
            background: #b45309;
        }

        .activity-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .activity-list li {
            display: flex;
            gap: .75rem;
            padding: .7rem 0;
            border-bottom: 1px solid var(--app-border);
        }

        .activity-list li:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .activity-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-top: .35rem;
            background: var(--app-primary);
            flex: 0 0 auto;
        }

        .footer {
            background: transparent !important;
            border-top: 1px solid var(--app-border);
            color: var(--app-muted);
            font-size: .82rem;
        }

      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

  </head>
    <body class="d-flex flex-column h-100">
        @include('layouts.header')    

        <!-- Begin page content -->
        <main class="flex-0">
        <div class="container">
            @yield('content')
        </div>
        </main>

        @include('layouts.footer')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

        <script>
          @if (session('success'))
              Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: '{{ session('success') }}',
                  timer: 3000,
                  showConfirmButton: false
              })
          @endif
        </script>
        
    </body>
</html>

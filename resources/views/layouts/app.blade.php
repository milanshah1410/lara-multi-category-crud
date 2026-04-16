<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Categories') — CarDB</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:     #1a56db;
            --brand-lt:  #eff4ff;
            --surface:   #ffffff;
            --bg:        #f5f7fa;
            --border:    #e2e8f0;
            --text:      #1e293b;
            --muted:     #64748b;
            --danger:    #dc2626;
            --success:   #16a34a;
            --warning:   #ca8a04;
            --radius:    8px;
            --radius-lg: 14px;
            --shadow:    0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.05);
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; font-size: 15px; }

        /* Layout */
        .app-header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 0 2rem; display: flex; align-items: center; gap: 1rem; height: 58px; }
        .app-header .logo { font-size: 1.15rem; font-weight: 700; color: var(--brand); text-decoration: none; display: flex; align-items: center; gap: .5rem; }
        .app-header .logo span { color: var(--text); font-weight: 400; }
        .app-header nav { margin-left: auto; display: flex; gap: .5rem; }
        .app-header nav a { padding: .4rem .9rem; border-radius: var(--radius); color: var(--muted); text-decoration: none; font-size: .875rem; transition: background .15s; }
        .app-header nav a:hover, .app-header nav a.active { background: var(--brand-lt); color: var(--brand); }

        .container { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* Alerts */
        .alert { padding: .85rem 1.2rem; border-radius: var(--radius); font-size: .9rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: .6rem; }
        .alert-success { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: var(--danger);  border: 1px solid #fecaca; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1.1rem; border-radius: var(--radius); font-size: .875rem; font-weight: 500; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary   { background: var(--brand); color: #fff; }
        .btn-primary:hover { background: #1648c8; }
        .btn-outline   { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger    { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fee2e2; }
        .btn-sm { padding: .3rem .75rem; font-size: .8rem; }

        /* Cards */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow); }
        .card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-body { padding: 1.5rem; }

        /* Forms */
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: .875rem; font-weight: 500; margin-bottom: .4rem; color: var(--text); }
        .form-control { width: 100%; padding: .55rem .85rem; border: 1px solid var(--border); border-radius: var(--radius); font-size: .9rem; color: var(--text); background: var(--surface); transition: border-color .15s, box-shadow .15s; }
        .form-control:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(26,86,219,.12); }
        .form-hint { font-size: .8rem; color: var(--muted); margin-top: .3rem; }
        .form-error { font-size: .8rem; color: var(--danger); margin-top: .3rem; }

        /* Page header */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.75rem; }
        .page-title  { font-size: 1.45rem; font-weight: 700; }
        .page-sub    { color: var(--muted); font-size: .9rem; margin-top: .2rem; }

        /* Breadcrumb */
        .breadcrumb { display: flex; align-items: center; gap: .4rem; font-size: .85rem; color: var(--muted); margin-bottom: 1rem; }
        .breadcrumb a { color: var(--brand); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb .sep { color: var(--border); }
    </style>
    @stack('styles')
</head>
<body>
    <header class="app-header">
        <a href="{{ route('categories.index') }}" class="logo">🚗 <span>CarDB</span> Categories</a>
        <nav>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">All Categories</a>
            <a href="{{ route('categories.create') }}" class="{{ request()->routeIs('categories.create') ? 'active' : '' }}">+ Add New</a>
        </nav>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>

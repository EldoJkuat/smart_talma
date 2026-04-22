<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Smart Talma')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #edf1f4;
            --panel: #ffffff;
            --panel-strong: #ffffff;
            --ink: #1a2530;
            --muted: #5f6f80;
            --line: #d9e1e8;
            --line-strong: #c8d3dd;
            --brand: #1f5f8b;
            --brand-deep: #16496b;
            --brand-soft: #e8f0f6;
            --navy-soft: #edf3f8;
            --accent: #8a5a24;
            --success: #1f6b4f;
            --success-soft: #e8f5ee;
            --warning: #9a6700;
            --warning-soft: #fff4db;
            --danger: #b91c1c;
            --danger-soft: #fdecec;
            --shadow-lg: 0 14px 28px rgba(27, 39, 51, 0.07);
            --shadow-md: 0 6px 18px rgba(27, 39, 51, 0.05);
            --radius-xl: 18px;
            --radius-lg: 14px;
            --radius-md: 10px;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: "Source Sans 3", sans-serif;
            color: var(--ink);
            background: linear-gradient(180deg, #edf2f6 0%, #f7f9fb 100%);
            min-height: 100vh;
        }
        body.menu-open {
            overflow: hidden;
        }
        a { color: inherit; text-decoration: none; }
        img {
            max-width: 100%;
            height: auto;
        }
        h1, h2, h3 {
            font-family: "Merriweather", serif;
            letter-spacing: -0.02em;
            margin: 0;
        }
        p { margin: 0; }
        .skip-link {
            position: absolute;
            left: 16px;
            top: -48px;
            background: var(--ink);
            color: white;
            padding: 12px 16px;
            border-radius: 999px;
            z-index: 100;
            transition: top 0.2s ease;
        }
        .skip-link:focus { top: 16px; }
        .topbar-wrap {
            position: sticky;
            top: 0;
            z-index: 30;
            padding: 0;
        }
        .app-layout {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            min-height: 100vh;
        }
        .sidebar-overlay {
            display: none;
        }
        .sidebar {
            position: sticky;
            top: 0;
            align-self: start;
            height: 100vh;
            padding: 18px 16px;
            background: linear-gradient(180deg, #f6f8fa 0%, #eef3f7 100%);
            border-right: 1px solid var(--line);
            overflow-y: auto;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar {
            display: none;
        }
        .sidebar-inner {
            display: grid;
            gap: 18px;
            min-height: 100%;
            grid-template-rows: auto 1fr auto;
        }
        .sidebar-brand {
            display: grid;
            gap: 4px;
            padding: 10px 12px 14px;
            background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);
            border: 1px solid var(--line);
            border-radius: 14px;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 14px 10px 0;
            border-top: 1px solid var(--line);
            display: grid;
            gap: 10px;
        }
        .sidebar-nav {
            display: grid;
            gap: 4px;
            align-content: start;
            min-height: 0;
        }
        .nav-group-label {
            color: var(--muted);
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 8px 10px 8px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 14px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-weight: 700;
            color: var(--muted);
            transition: 0.18s ease;
        }
        .nav-link:hover,
        .nav-link:focus-visible {
            color: var(--ink);
            background: #ffffff;
            border-color: var(--line-strong);
        }
        .nav-link.nav-active {
            color: var(--brand);
            background: linear-gradient(180deg, #ffffff 0%, var(--navy-soft) 100%);
            border-color: #bdd0df;
            box-shadow: 0 6px 14px rgba(27, 39, 51, 0.06);
        }
        .nav-link-text {
            display: grid;
            gap: 3px;
        }
        .nav-link-text strong {
            font-size: 1rem;
        }
        .nav-link-text span {
            font-size: 0.82rem;
            color: inherit;
            opacity: 0.75;
        }
        .nav-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            padding: 4px 8px;
            border-radius: 999px;
            background: #edf3f8;
            color: var(--brand);
            font-size: 0.76rem;
            font-weight: 800;
        }
        .nav-link small {
            color: inherit;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .brand-block {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .brand-kicker {
            color: var(--muted);
            font-size: 0.77rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }
        .brand-title {
            font-family: "Merriweather", serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.02em;
        }
        .main-panel {
            min-width: 0;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 14px 20px 0;
            padding: 14px 18px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfcfd 100%);
            border: 1px solid var(--line-strong);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(27, 39, 51, 0.05);
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            padding: 0;
            border-radius: 10px;
            border: 1px solid #dbe4eb;
            background: #f4f7f9;
            color: var(--brand);
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1;
        }
        .menu-toggle:hover,
        .menu-toggle:focus-visible {
            background: #eaf1f6;
            border-color: #cddae5;
        }
        .topbar-title {
            display: grid;
            gap: 2px;
            min-width: 0;
        }
        .topbar-title strong {
            font-size: 1.05rem;
        }
        .topbar-title .muted {
            line-height: 1.3;
        }
        .topbar-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .shell {
            max-width: none;
            margin: 0;
            padding: 20px 20px 36px;
        }
        .page-stack {
            display: grid;
            gap: 18px;
        }
        .hero {
            background: var(--panel);
            border: 1px solid var(--line-strong);
            border-radius: var(--radius-xl);
            padding: 26px 28px;
            box-shadow: var(--shadow-lg);
        }
        .hero h1 {
            font-size: clamp(1.9rem, 3.4vw, 2.8rem);
            max-width: 14ch;
            line-height: 1.05;
            margin: 6px 0 10px;
        }
        .hero p.muted {
            max-width: 68ch;
            line-height: 1.55;
        }
        .grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .card {
            background: var(--panel-strong);
            border: 1px solid var(--line-strong);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-md);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid var(--line-strong);
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(18, 32, 47, 0.08);
        }
        th {
            color: var(--muted);
            font-weight: 800;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: #eef3f7;
        }
        tbody tr:nth-child(even) {
            background: #fbfcfd;
        }
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 18px 0 0;
        }
        .btn, button {
            border: 1px solid var(--brand);
            border-radius: 8px;
            padding: 11px 16px;
            background: var(--brand);
            color: white;
            cursor: pointer;
            font-weight: 800;
            letter-spacing: 0.01em;
            box-shadow: none;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        }
        .btn:hover, button:hover,
        .btn:focus-visible, button:focus-visible {
            background: var(--brand-deep);
            border-color: var(--brand-deep);
        }
        .btn-secondary {
            background: #f4f7f9;
            color: var(--brand);
            border-color: #dbe4eb;
        }
        .metric {
            font-size: clamp(2rem, 3.4vw, 2.65rem);
            margin: 10px 0 0;
            font-weight: 800;
            letter-spacing: -0.035em;
        }
        .muted { color: var(--muted); }
        .eyebrow {
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .alert {
            background: #fee2e2;
            color: var(--danger);
            border: 1px solid #fecaca;
            padding: 14px 16px;
            border-radius: var(--radius-md);
        }
        input, select, textarea {
            width: 100%;
            border: 1px solid rgba(18, 32, 47, 0.12);
            border-radius: var(--radius-md);
            padding: 13px 14px;
            margin-top: 6px;
            background: #fff;
            font: inherit;
            color: var(--ink);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: rgba(15, 118, 110, 0.5);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }
        label {
            display: block;
            margin-bottom: 14px;
            font-weight: 700;
        }
        .form-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }
        .spacer { flex: 1 1 auto; }
        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 8px;
            background: #f4f7f9;
            border: 1px solid var(--line-strong);
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 700;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 800;
            border: 1px solid transparent;
        }
        .status-pill.success {
            background: var(--success-soft);
            color: var(--success);
            border-color: #cce6d7;
        }
        .status-pill.warning {
            background: var(--warning-soft);
            color: var(--warning);
            border-color: #f0ddb0;
        }
        .status-pill.danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: #f3c9c9;
        }
        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }
        .section-head h2 {
            font-size: 1.6rem;
        }
        .surface {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: var(--radius-xl);
            padding: 20px;
            box-shadow: var(--shadow-md);
        }
        @media (max-width: 1024px) {
            .topbar {
                margin: 12px 14px 0;
                padding: 12px 14px;
            }
            .shell {
                padding: 18px 14px 28px;
            }
            .hero {
                padding: 22px;
            }
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
        @media (max-width: 820px) {
            .app-layout {
                grid-template-columns: 1fr;
            }
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(26, 37, 48, 0.38);
                z-index: 49;
            }
            .sidebar-overlay.is-open {
                display: block;
            }
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                z-index: 50;
                width: min(84vw, 320px);
                height: 100vh;
                padding: 14px 12px;
                border-right: 1px solid var(--line);
                border-bottom: 0;
                box-shadow: 0 16px 32px rgba(27, 39, 51, 0.16);
                transform: translateX(-102%);
                transition: transform 0.22s ease;
                overflow-y: auto;
            }
            .sidebar.is-open {
                transform: translateX(0);
            }
            .sidebar-footer {
                padding-bottom: 16px;
            }
            .topbar {
                margin: 12px 12px 0;
                align-items: center;
                padding: 10px 12px;
            }
            .topbar-left,
            .topbar-meta {
                width: 100%;
            }
            .topbar-left {
                align-items: center;
            }
            .topbar-meta {
                display: none;
            }
            .menu-toggle {
                display: inline-flex;
                flex: 0 0 auto;
            }
            .topbar-title {
                gap: 0;
            }
            .topbar-title strong {
                font-size: 0.98rem;
                line-height: 1.2;
            }
            .topbar-title .muted {
                display: none;
            }
            .shell {
                padding: 18px 12px 28px;
            }
            .hero,
            .card {
                padding: 18px;
            }
            .hero h1 {
                max-width: none;
                font-size: clamp(1.8rem, 8vw, 2.4rem);
            }
            .section-head {
                align-items: flex-start;
                flex-direction: column;
            }
            .actions {
                gap: 10px;
            }
            .actions .btn,
            .actions .btn-secondary,
            .actions button,
            .actions a {
                width: 100%;
                text-align: center;
            }
            .form-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            th, td {
                padding: 12px 14px;
            }
            .meta-chip {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="app-layout">
        <?php if(auth()->guard()->check()): ?>
            <button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Close navigation"></button>

            <aside class="sidebar" id="appSidebar" aria-label="Sidebar navigation">
                <div class="sidebar-inner">
                    <div class="sidebar-brand">
                        <div class="brand-block">
                            <span class="brand-kicker">Sales Management</span>
                            <span class="brand-title">Talma Switch Traders</span>
                        </div>
                    </div>

                    <nav class="sidebar-nav">
                        <div class="nav-group-label">Operations</div>
                        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>Dashboard</strong>
                                <span>Daily overview</span>
                            </span>
                            <span class="nav-badge">Home</span>
                        </a>
                        <a href="<?php echo e(route('sales.create')); ?>" class="nav-link <?php echo e(request()->routeIs('sales.create') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>New Sale</strong>
                                <span>Fast POS entry</span>
                            </span>
                            <span class="nav-badge">POS</span>
                        </a>
                        <a href="<?php echo e(route('sales.index')); ?>" class="nav-link <?php echo e(request()->routeIs('sales.index', 'sales.show') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>Sales</strong>
                                <span>History and receipts</span>
                            </span>
                            <span class="nav-badge">Log</span>
                        </a>
                        <a href="<?php echo e(route('products.index')); ?>" class="nav-link <?php echo e(request()->routeIs('products.*') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>Products</strong>
                                <span>Items and stock</span>
                            </span>
                            <span class="nav-badge">Stock</span>
                        </a>
                        <a href="<?php echo e(route('customers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('customers.*') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>Customers</strong>
                                <span>Credit and contacts</span>
                            </span>
                            <span class="nav-badge">CRM</span>
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'nav-active' : ''); ?>">
                            <span class="nav-link-text">
                                <strong>Reports</strong>
                                <span>Sales and stock view</span>
                            </span>
                            <span class="nav-badge">View</span>
                        </a>

                        <?php if(auth()->user()->role === 'admin'): ?>
                            <div class="nav-group-label" style="padding-top: 14px;">Administration</div>
                            <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'nav-active' : ''); ?>">
                                <span class="nav-link-text">
                                    <strong>Users</strong>
                                    <span>Roles and access</span>
                                </span>
                                <span class="nav-badge">Admin</span>
                            </a>
                        <?php endif; ?>
                    </nav>

                    <div class="sidebar-footer">
                        <span class="meta-chip"><?php echo e(auth()->user()->name); ?> | <?php echo e(ucfirst(auth()->user()->role)); ?></span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-secondary" style="width: 100%;">Logout</button>
                        </form>
                    </div>
                </div>
            </aside>
        <?php endif; ?>

        <div class="main-panel">
            <?php if(auth()->guard()->check()): ?>
                <div class="topbar-wrap">
                    <div class="topbar">
                        <div class="topbar-left">
                            <button class="menu-toggle" id="sidebarToggle" type="button" aria-label="Open navigation" aria-controls="appSidebar" aria-expanded="false">☰</button>
                            <div class="topbar-title">
                                <?php
                                    $pageTitles = [
                                        'dashboard' => 'Dashboard',
                                        'sales.create' => 'New Sale',
                                        'sales.index' => 'Sales',
                                        'sales.show' => 'Sale Details',
                                        'products.index' => 'Products',
                                        'products.create' => 'Add Product',
                                        'products.edit' => 'Edit Product',
                                        'products.import.form' => 'Import Price List',
                                        'customers.index' => 'Customers',
                                        'customers.create' => 'Add Customer',
                                        'users.index' => 'Users',
                                        'users.create' => 'Add User',
                                        'reports.index' => 'Reports',
                                    ];
                                    $routeName = Route::currentRouteName() ?? 'dashboard';
                                ?>
                                <strong><?php echo e($pageTitles[$routeName] ?? ucfirst(str_replace('.', ' ', $routeName))); ?></strong>
                                <span class="muted">Classic workspace for daily sales, stock, and customer operations.</span>
                            </div>
                        </div>
                        <div class="topbar-meta">
                            <span class="meta-chip">Talma Switch Traders</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <main id="main-content" class="shell">
                <div class="page-stack">
                    <?php if(session('status')): ?>
                        <div class="hero"><?php echo e(session('status')); ?></div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="alert" role="alert">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>
    <?php if(auth()->guard()->check()): ?>
        <script>
            (() => {
                const sidebar = document.getElementById('appSidebar');
                const toggle = document.getElementById('sidebarToggle');
                const overlay = document.getElementById('sidebarOverlay');

                if (!sidebar || !toggle || !overlay) {
                    return;
                }

                const mobileQuery = window.matchMedia('(max-width: 820px)');

                const setMenuState = (open) => {
                    if (!mobileQuery.matches) {
                        sidebar.classList.remove('is-open');
                        overlay.classList.remove('is-open');
                        document.body.classList.remove('menu-open');
                        toggle.setAttribute('aria-expanded', 'false');
                        return;
                    }

                    sidebar.classList.toggle('is-open', open);
                    overlay.classList.toggle('is-open', open);
                    document.body.classList.toggle('menu-open', open);
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                };

                toggle.addEventListener('click', () => {
                    setMenuState(!sidebar.classList.contains('is-open'));
                });

                overlay.addEventListener('click', () => setMenuState(false));

                window.addEventListener('resize', () => setMenuState(false));
            })();
        </script>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/layouts/app.blade.php ENDPATH**/ ?>
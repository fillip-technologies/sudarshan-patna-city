<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sudarshan Central School, Patna City - Admin Panel')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind Custom Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00327b',
                        brand: { DEFAULT: '#00327b', dark: '#002459', light: '#e8eef8' },
                        secondary: '#10b981',
                        dark: '#1f2937',
                        light: '#f3f4f6'
                    }
                }
            }
        }
    </script>

    <style>
        :root { --brand: #00327b; --brand-dark: #002459; --brand-light: #e8eef8; }
        .sidebar-link.active {
            background-color: #eaee0aff;
            border-left: 4px solid var(--brand);
            color: #b45309;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .login-card {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>

    @stack('styles')
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
</head>
<body class="bg-gray-100 font-sans">

    <!-- Admin Panel Wrapper -->
    <div id="admin-panel" class="min-h-screen flex">

        <!-- Sidebar: always shown from lg (1024px); below that it slides in from the ☰ button (2026-12-11) -->
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>
        <div id="admin-sidebar" class="w-64 bg-white shadow-md h-screen fixed top-0 left-0 z-40 flex flex-col -translate-x-full transition-transform duration-200 lg:translate-x-0">
            <div class="p-5 border-b">
                <div class="flex items-center">
                    <div class="bg-primary w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-xl">W</div>
                    <div class="ml-3">
                        <h2 class="text-xl font-bold text-dark">Sudarshan Central School</h2>
                        <p class="text-xs text-gray-500">Admin Panel</p>
                    </div>
                </div>
            </div>

            @include('admin.include.sidebar')

            <div class="mt-auto p-4 border-t">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-user text-gray-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-dark">Admin User</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email ?? 'Administrator' }}</p>
                    </div>
                    <a href="{{ route('admin.logout') }}" class="ml-auto text-gray-500 hover:text-primary">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 lg:ml-64">
            @include('admin.include.topnav')
            <main class="flex-1 p-4 sm:p-6 overflow-auto bg-gray-50">
                @include('admin.include.error')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Phone/tablet sidebar: ☰ opens it, the dark overlay or Esc closes it
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const show = (on) => { sidebar.classList.toggle('-translate-x-full', !on); overlay.classList.toggle('hidden', !on); };
            document.getElementById('sidebar-toggle')?.addEventListener('click', () => show(sidebar.classList.contains('-translate-x-full')));
            overlay.addEventListener('click', () => show(false));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') show(false); });
        })();

        // Active state for sidebar links: highlight the menu item of the page that is open
        // (e.g. /admin/notice/6/edit highlights "Manage Notices"). Works after Back/Forward too.
        function markActiveSidebarLink() {
            const clean = p => p.replace(/\/+$/, '');
            const here = clean(location.pathname);
            let best = null, bestLen = -1;
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('active');
                const href = link.getAttribute('href');
                if (!href || href === '#') return;
                const url = new URL(href, location.href);
                const path = clean(url.pathname);
                const inside = here === path || here.startsWith(path + '/');
                const sameQuery = !url.search || url.search === location.search;
                if (inside && sameQuery && path.length > bestLen) { best = link; bestLen = path.length; }
            });
            if (best) best.classList.add('active');
        }
        markActiveSidebarLink();
        window.addEventListener('pageshow', markActiveSidebarLink);
    </script>
    @include('admin.include.datatable')
    @stack('scripts')
</body>
</html>

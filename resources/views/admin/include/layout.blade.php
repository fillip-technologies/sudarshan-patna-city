<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | {{ config('school.full_name') }} Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome & Plus Jakarta Sans -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{--
        ADMIN THEME (redesigned 2026-12-16 so the admin no longer looks like the old website).
        Admin only, the public website is not affected.
        - "brand" here is INDIGO (public site: navy blue).
        - The "yellow" palette is remapped to TEAL, so every admin page that uses yellow-* classes
          (accents, hovers, badges) shows teal. To try other colours, change only these two blocks.
    --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: '#4338ca',
                        brand: { DEFAULT: '#4338ca', dark: '#312e81', light: '#eef2ff' },
                        yellow: {
                            50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4', 400: '#2dd4bf',
                            500: '#14b8a6', 600: '#0d9488', 700: '#0f766e', 800: '#115e59', 900: '#134e4a'
                        },
                        secondary: '#10b981',
                        dark: '#1e293b',
                        light: '#f6f7fb'
                    }
                }
            }
        }
    </script>

    <style>
        :root { --brand: #4338ca; --brand-dark: #312e81; --brand-light: #eef2ff; --accent: #2dd4bf; }

        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }

        /* Sidebar links (white sidebar) */
        .sidebar-link {
            position: relative;
            color: #475569;
            border-radius: 0.75rem;
            margin: 0.125rem 0.875rem;
            padding: 0.55rem 0.75rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background-color .15s ease, color .15s ease;
        }
        .sidebar-link:hover { background-color: #f1f5f9; color: #0f172a; }
        .sidebar-link .nav-icon {
            width: 1.9rem; height: 1.9rem;
            border-radius: 0.55rem;
            display: inline-flex; align-items: center; justify-content: center;
            margin-right: 0.7rem;
            font-size: 0.78rem;
            color: #64748b;
            background-color: #f1f5f9;
            flex-shrink: 0;
            transition: all .15s ease;
        }
        .sidebar-link:hover .nav-icon { color: var(--brand); background-color: var(--brand-light); }
        .sidebar-link.active { background-color: var(--brand-light); color: var(--brand); font-weight: 700; }
        .sidebar-link.active .nav-icon { background-color: var(--brand); color: #fff; box-shadow: 0 6px 14px -6px rgba(67, 56, 202, .6); }
        .sidebar-link.active::before {
            content: ''; position: absolute; left: -0.875rem; top: 22%; bottom: 22%;
            width: 4px; border-radius: 0 4px 4px 0; background: var(--brand);
        }

        #admin-sidebar nav::-webkit-scrollbar { width: 5px; }
        #admin-sidebar nav::-webkit-scrollbar-track { background: transparent; }
        #admin-sidebar nav::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 9999px; }

        /* DataTables inside the admin */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0; border-radius: 0.6rem; padding: 0.35rem 0.65rem;
            background-color: #fff; font-size: 0.85rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(67, 56, 202, .12); }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--brand) !important; color: #fff !important;
            border: 1px solid var(--brand) !important; border-radius: 0.5rem;
        }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 16px 30px -14px rgba(67, 56, 202, .28); }
    </style>

    @stack('styles')
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
</head>
<body class="bg-[#f6f7fb] font-sans text-slate-800 antialiased">

    <div id="admin-panel" class="flex min-h-screen">

        <!-- Phone / tablet overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 backdrop-blur-[2px] lg:hidden"></div>

        <!-- Sidebar (white) -->
        <aside id="admin-sidebar"
            class="fixed left-0 top-0 z-40 flex h-screen w-[17rem] -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 lg:translate-x-0">

            {{-- Brand --}}
            <div class="flex items-center gap-3 px-5 pb-4 pt-5">
                <a href="{{ route('admin.dashboard') }}" class="group flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white p-1 shadow-sm ring-1 ring-slate-200 transition group-hover:ring-brand/40">
                        <img src="{{ asset(config('school.logo', 'sudharsan-logo-city.png')) }}"
                            alt="{{ config('school.name') }}" class="h-full w-full object-contain">
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate text-[13px] font-bold leading-tight text-slate-900">{{ config('school.name') }}</h2>
                        <p class="mt-0.5 truncate text-[11px] font-medium text-slate-400">{{ config('school.branch') }} &middot; Admin</p>
                    </div>
                </a>
            </div>

            {{-- Quick "view website" --}}
            <div class="px-4 pb-3">
                <a href="{{ url('/') }}" target="_blank" rel="noopener"
                    class="flex items-center justify-between rounded-xl bg-gradient-to-r from-brand to-[#6366f1] px-3.5 py-2.5 text-xs font-semibold text-white shadow-md shadow-brand/25 transition hover:opacity-95">
                    <span class="inline-flex items-center gap-2"><i class="fas fa-globe"></i> View Website</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] opacity-80"></i>
                </a>
            </div>

            @include('admin.include.sidebar')

            {{-- User --}}
            <div class="mt-auto border-t border-slate-100 p-3.5">
                <div class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand to-yellow-400 text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name ?? 'Admin User' }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email ?? 'Administrator' }}</p>
                    </div>
                    <a href="{{ route('admin.logout') }}" title="Sign Out" aria-label="Sign Out"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                        <i class="fas fa-right-from-bracket text-xs"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex min-w-0 flex-1 flex-col lg:ml-[17rem]">
            @include('admin.include.topnav')
            <main class="flex-1 overflow-auto p-4 sm:p-6 lg:p-8">
                @include('admin.include.error')
                @yield('content')
            </main>
            <footer class="px-4 pb-5 text-center text-[11px] text-slate-400 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} {{ config('school.full_name') }} &middot; Admin Panel
            </footer>
        </div>
    </div>

    <script>
        // Phone/tablet sidebar: menu button opens it, overlay or Esc closes it
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const show = (on) => {
                sidebar.classList.toggle('-translate-x-full', !on);
                overlay.classList.toggle('hidden', !on);
            };
            document.getElementById('sidebar-toggle')?.addEventListener('click', () => show(sidebar.classList.contains('-translate-x-full')));
            overlay.addEventListener('click', () => show(false));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') show(false); });
        })();

        // Active state for sidebar links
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

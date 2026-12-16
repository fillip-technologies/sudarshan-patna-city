{{-- Admin top bar (redesigned 2026-12-16): breadcrumb + page title on the left, date, settings and profile on the right. --}}
@php
    $pageTitle = trim($__env->hasSection('heading') ? $__env->yieldContent('heading') : $__env->yieldContent('title', 'Dashboard'));
    $userName = auth()->user()->name ?? 'Admin User';
@endphp
<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/80 backdrop-blur-xl">
    <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button id="sidebar-toggle" type="button" aria-label="Open menu"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-brand hover:text-brand lg:hidden">
                <i class="fas fa-bars-staggered"></i>
            </button>
            <div class="min-w-0">
                <nav aria-label="Breadcrumb" class="hidden items-center gap-1.5 text-[11px] font-medium text-slate-400 sm:flex">
                    <a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand"><i class="fas fa-house text-[10px]"></i></a>
                    <i class="fas fa-chevron-right text-[8px]"></i>
                    <span>Admin</span>
                    <i class="fas fa-chevron-right text-[8px]"></i>
                    <span class="truncate text-slate-600">{{ $pageTitle }}</span>
                </nav>
                <h1 class="truncate text-lg font-bold tracking-tight text-slate-900 sm:text-xl">{{ $pageTitle }}</h1>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <span class="hidden items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-500 md:inline-flex">
                <i class="far fa-calendar text-brand"></i>
                {{ now()->format('D, d M Y') }}
            </span>

            <a href="{{ url('/') }}" target="_blank" rel="noopener" title="View Website" aria-label="View Website"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-brand hover:text-brand lg:hidden">
                <i class="fas fa-globe text-sm"></i>
            </a>

            <a href="{{ route('admin.password.change') }}" title="Change Password" aria-label="Change Password"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-brand hover:text-brand">
                <i class="fas fa-gear text-sm"></i>
            </a>

            <span class="mx-1 hidden h-6 w-px bg-slate-200 sm:block"></span>

            <div class="hidden items-center gap-2.5 sm:flex">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-brand to-yellow-400 text-sm font-bold text-white">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>
                <div class="hidden leading-tight xl:block">
                    <p class="text-xs font-semibold text-slate-800">{{ $userName }}</p>
                    <p class="text-[11px] text-slate-400">Administrator</p>
                </div>
            </div>

            <a href="{{ route('admin.logout') }}" title="Sign Out" aria-label="Sign Out"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                <i class="fas fa-power-off text-sm"></i>
            </a>
        </div>
    </div>
</header>

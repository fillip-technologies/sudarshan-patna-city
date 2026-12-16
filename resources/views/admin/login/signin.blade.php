<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | {{ config('school.full_name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Admin theme (2026-12-16): indigo + teal, same as admin/include/layout.blade.php --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { DEFAULT: '#4338ca', dark: '#312e81', light: '#eef2ff' },
                        accent: { DEFAULT: '#2dd4bf', dark: '#0d9488' }
                    }
                }
            }
        }
    </script>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
</head>

{{-- Admin sign-in (redesigned 2026-12-16): school photo panel + clean form. Form fields and routes unchanged. --}}
<body class="min-h-screen bg-[#f6f7fb] font-sans text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.1fr_1fr]">

        {{-- Photo panel (laptop and up) --}}
        <div class="relative hidden overflow-hidden lg:block">
            <img src="{{ asset('sudharsan-city-image/school-assembly-group.jpg') }}" alt=""
                class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/55 to-brand/20"></div>

            <div class="relative flex h-full flex-col justify-between p-10 xl:p-12">
                <div class="inline-flex w-fit items-center gap-3 rounded-2xl bg-white/95 p-2 pr-4 shadow-lg">
                    <img src="{{ asset(config('school.logo', 'sudharsan-logo-city.png')) }}" alt="{{ config('school.name') }}"
                        class="h-10 w-10 object-contain">
                    <div class="leading-tight">
                        <p class="text-[13px] font-bold text-slate-900">{{ config('school.name') }}</p>
                        <p class="text-[11px] font-medium text-slate-500">{{ config('school.branch') }}</p>
                    </div>
                </div>

                <div class="max-w-md text-white">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-accent"></span> Admin Panel
                    </span>
                    <h1 class="mt-4 text-3xl font-bold leading-tight xl:text-4xl">Manage your school website in one place.</h1>
                    <p class="mt-3 text-sm leading-relaxed text-white/80">
                        Sliders, notices, events, gallery, career openings, registrations, enquiries and feedback.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach (['fa-bullhorn' => 'Notices', 'fa-calendar-day' => 'Events', 'fa-images' => 'Gallery', 'fa-clipboard-list' => 'Enquiries'] as $ic => $txt)
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-2.5 py-1.5 text-[11px] font-medium text-white ring-1 ring-white/15">
                                <i class="fas {{ $ic }} text-accent"></i>{{ $txt }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center p-5 sm:p-10">
            <div class="w-full max-w-sm">

                {{-- Logo (phones / tablets) --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <img src="{{ asset(config('school.logo', 'sudharsan-logo-city.png')) }}" alt="{{ config('school.name') }}" class="h-12 w-12 object-contain">
                    <div class="leading-tight">
                        <p class="text-sm font-bold text-slate-900">{{ config('school.name') }}</p>
                        <p class="text-xs text-slate-500">{{ config('school.branch') }} &middot; Admin</p>
                    </div>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-light text-brand">
                    <i class="fas fa-user-shield text-lg"></i>
                </div>
                <h2 class="mt-5 text-2xl font-bold tracking-tight text-slate-900">Welcome back</h2>
                <p class="mt-1 text-sm text-slate-500">Sign in with your admin email and password.</p>

                @if ($errors->any())
                    <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <i class="fas fa-circle-exclamation mt-0.5 text-red-500"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p class="font-medium">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form id="login-form" method="POST" action="{{ route('admin.login.submit') }}" class="mt-7 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="far fa-envelope text-sm"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10"
                                placeholder="you@example.com" required autofocus>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-11 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10"
                                placeholder="••••••••" required>
                            <button type="button" id="toggle-password" aria-label="Show or hide password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-brand">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <label for="remember" class="inline-flex cursor-pointer items-center gap-2 pt-1 text-sm text-slate-600">
                        <input type="checkbox" id="remember" name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
                        <span>Keep me signed in</span>
                    </label>

                    <button type="submit"
                        class="group flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-brand/25 transition hover:bg-brand-dark">
                        Sign In
                        <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                    </button>
                </form>

                <div class="mt-8 flex items-center justify-between border-t border-slate-200 pt-5 text-xs text-slate-400">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 font-medium text-slate-500 transition hover:text-brand">
                        <i class="fas fa-arrow-left text-[10px]"></i> Back to website
                    </a>
                    <span>&copy; {{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        });
    </script>
</body>
</html>

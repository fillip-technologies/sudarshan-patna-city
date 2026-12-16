@extends('admin.include.layout')

@section('title', 'Change Password')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <h2 class="flex items-center gap-2.5 text-lg font-extrabold">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400 text-sm text-brand">
                    <i class="fas fa-shield-halved"></i>
                </span>
                Account Security — Change Password
            </h2>
            <p class="mt-1 text-xs text-blue-100/85">Update your administrator login password regularly to keep the portal secure.</p>
        </div>

        <div class="p-6 sm:p-8">
            @if (session('status'))
                <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="current_password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Current Password
                    </label>
                    <input id="current_password" type="password" name="current_password" required autofocus
                        class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10" />
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        New Password
                    </label>
                    <input id="password" type="password" name="password" required
                        onkeyup="checkStrength(this.value)"
                        class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10" />
                    <div id="strengthMessage" class="mt-1.5 text-xs font-bold"></div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Confirm New Password
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10" />
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                        <i class="fas fa-key text-xs"></i>
                        <span>Update Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function checkStrength(password) {
    let strengthMessage = document.getElementById('strengthMessage');
    let strength = 0;

    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;

    strengthMessage.className = "mt-1.5 text-xs font-bold";

    if (strength === 0) {
        strengthMessage.textContent = '';
    } else if (strength <= 2) {
        strengthMessage.textContent = 'Strength: Weak';
        strengthMessage.classList.add("text-red-600");
    } else if (strength === 3) {
        strengthMessage.textContent = 'Strength: Medium';
        strengthMessage.classList.add("text-yellow-600");
    } else {
        strengthMessage.textContent = 'Strength: Strong';
        strengthMessage.classList.add("text-emerald-600");
    }
}
</script>
@endsection

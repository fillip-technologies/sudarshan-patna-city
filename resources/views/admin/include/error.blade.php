@if ($errors->any())
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
            <i class="fas fa-circle-exclamation"></i>
        </span>
        <ul class="list-disc space-y-1 pl-4 pt-1">
            @foreach ($errors->all() as $error)
                <li class="font-medium">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800 shadow-sm">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
            <i class="fas fa-check-circle"></i>
        </span>
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- Admission section switcher: Overview / Enquiry / Online Registration. active = route name. --}}
@props(['active'])
@php
    $tabs = [
        ['admission-overview', 'Admission Overview', 'fa-clipboard-list'],
        ['admission-enquiry', 'Admission Enquiry', 'fa-file-pen'],
        ['online-registration', 'Online Registration', 'fa-user-plus'],
    ];
@endphp
<div class="w-full border-b border-brand/10 bg-white">
    <nav class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-4 sm:px-6" aria-label="Admission">
        @foreach ($tabs as [$route, $label, $icon])
            @php $on = $route === $active; @endphp
            <a href="{{ route($route) }}" @if ($on) aria-current="page" @endif
                class="relative flex shrink-0 items-center gap-2 px-4 py-4 text-sm font-bold transition {{ $on ? 'text-brand' : 'text-slate-500 hover:text-brand' }}">
                <i class="fas {{ $icon }} {{ $on ? 'text-yellow-500' : '' }}"></i>{{ $label }}
                @if ($on)<span class="absolute inset-x-3 bottom-0 h-1 rounded-t-full bg-yellow-400"></span>@endif
            </a>
        @endforeach
    </nav>
</div>

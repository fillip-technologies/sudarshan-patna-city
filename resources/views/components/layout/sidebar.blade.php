{{--
    Facilities sidebar: list of every facility from resources/data/facilities.php.
    active = slug of the current page (highlighted).
--}}
@props(['active' => null])

@php
    $facilities = array_filter(
        include resource_path('data/facilities.php'),
        fn ($f) => empty($f['hidden'])
    );
@endphp

<div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand/10">
    <h2 class="flex items-center gap-2 bg-gradient-to-r from-brand to-brand-dark px-5 py-4 text-sm font-bold uppercase tracking-wider text-white">
        <i class="fas fa-building-columns text-yellow-300"></i>School Facilities
    </h2>
    <ul class="space-y-1 p-2.5">
        @foreach ($facilities as $item)
            @php $on = $item['slug'] === $active; @endphp
            <li>
                <a href="{{ url($item['slug']) }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $on ? 'bg-brand font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-[#F5F8FD] hover:text-brand' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs transition {{ $on ? 'bg-yellow-400 text-brand' : 'bg-brand/10 text-brand group-hover:bg-brand group-hover:text-yellow-400' }}">
                        <i class="fas {{ $item['icon'] }}"></i>
                    </span>
                    <span class="flex-1">{{ $item['title'] }}</span>
                    <i class="fas fa-chevron-right text-[10px] {{ $on ? 'text-yellow-300' : 'opacity-40' }}"></i>
                </a>
            </li>
        @endforeach
    </ul>
</div>

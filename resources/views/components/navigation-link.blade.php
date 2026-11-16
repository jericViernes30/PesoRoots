@props([
    'route',
    'label',
    'description',
    'icon',
])

@php
    $isActive = request()->routeIs($route);
@endphp

<a
    href="{{ route($route) }}"
    @if ($isActive) aria-current="page" @endif
    {{ $attributes->class([
        'flex gap-3 rounded-2xl px-3 py-3 transition',
        'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-200/70 dark:shadow-emerald-950/50' => $isActive,
        'text-slate-700 hover:bg-white/80 dark:text-slate-200 dark:hover:bg-white/5' => ! $isActive,
    ]) }}
>
    <span
        @class([
            'grid h-10 w-10 shrink-0 place-items-center rounded-xl',
            'bg-white/20 text-white' => $isActive,
            'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/70 dark:text-emerald-400' => ! $isActive,
        ])
    >
        @switch($icon)
            @case('dashboard')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2"/>
                </svg>
                @break

            @case('family')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke-linecap="round"/>
                </svg>
                @break

            @case('income')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 6.5h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2h12" stroke-linecap="round"/>
                    <path d="M16 13h6v4h-6a2 2 0 0 1 0-4Z"/>
                    <path d="M16 15h.01"/>
                </svg>
                @break

            @case('expenses')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2Z" stroke-linejoin="round"/>
                    <path d="M9 7h6M9 11h6M9 15h3" stroke-linecap="round"/>
                </svg>
                @break

            @case('savings')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M19 5c-3.5 0-5.8 1.4-7 4-1.2-2.6-3.5-4-7-4v4c0 4.4 2.4 7 7 7 4.6 0 7-2.6 7-7V5Z" stroke-linejoin="round"/>
                    <path d="M12 9v11" stroke-linecap="round"/>
                </svg>
                @break

            @case('debts')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="3"/>
                    <path d="M3 10h18M7 15h4" stroke-linecap="round"/>
                </svg>
                @break

            @case('reports')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 19V9M10 19V5M16 19v-7M22 19V2" stroke-linecap="round"/>
                    <path d="M2 19h20" stroke-linecap="round"/>
                </svg>
                @break
        @endswitch
    </span>

    <span class="min-w-0">
        <span class="block truncate text-sm font-semibold">{{ $label }}</span>
        <span @class([
            'block truncate text-xs leading-5',
            'text-emerald-50' => $isActive,
            'text-slate-400 dark:text-slate-500' => ! $isActive,
        ])>{{ $description }}</span>
    </span>
</a>

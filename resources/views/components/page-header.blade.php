@props([
    'eyebrow',
    'title',
    'description',
])

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-emerald-600 dark:text-emerald-400">
            <span>{{ $eyebrow }}</span>
            <span class="h-1 w-1 rounded-full bg-emerald-300 dark:bg-emerald-700"></span>
            <span class="text-slate-400 dark:text-slate-500">FamilyFlow</span>
        </div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ $title }}</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400 sm:text-base">{{ $description }}</p>
    </div>

    @if ($slot->isNotEmpty())
        <div>{{ $slot }}</div>
    @endif
</div>

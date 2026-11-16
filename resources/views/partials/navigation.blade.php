@php
    $navigationItems = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'description' => 'Household overview', 'icon' => 'dashboard'],
        ['route' => 'family-members.index', 'label' => 'Family Members', 'description' => 'Manage your household', 'icon' => 'family'],
        ['route' => 'income.index', 'label' => 'Income Management', 'description' => 'Track all income', 'icon' => 'income'],
        ['route' => 'expenses.index', 'label' => 'Expense Management', 'description' => 'Monitor daily spending', 'icon' => 'expenses'],
        ['route' => 'savings.index', 'label' => 'Savings', 'description' => 'Goals and contributions', 'icon' => 'savings'],
        ['route' => 'debts.index', 'label' => 'Debts and Loans', 'description' => 'Balances and repayments', 'icon' => 'debts'],
        ['route' => 'reports.index', 'label' => 'Reports', 'description' => 'Financial insights', 'icon' => 'reports'],
    ];
@endphp

<aside class="fixed inset-y-5 left-5 z-30 hidden w-[19rem] flex-col overflow-hidden rounded-[2rem] border border-white/80 bg-white/65 p-4 shadow-[0_24px_80px_-24px_rgba(16,89,59,0.25)] backdrop-blur-2xl transition-colors dark:border-white/10 dark:bg-slate-950/65 dark:shadow-black/40 xl:flex">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-2xl px-3 py-4 focus:outline-none focus:ring-4 focus:ring-emerald-100 dark:focus:ring-emerald-900" aria-label="FamilyFlow dashboard">
        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-200 dark:shadow-emerald-950">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M3 11.5 12 4l9 7.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5.5 10v9h13v-9M9 19v-5h6v5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>
            <span class="block font-bold tracking-tight text-slate-900 dark:text-white">FamilyFlow</span>
            <span class="block text-xs text-emerald-700 dark:text-emerald-400">Household manager</span>
        </span>
    </a>

    <nav class="mt-3 flex flex-1 flex-col gap-1.5 overflow-y-auto pr-1" aria-label="Main navigation">
        @foreach ($navigationItems as $item)
            <x-navigation-link
                :route="$item['route']"
                :label="$item['label']"
                :description="$item['description']"
                :icon="$item['icon']"
            />
        @endforeach
    </nav>

    <div class="mt-3 flex items-center gap-2">
        <div class="flex min-w-0 flex-1 items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/80 p-3 dark:border-emerald-900/60 dark:bg-emerald-950/50">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-200 font-bold text-emerald-800 dark:bg-emerald-800 dark:text-emerald-100">JJ</span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold text-slate-800 dark:text-slate-100">Jeric James</span>
                <span class="block truncate text-xs text-slate-500 dark:text-slate-400">Household admin</span>
            </span>
        </div>

        <button
            type="button"
            data-theme-toggle
            class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl border border-emerald-100 bg-white/80 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-100 dark:border-white/10 dark:bg-white/5 dark:text-amber-300 dark:hover:bg-white/10 dark:focus:ring-emerald-900"
            aria-label="Switch color theme"
            aria-pressed="false"
        >
            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</aside>

<header class="sticky top-3 z-30 mx-3 mt-3 flex items-center justify-between rounded-2xl border border-white/80 bg-white/75 px-4 py-3 shadow-lg shadow-emerald-900/5 backdrop-blur-xl transition-colors dark:border-white/10 dark:bg-slate-950/75 xl:hidden">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500 text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>
            <span class="block text-sm font-bold text-slate-900 dark:text-white">FamilyFlow</span>
            <span class="block text-xs text-emerald-700 dark:text-emerald-400">Household manager</span>
        </span>
    </a>

    <div class="flex items-center gap-2">
        <button
            type="button"
            data-theme-toggle
            class="grid h-10 w-10 place-items-center rounded-xl border border-emerald-100 bg-white text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-amber-300"
            aria-label="Switch color theme"
            aria-pressed="false"
        >
            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41" stroke-linecap="round"/>
            </svg>
        </button>

        <details class="group relative">
            <summary class="grid h-10 w-10 cursor-pointer list-none place-items-center rounded-xl border border-emerald-100 bg-white text-slate-600 marker:hidden dark:border-white/10 dark:bg-white/5 dark:text-slate-200" aria-label="Open navigation">
                <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                </svg>
                <svg class="hidden h-5 w-5 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/>
                </svg>
            </summary>

            <nav class="absolute right-0 top-12 flex max-h-[75vh] w-72 flex-col gap-1 overflow-y-auto rounded-2xl border border-white bg-white/95 p-2 shadow-2xl backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/95" aria-label="Mobile navigation">
                @foreach ($navigationItems as $item)
                    <x-navigation-link
                        :route="$item['route']"
                        :label="$item['label']"
                        :description="$item['description']"
                        :icon="$item['icon']"
                    />
                @endforeach
            </nav>
        </details>
    </div>
</header>

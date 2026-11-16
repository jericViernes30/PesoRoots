@extends('layouts.app')

@section('title', 'Income Management')

@section('content')
    <x-page-header
        eyebrow="Income Management"
        title="Understand every income source"
        description="Organize salaries, business earnings, allowances, bonuses, and other household income."
    >
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 px-5 py-3 text-right backdrop-blur-xl dark:border-emerald-900 dark:bg-emerald-950/50">
            <span class="block text-xs font-medium text-emerald-700 dark:text-emerald-400">This month</span>
            <span class="block text-xl font-bold text-emerald-900 dark:text-emerald-100">₱0.00</span>
        </div>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-3" aria-label="Income summary">
        @foreach ([
            ['label' => 'Regular income', 'value' => '₱0.00', 'description' => 'Salary and recurring pay'],
            ['label' => 'Variable income', 'value' => '₱0.00', 'description' => 'Bonuses and commissions'],
            ['label' => 'Other income', 'value' => '₱0.00', 'description' => 'Business and side work'],
        ] as $summary)
            <article class="rounded-[1.75rem] border border-white/90 bg-white/65 p-5 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $summary['label'] }}</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['value'] }}</p>
                <p class="mt-3 text-xs text-slate-400 dark:text-slate-500">{{ $summary['description'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
        <section class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
                <h2 class="font-bold text-slate-900 dark:text-white">Income sources</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">A breakdown of who earns what in your household</p>
            </div>
            <div class="grid min-h-80 place-items-center p-8 text-center">
                <div>
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 6.5h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2h12"/>
                            <path d="M16 13h6v4h-6a2 2 0 0 1 0-4Z"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">No income records yet</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">Add household members first so income can be assigned to the right person.</p>
                    <a href="{{ route('family-members.index') }}" class="mt-5 inline-flex rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white">Manage family members</a>
                </div>
            </div>
        </section>

        <aside class="rounded-[2rem] border border-white/90 bg-white/65 p-6 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <h2 class="font-bold text-slate-900 dark:text-white">Income categories</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Suggested ways to organize earnings</p>
            <div class="mt-5 flex flex-col gap-3">
                @foreach (['Salary or wages', 'Business income', 'Freelance work', 'Allowance', 'Bonus or commission', 'Other income'] as $category)
                    <div class="flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-3 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $category }}</span>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
@endsection

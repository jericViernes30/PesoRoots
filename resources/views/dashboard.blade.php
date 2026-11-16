@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-page-header
        eyebrow="Dashboard"
        title="Your household at a glance"
        description="Review your family's finances, track progress, and jump into the areas that need attention."
    >
        <a href="{{ route('family-members.index') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5 dark:shadow-emerald-950">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
            </svg>
            Add family member
        </a>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Financial summary">
        @foreach ([
            ['label' => 'Monthly income', 'value' => '₱0.00', 'detail' => 'No income added yet', 'iconClass' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'],
            ['label' => 'Monthly expenses', 'value' => '₱0.00', 'detail' => 'No expenses recorded', 'iconClass' => 'bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-400'],
            ['label' => 'Total savings', 'value' => '₱0.00', 'detail' => 'Start your first goal', 'iconClass' => 'bg-teal-100 text-teal-600 dark:bg-teal-950 dark:text-teal-400'],
            ['label' => 'Outstanding debt', 'value' => '₱0.00', 'detail' => 'No active balances', 'iconClass' => 'bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-400'],
        ] as $metric)
            <article class="rounded-[1.75rem] border border-white/90 bg-white/65 p-5 shadow-lg shadow-emerald-900/5 backdrop-blur-xl transition hover:-translate-y-1 dark:border-white/10 dark:bg-slate-950/55 dark:shadow-black/20">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $metric['value'] }}</p>
                    </div>
                    <span class="grid h-10 w-10 place-items-center rounded-xl {{ $metric['iconClass'] }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M5 12h14M12 5v14" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-slate-400 dark:text-slate-500">{{ $metric['detail'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
        <section class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <div class="flex items-center justify-between border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
                <div>
                    <h2 class="font-bold text-slate-900 dark:text-white">Financial activity</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Income and expenses for this month</p>
                </div>
                <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400">View reports</a>
            </div>

            <div class="grid min-h-72 place-items-center p-8 text-center">
                <div>
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M4 19V9M10 19V5M16 19v-7M22 19V2" stroke-linecap="round"/>
                            <path d="M2 19h20" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">Your chart will appear here</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">Add income and expenses to start seeing your monthly cash flow.</p>
                    <div class="mt-5 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('income.index') }}" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white">Add income</a>
                        <a href="{{ route('expenses.index') }}" class="rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 dark:border-emerald-800 dark:bg-white/5 dark:text-emerald-300">Add expense</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/90 bg-white/65 p-6 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <h2 class="font-bold text-slate-900 dark:text-white">Quick access</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Common household tasks</p>

            <div class="mt-5 flex flex-col gap-3">
                <a href="{{ route('family-members.index') }}" class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 transition hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/40">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800 dark:text-slate-100">Family members</span>
                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">Add household profiles</span>
                    </span>
                    <span class="text-emerald-600 dark:text-emerald-400">→</span>
                </a>
                <a href="{{ route('savings.index') }}" class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 transition hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/40">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800 dark:text-slate-100">Savings goals</span>
                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">Plan for the future</span>
                    </span>
                    <span class="text-emerald-600 dark:text-emerald-400">→</span>
                </a>
                <a href="{{ route('debts.index') }}" class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 transition hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/40">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800 dark:text-slate-100">Debts and loans</span>
                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">Track repayment progress</span>
                    </span>
                    <span class="text-emerald-600 dark:text-emerald-400">→</span>
                </a>
            </div>
        </section>
    </div>
@endsection

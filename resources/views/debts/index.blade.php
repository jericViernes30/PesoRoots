@extends('layouts.app')

@section('title', 'Debts and Loans')

@section('content')
    <x-page-header
        eyebrow="Debts and Loans"
        title="Make every repayment count"
        description="Track borrowed money, due dates, interest, and outstanding balances without losing sight of the bigger picture."
    >
        <div class="rounded-2xl border border-violet-200 bg-violet-50/80 px-5 py-3 text-right backdrop-blur-xl dark:border-violet-900 dark:bg-violet-950/40">
            <span class="block text-xs font-medium text-violet-700 dark:text-violet-400">Outstanding balance</span>
            <span class="block text-xl font-bold text-violet-900 dark:text-violet-100">₱0.00</span>
        </div>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-3" aria-label="Debt summary">
        @foreach ([
            ['label' => 'Active accounts', 'value' => '0', 'description' => 'Loans and borrowed funds'],
            ['label' => 'Due this month', 'value' => '₱0.00', 'description' => 'Upcoming repayments'],
            ['label' => 'Paid this year', 'value' => '₱0.00', 'description' => 'Principal and interest'],
        ] as $summary)
            <article class="rounded-[1.75rem] border border-white/90 bg-white/65 p-5 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $summary['label'] }}</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['value'] }}</p>
                <p class="mt-3 text-xs text-slate-400 dark:text-slate-500">{{ $summary['description'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
        <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
            <h2 class="font-bold text-slate-900 dark:text-white">Active debts and loans</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Balances and upcoming payment schedules</p>
        </div>

        <div class="grid min-h-80 place-items-center p-8 text-center">
            <div>
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="M3 10h18M7 15h4" stroke-linecap="round"/>
                    </svg>
                </span>
                <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">You have no active balances</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500 dark:text-slate-400">When a household loan or borrowed amount is recorded, its balance and repayment progress will appear here.</p>
            </div>
        </div>
    </section>

    <section class="mt-6 rounded-[2rem] border border-emerald-200 bg-gradient-to-r from-emerald-50/90 to-teal-50/70 p-6 dark:border-emerald-900 dark:from-emerald-950/50 dark:to-teal-950/30">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">Debt health reminder</h2>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">Compare monthly repayments against household income before taking on another obligation.</p>
            </div>
            <a href="{{ route('income.index') }}" class="shrink-0 rounded-xl bg-emerald-500 px-4 py-2.5 text-center text-sm font-semibold text-white">Review income</a>
        </div>
    </section>
@endsection

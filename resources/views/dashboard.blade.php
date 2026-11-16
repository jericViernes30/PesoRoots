@extends('layouts.app')

@section('title', 'Dashboard')

@php
    // Temporary demo data for screenshots — replace with live aggregates later.
    $monthlyIncome = 89_000;
    $monthlyExpenses = 65_378;
    $totalSavings = 23_622;
    $outstandingDebt = 0;
    $chartMax = max($monthlyIncome, $monthlyExpenses, $totalSavings, 1);
    $formatPeso = fn (int|float $amount): string => '₱'.number_format($amount);
@endphp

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
            ['label' => 'Monthly income', 'value' => $formatPeso($monthlyIncome), 'detail' => 'Household earnings this month', 'iconClass' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'],
            ['label' => 'Monthly expenses', 'value' => $formatPeso($monthlyExpenses), 'detail' => 'Tracked spending this month', 'iconClass' => 'bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-400'],
            ['label' => 'Total savings', 'value' => $formatPeso($totalSavings), 'detail' => 'Net retained this month', 'iconClass' => 'bg-teal-100 text-teal-600 dark:bg-teal-950 dark:text-teal-400'],
            ['label' => 'Outstanding debt', 'value' => $formatPeso($outstandingDebt), 'detail' => 'No active balances', 'iconClass' => 'bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-400'],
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

            <div class="p-6 sm:p-8">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Net this month</p>
                        <p class="mt-1 text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $formatPeso($totalSavings) }}</p>
                    </div>
                    <div class="flex flex-wrap gap-4 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Income</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>Expenses</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-teal-500"></span>Savings</span>
                    </div>
                </div>

                <figure class="relative mx-auto w-full max-w-xl" role="img" aria-label="Bar chart comparing monthly income, expenses, and savings">
                    <div class="flex justify-center gap-6 border-b border-emerald-100/80 pb-6 sm:gap-10 dark:border-white/10">
                        @foreach ([
                            ['label' => 'Income', 'amount' => $monthlyIncome, 'barClass' => 'bg-gradient-to-t from-emerald-600 to-emerald-400'],
                            ['label' => 'Expenses', 'amount' => $monthlyExpenses, 'barClass' => 'bg-gradient-to-t from-amber-500 to-amber-300'],
                            ['label' => 'Savings', 'amount' => $totalSavings, 'barClass' => 'bg-gradient-to-t from-teal-600 to-teal-400'],
                        ] as $bar)
                            @php
                                $heightPercent = max((int) round(($bar['amount'] / $chartMax) * 100), 12);
                            @endphp
                            <div class="flex min-w-[4.5rem] flex-1 flex-col items-center gap-3 sm:min-w-[5.5rem]">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $formatPeso($bar['amount']) }}</span>
                                <div class="flex h-44 w-full max-w-[4.5rem] items-end justify-center">
                                    <div class="w-full rounded-t-xl shadow-sm {{ $bar['barClass'] }}" style="height: {{ $heightPercent }}%;"></div>
                                </div>
                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $bar['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </figure>

                <p class="mt-6 text-center text-xs text-slate-400 dark:text-slate-500">Sample data for demonstration · {{ now()->format('F Y') }}</p>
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

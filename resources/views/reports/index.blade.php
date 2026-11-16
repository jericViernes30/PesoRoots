@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <x-page-header
        eyebrow="Reports"
        title="See the full financial picture"
        description="Bring household income, spending, savings, and debt together for clearer decisions."
    >
        <label class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/60 px-4 py-3 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-white/5">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Report period</span>
            <select class="bg-transparent text-sm font-bold text-slate-800 outline-none dark:text-slate-100" aria-label="Report period">
                <option>This month</option>
                <option>Last 3 months</option>
                <option>This year</option>
            </select>
        </label>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Report summary">
        @foreach ([
            ['label' => 'Total income', 'value' => '₱0.00', 'change' => 'No previous data'],
            ['label' => 'Total expenses', 'value' => '₱0.00', 'change' => 'No previous data'],
            ['label' => 'Net balance', 'value' => '₱0.00', 'change' => 'Income minus expenses'],
            ['label' => 'Savings rate', 'value' => '0%', 'change' => 'Savings divided by income'],
        ] as $metric)
            <article class="rounded-[1.75rem] border border-white/90 bg-white/65 p-5 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $metric['value'] }}</p>
                <p class="mt-3 text-xs text-slate-400 dark:text-slate-500">{{ $metric['change'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
                <h2 class="font-bold text-slate-900 dark:text-white">Income vs. expenses</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Monthly cash-flow comparison</p>
            </div>
            <div class="grid min-h-72 place-items-center p-8 text-center">
                <div>
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 19V9M10 19V5M16 19v-7M22 19V2M2 19h20" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">Not enough data for a chart</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Financial trends will appear after records are added.</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
            <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
                <h2 class="font-bold text-slate-900 dark:text-white">Spending distribution</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Expenses grouped by category</p>
            </div>
            <div class="grid min-h-72 place-items-center p-8 text-center">
                <div>
                    <div class="mx-auto grid h-32 w-32 place-items-center rounded-full border-[14px] border-emerald-100 dark:border-emerald-950">
                        <span class="text-sm font-bold text-slate-400 dark:text-slate-500">0%</span>
                    </div>
                    <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">No spending categories yet</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Category percentages will update automatically.</p>
                </div>
            </div>
        </section>
    </div>

    <section class="mt-6 rounded-[2rem] border border-white/90 bg-white/65 p-6 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
        <h2 class="font-bold text-slate-900 dark:text-white">Build your report</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Complete these areas to unlock meaningful household insights.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            <a href="{{ route('income.index') }}" class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-sm font-semibold text-slate-700 hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-slate-200">1. Add income sources →</a>
            <a href="{{ route('expenses.index') }}" class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-sm font-semibold text-slate-700 hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-slate-200">2. Record expenses →</a>
            <a href="{{ route('savings.index') }}" class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-sm font-semibold text-slate-700 hover:border-emerald-300 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-slate-200">3. Set savings goals →</a>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Expense Management')

@section('content')
    <x-page-header
        eyebrow="Expense Management"
        title="Keep spending under control"
        description="Monitor groceries, bills, transport, education, and everyday household costs in one place."
    >
        <div class="rounded-2xl border border-amber-200 bg-amber-50/80 px-5 py-3 text-right backdrop-blur-xl dark:border-amber-900 dark:bg-amber-950/40">
            <span class="block text-xs font-medium text-amber-700 dark:text-amber-400">Spent this month</span>
            <span class="block text-xl font-bold text-amber-900 dark:text-amber-100">₱0.00</span>
        </div>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Expense categories">
        @foreach ([
            ['label' => 'Essentials', 'description' => 'Food, housing, utilities', 'class' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'],
            ['label' => 'Transport', 'description' => 'Fuel, fares, maintenance', 'class' => 'bg-sky-100 text-sky-700 dark:bg-sky-950 dark:text-sky-300'],
            ['label' => 'Education', 'description' => 'Tuition and school needs', 'class' => 'bg-violet-100 text-violet-700 dark:bg-violet-950 dark:text-violet-300'],
            ['label' => 'Lifestyle', 'description' => 'Shopping and leisure', 'class' => 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300'],
        ] as $category)
            <article class="rounded-[1.75rem] border border-white/90 bg-white/65 p-5 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
                <span class="inline-flex rounded-xl px-3 py-1.5 text-xs font-bold {{ $category['class'] }}">{{ $category['label'] }}</span>
                <p class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">₱0.00</p>
                <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">{{ $category['description'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
        <div class="flex flex-col gap-3 border-b border-emerald-100/80 px-6 py-5 dark:border-white/10 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">Recent expenses</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Your latest household transactions</p>
            </div>
            <div class="flex gap-2">
                <span class="rounded-xl border border-emerald-100 bg-white px-3 py-2 text-xs font-semibold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400">This month</span>
                <a href="{{ route('reports.index') }}" class="rounded-xl bg-emerald-500 px-3 py-2 text-xs font-semibold text-white">View report</a>
            </div>
        </div>

        <div class="grid min-h-80 place-items-center p-8 text-center">
            <div>
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2Z" stroke-linejoin="round"/>
                        <path d="M9 7h6M9 11h6M9 15h3" stroke-linecap="round"/>
                    </svg>
                </span>
                <h3 class="mt-4 font-bold text-slate-800 dark:text-slate-100">No expenses recorded</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500 dark:text-slate-400">Transactions will appear here once expense recording is connected to your household data.</p>
            </div>
        </div>
    </section>
@endsection

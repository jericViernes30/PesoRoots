@extends('layouts.app')

@section('title', 'Savings')

@section('content')
    <x-page-header
        eyebrow="Savings"
        title="Turn plans into progress"
        description="Build emergency funds, set family goals, and keep every contribution visible."
    >
        <div class="rounded-2xl border border-teal-200 bg-teal-50/80 px-5 py-3 text-right backdrop-blur-xl dark:border-teal-900 dark:bg-teal-950/40">
            <span class="block text-xs font-medium text-teal-700 dark:text-teal-400">Total saved</span>
            <span class="block text-xl font-bold text-teal-900 dark:text-teal-100">₱0.00</span>
        </div>
    </x-page-header>

    <section class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
        <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
            <h2 class="font-bold text-slate-900 dark:text-white">Savings goals</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Track progress toward the things that matter most</p>
        </div>

        <div class="grid gap-5 p-6 md:grid-cols-3">
            @foreach ([
                ['name' => 'Emergency fund', 'description' => 'Prepare for unexpected household needs', 'target' => 'Recommended: 3–6 months'],
                ['name' => 'Education fund', 'description' => 'Plan ahead for tuition and school costs', 'target' => 'Set your own target'],
                ['name' => 'Family goal', 'description' => 'Save for travel, a home, or a major purchase', 'target' => 'Create a custom goal'],
            ] as $goal)
                <article class="rounded-[1.5rem] border border-emerald-100 bg-gradient-to-b from-emerald-50/80 to-white/60 p-5 dark:border-emerald-900/60 dark:from-emerald-950/40 dark:to-white/[0.02]">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-500 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M19 5c-3.5 0-5.8 1.4-7 4-1.2-2.6-3.5-4-7-4v4c0 4.4 2.4 7 7 7 4.6 0 7-2.6 7-7V5Z"/>
                            <path d="M12 9v11"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-slate-900 dark:text-white">{{ $goal['name'] }}</h3>
                    <p class="mt-2 min-h-10 text-sm leading-5 text-slate-500 dark:text-slate-400">{{ $goal['description'] }}</p>
                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950">
                        <div class="h-full w-0 rounded-full bg-emerald-500"></div>
                    </div>
                    <p class="mt-3 text-xs font-medium text-emerald-700 dark:text-emerald-400">{{ $goal['target'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <section class="rounded-[2rem] border border-white/90 bg-white/65 p-6 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
            <h2 class="font-bold text-slate-900 dark:text-white">Monthly contribution</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">No contributions have been recorded yet.</p>
            <div class="mt-5 flex items-end justify-between rounded-2xl bg-emerald-50 p-5 dark:bg-emerald-950/40">
                <span>
                    <span class="block text-xs text-slate-500 dark:text-slate-400">Current month</span>
                    <span class="mt-1 block text-2xl font-bold text-slate-900 dark:text-white">₱0.00</span>
                </span>
                <span class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">0% of goal</span>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/90 bg-white/65 p-6 shadow-lg shadow-emerald-900/5 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/55">
            <h2 class="font-bold text-slate-900 dark:text-white">Savings tip</h2>
            <p class="mt-4 text-sm leading-6 text-slate-500 dark:text-slate-400">Start with a realistic automatic contribution. Even a small amount saved consistently creates a stronger financial buffer over time.</p>
            <a href="{{ route('income.index') }}" class="mt-5 inline-flex text-sm font-semibold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400">Review household income →</a>
        </section>
    </div>
@endsection

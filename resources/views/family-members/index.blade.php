@extends('layouts.app')

@section('title', 'Family Members')

@php
    $inputClass = 'w-full rounded-2xl border border-emerald-100 bg-white/80 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100 dark:border-white/10 dark:bg-white/5 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-600 dark:focus:bg-white/10 dark:focus:ring-emerald-950';
    $labelClass = 'flex items-center gap-1.5 text-sm font-semibold text-slate-700 dark:text-slate-200';
    $errorClass = 'text-xs font-medium text-rose-500';
@endphp

@section('content')
    <x-page-header
        eyebrow="Family Members"
        title="Add a family member"
        description="Keep your household profile organized by adding personal and employment details."
    >
        <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/60 px-4 py-3 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-white/5">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 2v20M2 12h20" stroke-linecap="round"/>
                </svg>
            </span>
            <span>
                <span class="block text-xs text-slate-400">Household size</span>
                <span class="block text-sm font-bold text-slate-800 dark:text-slate-100">{{ $familyMembers->total() }} registered {{ Str::plural('member', $familyMembers->total()) }}</span>
            </span>
        </div>
    </x-page-header>

    @if (session('status'))
        <div role="status" class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-5 py-4 text-sm font-semibold text-emerald-800 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-200">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('family-members.store') }}" method="POST" class="overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_30px_90px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55 dark:shadow-black/30">
        @csrf

        <div class="border-b border-emerald-100/80 bg-gradient-to-r from-emerald-50/80 to-white/40 px-6 py-6 dark:border-white/10 dark:from-emerald-950/60 dark:to-transparent sm:px-8">
            <div class="flex items-center gap-4">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-200 dark:shadow-emerald-950">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-lg font-bold text-slate-900 dark:text-white">Personal information</span>
                    <span class="block text-sm text-slate-500 dark:text-slate-400">Basic details about your family member</span>
                </span>
            </div>
        </div>

        <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-3">
            <div class="flex flex-col gap-2">
                <label for="first_name" class="{{ $labelClass }}">First name <span class="text-emerald-500">*</span></label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name" class="{{ $inputClass }}" placeholder="Enter first name">
                @error('first_name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="middle_name" class="{{ $labelClass }}">Middle name <span class="font-normal text-slate-400">(optional)</span></label>
                <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name') }}" autocomplete="additional-name" class="{{ $inputClass }}" placeholder="Enter middle name">
                @error('middle_name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="last_name" class="{{ $labelClass }}">Last name <span class="text-emerald-500">*</span></label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name" class="{{ $inputClass }}" placeholder="Enter last name">
                @error('last_name') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="birthdate" class="{{ $labelClass }}">Birthdate <span class="text-emerald-500">*</span></label>
                <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate') }}" required max="{{ date('Y-m-d') }}" class="{{ $inputClass }}">
                @error('birthdate') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="gender" class="{{ $labelClass }}">Gender <span class="text-emerald-500">*</span></label>
                <select id="gender" name="gender" required class="{{ $inputClass }}">
                    <option value="" disabled @selected(blank(old('gender')))>Select gender</option>
                    <option value="male" @selected(old('gender') === 'male')>Male</option>
                    <option value="female" @selected(old('gender') === 'female')>Female</option>
                    <option value="prefer_not_to_say" @selected(old('gender') === 'prefer_not_to_say')>Prefer not to say</option>
                </select>
                @error('gender') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="relationship" class="{{ $labelClass }}">Relationship <span class="text-emerald-500">*</span></label>
                <select id="relationship" name="relationship" required class="{{ $inputClass }}">
                    <option value="" disabled @selected(blank(old('relationship')))>Select relationship</option>
                    @foreach (['father', 'mother', 'child', 'spouse', 'sibling', 'grandparent', 'guardian', 'other'] as $relationship)
                        <option value="{{ $relationship }}" @selected(old('relationship') === $relationship)>{{ ucfirst($relationship) }}</option>
                    @endforeach
                </select>
                @error('relationship') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2 sm:col-span-2 lg:col-span-3">
                <label for="contact_number" class="{{ $labelClass }}">Contact number <span class="font-normal text-slate-400">(optional)</span></label>
                <input type="tel" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" autocomplete="tel" class="{{ $inputClass }}" placeholder="e.g. 09XX XXX XXXX">
                @error('contact_number') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border-y border-emerald-100/80 bg-gradient-to-r from-teal-50/80 to-white/40 px-6 py-6 dark:border-white/10 dark:from-teal-950/60 dark:to-transparent sm:px-8">
            <div class="flex items-center gap-4">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-teal-500 text-white shadow-lg shadow-teal-200 dark:shadow-teal-950">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="7" width="18" height="13" rx="3"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-lg font-bold text-slate-900 dark:text-white">Employment details</span>
                    <span class="block text-sm text-slate-500 dark:text-slate-400">Occupation, employment type, and income</span>
                </span>
            </div>
        </div>

        <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label for="occupation" class="{{ $labelClass }}">Work / occupation</label>
                <input type="text" id="occupation" name="occupation" value="{{ old('occupation') }}" autocomplete="organization-title" class="{{ $inputClass }}" placeholder="Employee, teacher, freelancer, etc.">
                @error('occupation') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="employment_status" class="{{ $labelClass }}">Employment status <span class="text-emerald-500">*</span></label>
                <select id="employment_status" name="employment_status" required class="{{ $inputClass }}">
                    <option value="" disabled @selected(blank(old('employment_status')))>Select employment status</option>
                    <option value="employed" @selected(old('employment_status') === 'employed')>Employed</option>
                    <option value="self_employed" @selected(old('employment_status') === 'self_employed')>Self-employed</option>
                    <option value="unemployed" @selected(old('employment_status') === 'unemployed')>Unemployed</option>
                    <option value="student" @selected(old('employment_status') === 'student')>Student</option>
                </select>
                @error('employment_status') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="monthly_income" class="{{ $labelClass }}">Monthly income <span class="font-normal text-slate-400">(optional)</span></label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm font-semibold text-emerald-600 dark:text-emerald-400">₱</span>
                    <input type="number" id="monthly_income" name="monthly_income" value="{{ old('monthly_income') }}" min="0" step="0.01" class="{{ $inputClass }} pl-9" placeholder="0.00">
                </div>
                @error('monthly_income') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-emerald-100/80 bg-white/50 px-6 py-5 dark:border-white/10 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-end sm:px-8">
            <button type="reset" class="rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:border-emerald-200 hover:text-emerald-700 dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:border-emerald-700 dark:hover:text-emerald-300">Clear form</button>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5 hover:shadow-xl dark:shadow-emerald-950">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Register family member
            </button>
        </div>
    </form>

    <section class="mt-6 overflow-hidden rounded-[2rem] border border-white/90 bg-white/65 shadow-[0_24px_70px_-35px_rgba(16,89,59,0.3)] backdrop-blur-2xl dark:border-white/10 dark:bg-slate-950/55">
        <div class="border-b border-emerald-100/80 px-6 py-5 dark:border-white/10">
            <h2 class="font-bold text-slate-900 dark:text-white">Registered family members</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">People currently included in this household</p>
        </div>

        <div class="divide-y divide-emerald-100/70 dark:divide-white/10">
            @forelse ($familyMembers as $familyMember)
                <article class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-emerald-100 font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            {{ mb_strtoupper(mb_substr($familyMember->first_name, 0, 1).mb_substr($familyMember->last_name, 0, 1)) }}
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate font-bold text-slate-900 dark:text-white">
                                {{ $familyMember->first_name }} {{ $familyMember->middle_name }} {{ $familyMember->last_name }}
                            </span>
                            <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">
                                {{ ucfirst($familyMember->relationship) }} · {{ $familyMember->birthdate->age }} years old
                            </span>
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                        <span class="rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                            {{ str($familyMember->employment_status)->replace('_', ' ')->title() }}
                        </span>
                        @if ($familyMember->occupation)
                            <span class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-white/5 dark:text-slate-300">{{ $familyMember->occupation }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="px-6 py-10 text-center">
                    <p class="font-semibold text-slate-700 dark:text-slate-200">No family members registered yet.</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Complete the form above to add the first household member.</p>
                </div>
            @endforelse
        </div>

        @if ($familyMembers->hasPages())
            <div class="border-t border-emerald-100/80 px-6 py-4 dark:border-white/10">
                {{ $familyMembers->links() }}
            </div>
        @endif
    </section>
@endsection

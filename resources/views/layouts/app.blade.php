<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">

        <title>@yield('title', 'Dashboard') — {{ config('app.name', 'RootWise') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/rootwise-logo.png') }}">

        <script>
            (() => {
                const storedTheme = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                document.documentElement.classList.toggle('dark', storedTheme === 'dark' || (!storedTheme && prefersDark));
            })();
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-[#f3fbf6] font-sans text-slate-800 antialiased transition-colors duration-300 dark:bg-[#07130e] dark:text-slate-100">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-20 -top-24 h-96 w-96 rounded-full bg-emerald-200/50 blur-3xl dark:bg-emerald-900/25"></div>
            <div class="absolute right-0 top-1/3 h-80 w-80 rounded-full bg-lime-100/70 blur-3xl dark:bg-teal-900/20"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-teal-100/60 blur-3xl dark:bg-emerald-950/40"></div>
        </div>

        @include('partials.navigation')

        <main class="relative min-h-screen px-4 pb-10 pt-6 sm:px-8 xl:ml-[21rem] xl:px-10 xl:py-10">
            <div class="mx-auto max-w-6xl">
                @yield('content')
            </div>
        </main>

        @stack('scripts')
    </body>
</html>

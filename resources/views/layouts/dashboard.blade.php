<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'EasyColoc')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-20 left-1/2 h-64 w-[44rem] -translate-x-1/2 rounded-full bg-gradient-to-r from-sky-200/40 via-emerald-200/30 to-amber-200/30 blur-3xl dark:from-sky-500/10 dark:via-emerald-500/10 dark:to-amber-500/10"></div>
            <div class="absolute bottom-0 right-0 h-48 w-48 rounded-full bg-sky-100/60 blur-3xl dark:bg-sky-500/10"></div>
        </div>

        <div id="mobile-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

        @php
            $pageTitle = trim($__env->yieldContent('page-title'));
            $pageTitle = $pageTitle !== '' ? $pageTitle : 'Dashboard';
            $pageSubtitle = trim($__env->yieldContent('page-subtitle'));
        @endphp

        <div class="flex min-h-screen">
            <x-sidebar />

            <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
                <x-navbar :title="$pageTitle" :subtitle="$pageSubtitle" />

                <main class="flex-1 px-4 py-6 lg:px-10 lg:py-8">
                    @if (session('success'))
                        <x-ui-alert type="success" title="Success">
                            {{ session('success') }}
                        </x-ui-alert>
                    @endif

                    @if (session('error'))
                        <x-ui-alert type="error" title="Something went wrong">
                            {{ session('error') }}
                        </x-ui-alert>
                    @endif

                    @if ($errors->any())
                        <x-ui-alert type="warning" title="Please review the form">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-ui-alert>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        @stack('modals')
        @stack('scripts')
    </body>
</html>

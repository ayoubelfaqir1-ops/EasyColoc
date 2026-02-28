@props([
    'title' => 'Dashboard',
    'subtitle' => '',
])

@php
    $user = auth()->user();
    $role = $user && method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : null;
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200/60 bg-white/90 backdrop-blur-xl shadow-sm transition-all duration-200 dark:border-slate-800/60 dark:bg-slate-900/90">
    <div class="flex h-16 items-center gap-4 px-4 lg:px-8">
        <button id="mobile-menu-button" class="inline-flex items-center justify-center rounded-lg border border-slate-200/60 bg-white/90 p-2 text-slate-600 shadow-sm backdrop-blur-sm transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md hover:scale-105 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-800 lg:hidden">
            <span class="sr-only">Open menu</span>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="min-w-0 flex-1">
            <h1 class="truncate text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $title }}</h1>
            @if (!empty($subtitle))
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="hidden md:block">
            <label class="relative block w-72">
                <span class="sr-only">Search</span>
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" />
                    </svg>
                </span>
                <input type="search" placeholder="Search anything..." class="w-full rounded-lg border border-slate-200/60 bg-white/90 px-4 py-2 pl-10 pr-4 text-sm text-slate-700 shadow-sm backdrop-blur-sm transition-all duration-200 focus:border-sky-500/60 focus:bg-white focus:shadow-md focus:ring-2 focus:ring-sky-500/20 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-sky-400/60 dark:focus:bg-slate-900 dark:focus:ring-sky-400/20">
            </label>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" data-notification class="relative inline-flex items-center justify-center rounded-lg border border-slate-200/60 bg-white/90 p-2 text-slate-600 shadow-sm backdrop-blur-sm transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md hover:scale-105 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                <span class="sr-only">Notifications</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 18.75a2.25 2.25 0 0 1-4.5 0m8.25-6.75v-1.5a6.75 6.75 0 1 0-13.5 0v1.5L3 16.5h18l-3-3.75Z" />
                </svg>
                <span class="notification-badge absolute -top-1 -right-1 h-4 w-4 rounded-full bg-rose-500 text-[10px] font-semibold text-white">3</span>
            </button>

            <button id="theme-toggle" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200/60 bg-white/90 p-2 text-slate-600 shadow-sm backdrop-blur-sm transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md hover:scale-105 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                <span class="sr-only">Toggle theme</span>
                <svg data-theme-icon="sun" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.5 12H3M21 12h-1.5M6.343 6.343l-1.06-1.06M18.717 18.717l-1.06-1.06M6.343 17.657l-1.06 1.06M18.717 5.283l-1.06 1.06M12 7.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9Z" />
                </svg>
                <svg data-theme-icon="moon" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z" />
                </svg>
            </button>

            <details class="relative">
                <summary class="list-none">
                    <div class="flex items-center gap-2 rounded-full border border-slate-200/60 bg-white/90 p-1.5 text-slate-700 shadow-sm backdrop-blur-sm transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-100 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                        @if ($user)
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-7 w-7 rounded-full object-cover">
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600">EC</span>
                        @endif
                        <span class="hidden text-sm font-medium sm:inline">{{ $user?->name ?? 'Guest' }}</span>
                    </div>
                </summary>
                <div class="absolute right-0 mt-3 w-56 rounded-xl border border-slate-200/60 bg-white/95 p-2 text-sm shadow-xl backdrop-blur-xl transition-all duration-200 dark:border-slate-800/60 dark:bg-slate-900/95">
                    <div class="px-3 py-2">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Signed in as</p>
                        <p class="truncate font-medium text-slate-800 dark:text-slate-100">{{ $user?->email ?? 'guest@example.com' }}</p>
                        @if ($role)
                            <span class="mt-2 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-200">{{ ucfirst($role) }}</span>
                        @endif
                    </div>
                    <div class="my-2 border-t border-slate-100 dark:border-slate-800"></div>
                    <a href="{{ route('profile.show') }}" class="block rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">Profile</a>
                    <a href="{{ route('profile.settings') }}" class="block rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">Settings</a>
                    <div class="my-2 border-t border-slate-100 dark:border-slate-800"></div>
                    @if ($user)
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-rose-600 transition hover:bg-rose-50 dark:hover:bg-rose-500/10">
                                Sign out
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M18 12H9m0 0 2.25-2.25M9 12l2.25 2.25" />
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </details>
        </div>
    </div>
</header>

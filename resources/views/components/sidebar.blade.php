@php
    $user = auth()->user();
    $isAdmin = $user && method_exists($user, 'hasRole') && $user->hasRole('admin');
@endphp

<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200/80 bg-white/95 backdrop-blur-xl transition-all duration-300 ease-in-out dark:border-slate-800/80 dark:bg-slate-900/95 lg:translate-x-0 lg:shadow-xl">
    <div class="flex h-16 items-center gap-3 px-6 border-b border-slate-200/50 dark:border-slate-800/50">
        <a href="{{ route('easyc.dashboard') }}" class="group flex items-center gap-3 text-lg font-semibold text-slate-900 dark:text-slate-100 transition-all duration-200 hover:scale-105">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-emerald-500 text-sm font-bold text-white shadow-lg transition-all duration-300 group-hover:shadow-xl group-hover:from-sky-600 group-hover:to-emerald-600">EC</span>
            <span class="transition-colors duration-200 group-hover:text-sky-600 dark:group-hover:text-sky-400">EasyColoc</span>
        </a>
    </div>

    <nav class="flex-1 space-y-6 px-3 pb-6">
        <div class="space-y-1">
            <p class="px-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Main</p>

            @php $isActive = request()->routeIs('easyc.dashboard', 'dashboard', 'home'); @endphp
            <a href="{{ route('easyc.dashboard') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 11.25 12 4.5l9 6.75M5.25 10.5V19.5a.75.75 0 0 0 .75.75h4.5V15a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v5.25h4.5a.75.75 0 0 0 .75-.75V10.5" />
                </svg>
                Dashboard
            </a>

            
            @php $isActive = request()->routeIs('colocations.*'); @endphp
            <a href="{{ route('colocations.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M4.5 7.5v10.125c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V7.5M9 12h6" />
                </svg>
                Colocations
            </a>

            @php $isActive = request()->routeIs('expenses.*'); @endphp
            <a href="{{ route('expenses.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4.5h12M6 9h12M6 13.5h12M6 18h12" />
                </svg>
                Expenses
            </a>

            @php $isActive = request()->routeIs('payments.*'); @endphp
            <a href="{{ route('payments.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.5h19.5M3.75 6v12a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V6" />
                </svg>
                Payments
            </a>

            @php $isActive = request()->routeIs('balances.*'); @endphp
            <a href="{{ route('balances.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5M3.75 6h16.5M3.75 18h16.5" />
                </svg>
                Balances
            </a>

            @hasrole('admin')

            <p class="px-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Admin</p>

            @php $isActive = request()->routeIs('admin.users.*'); @endphp
            <a href="{{ route('admin.users.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4.5 18.75a6.75 6.75 0 0 1 13.5 0M20.25 8.25a2.25 2.25 0 1 1-4.5 0M19.5 18.75a4.5 4.5 0 0 0-3.75-4.424" />
                </svg>
                Users
            </a>

            @php $isActive = request()->routeIs('admin.colocations.*'); @endphp
            <a href="{{ route('admin.colocations.index') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M6 21V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v15M9 21v-4.5a1.5 1.5 0 0 1 1.5-1.5h3a1.5 1.5 0 0 1 1.5 1.5V21M9 9h.01M12 9h.01M15 9h.01M9 12h.01M12 12h.01M15 12h.01" />
                </svg>
                Colocations
            </a>
            @endhasrole
        </div>

        <div class="space-y-1">
            <p class="px-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Account</p>

            @php $isActive = request()->routeIs('profile.show'); @endphp
            <a href="{{ route('profile.show') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
                Profile
            </a>

            @php $isActive = request()->routeIs('profile.settings'); @endphp
            <a href="{{ route('profile.settings') }}" class="nav-link group gap-3 {{ $isActive ? 'active dark:bg-slate-800 dark:text-slate-100' : 'dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                <svg class="h-5 w-5 text-slate-400 transition group-hover:text-slate-700 dark:group-hover:text-slate-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M3.75 6h3M10.5 12h9.75M3.75 12h3M10.5 18h9.75M3.75 18h3" />
                </svg>
                Settings
            </a>
        </div>
    </nav>

    <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-800">
        @if ($user)
            <div class="flex items-center gap-3">
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full border border-slate-200 object-cover dark:border-slate-700">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                </div>
            </div>
        @endif
    </div>
</aside>

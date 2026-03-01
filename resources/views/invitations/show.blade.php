@extends('layouts.guest')

@section('title', 'Invitation | EasyColoc')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900">
    <div class="min-h-screen flex items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
        <!-- Main Container -->
        <div class="w-full max-w-4xl">
            <!-- Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden">
                <!-- Header Section -->
                <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-12">
                    <!-- Decorative Elements -->
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full blur-3xl transform translate-x-16 -translate-y-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full blur-2xl transform -translate-x-12 translate-y-12"></div>
                    
                    <div class="relative z-10 text-center">
                        <!-- Icon -->
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        
                        <!-- Title -->
                        <h1 class="text-3xl font-bold text-white mb-2">You're Invited!</h1>
                        <p class="text-indigo-100 text-lg">Join {{ $colocation->name }} and start managing expenses together</p>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="p-8">
                    <!-- Invitation Details -->
                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-xl p-6 mb-8">
                        <div class="flex items-center gap-6 mb-6">
                            <!-- Colocation Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                                    <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Colocation Info -->
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $colocation->name }}</h2>
                                <p class="text-gray-600 dark:text-gray-400">Shared living space • {{ $colocation->users->count() }} members</p>
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Inviter Info -->
                            <div class="flex items-center gap-3 p-4 bg-white/50 dark:bg-slate-700/30 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Invited by</p>
                                    <p class="text-gray-600 dark:text-gray-400">{{ $inviter->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-500">{{ $inviter->email }}</p>
                                </div>
                            </div>

                            <!-- Recipient Info -->
                            <div class="flex items-center gap-3 p-4 bg-white/50 dark:bg-slate-700/30 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Invitation sent to</p>
                                    <p class="text-gray-600 dark:text-gray-400">{{ $invitation->email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Features Section -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-6">What you'll get:</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Track Expenses -->
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Track Expenses</h4>
                                <p class="text-gray-600 dark:text-gray-400">Split bills and track shared costs with ease</p>
                            </div>

                            <!-- Manage Roommates -->
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Manage Roommates</h4>
                                <p class="text-gray-600 dark:text-gray-400">Organize your shared living space</p>
                            </div>

                            <!-- View Analytics -->
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-100 dark:bg-amber-900/30 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">View Analytics</h4>
                                <p class="text-gray-600 dark:text-gray-400">Track spending patterns and insights</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-4">
                        @if(auth()->check())
                            <!-- Logged in user -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Accept Button -->
                                <form method="POST" action="{{ route('invitations.accept', [$colocation->id, $invitation->token]) }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Accept Invitation
                                    </button>
                                </form>

                                <!-- Reject Button -->
                                <form method="POST" action="{{ route('invitations.reject', [$colocation->id, $invitation->token]) }}" class="w-full" onsubmit="return confirm('Are you sure you want to decline this invitation?')">
                                    @csrf
                                    <button type="submit" class="w-full border-2 border-red-300 text-red-600 py-4 px-6 rounded-xl font-semibold hover:bg-red-50 transition-all duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Decline Invitation
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Not logged in -->
                            <div class="space-y-4">
                                <!-- Sign In Button -->
                                <a href="{{ route('login') }}?redirect={{ request()->fullUrl() }}" class="block w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 text-center">
                                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h11m-1 0h1"></path>
                                    </svg>
                                    Sign In to Accept
                                </a>
                                
                                <!-- Register Button -->
                                <a href="{{ route('register') }}?redirect={{ request()->fullUrl() }}" class="block w-full border-2 border-indigo-300 text-indigo-600 py-4 px-6 rounded-xl font-semibold hover:bg-indigo-50 transition-all duration-200 text-center">
                                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0 3h.01M12 9h.01M15 17H6m0 0h9"></path>
                                    </svg>
                                    Create Account
                                </a>

                                <!-- Divider -->
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-2 bg-white dark:bg-slate-800 text-gray-500">or</span>
                                    </div>
                                </div>

                                <!-- Quick Decline -->
                                <form method="POST" action="{{ route('invitations.reject', [$colocation->id, $invitation->token]) }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 py-3 text-sm transition-colors">
                                        No thanks, I'll decline
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

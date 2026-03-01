@extends('layouts.guest')

@section('title', 'Invitation Error | EasyColoc')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-rose-50 via-red-50 to-orange-50 dark:from-slate-900 dark:via-rose-900/20 dark:to-red-900/20 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-rose-300/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-red-300/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-orange-300/10 rounded-full blur-3xl animate-pulse delay-500"></div>
    </div>

    <div class="relative w-full max-w-lg">
        <!-- Error Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-rose-600 to-red-600 px-8 py-6 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        @if($type === 'warning')
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        @else
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        @endif
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">
                    @if($type === 'warning')
                        Oops!
                    @else
                        Invitation Failed
                    @endif
                </h1>
                <p class="text-rose-100">
                    @if($type === 'warning')
                        There's an issue with this invitation
                    @else
                        We couldn't process this invitation
                    @endif
                </p>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-6">
                <!-- Error Message -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 @if($type === 'warning') bg-amber-100 dark:bg-amber-900/30 @else bg-rose-100 dark:bg-rose-900/30 @endif rounded-full mb-4">
                        @if($type === 'warning')
                            <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        @else
                            <svg class="w-8 h-8 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        @endif
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-2">
                        {{ $message }}
                    </h2>
                </div>

                <!-- Possible Reasons -->
                <div class="bg-gradient-to-r from-rose-50 to-red-50 dark:from-rose-900/20 dark:to-red-900/20 rounded-2xl p-6 border border-rose-200/60 dark:border-rose-800/60">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">This might be because:</h3>
                    <ul class="space-y-2 text-slate-600 dark:text-slate-400">
                        @if($type === 'warning')
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>You're already a member of this colocation</span>
                            </li>
                        @else
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>The invitation has expired</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>The invitation link is invalid or broken</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>The invitation has already been accepted or declined</span>
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- Help Section -->
                <div class="text-center space-y-4">
                    <p class="text-slate-600 dark:text-slate-400">
                        Need help? Contact the person who invited you or
                        <a href="#" class="text-rose-600 hover:text-rose-700 font-medium">reach out to support</a>
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    @if($type === 'warning')
                        <a href="{{ route('dashboard') }}" class="block w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.02] text-center">
                            Go to Dashboard
                        </a>
                    @endif
                    
                    <a href="{{ route('home') }}" class="block w-full border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 py-4 px-6 rounded-xl font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 transition-all duration-200 text-center">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

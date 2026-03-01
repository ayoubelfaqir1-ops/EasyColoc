@extends('layouts.guest')

@section('title', 'Invitation Declined | EasyColoc')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-gray-50 to-zinc-50 dark:from-slate-900 dark:via-gray-900/20 dark:to-zinc-900/20 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-slate-300/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gray-300/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-zinc-300/10 rounded-full blur-3xl animate-pulse delay-500"></div>
    </div>

    <div class="relative w-full max-w-lg">
        <!-- Rejection Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-slate-600 to-gray-600 px-8 py-6 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Invitation Declined</h1>
                <p class="text-slate-100">You've chosen not to join this colocation</p>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-6">
                <!-- Confirmation Message -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 dark:bg-slate-900/30 rounded-full mb-4">
                        <svg class="w-8 h-8 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-2">
                        {{ $message }}
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400">
                        You have declined the invitation to join <strong>{{ $colocation->name }}</strong>
                    </p>
                </div>

                <!-- Colocation Info -->
                <div class="bg-gradient-to-r from-slate-50 to-gray-50 dark:from-slate-900/20 dark:to-gray-900/20 rounded-2xl p-6 border border-slate-200/60 dark:border-slate-800/60">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-slate-100 dark:bg-slate-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $colocation->name }}</h3>
                            <p class="text-slate-600 dark:text-slate-400">Invitation no longer available</p>
                        </div>
                    </div>
                </div>

                <!-- What's Next -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">What happens now?</h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-slate-600 dark:text-slate-400">The inviter will be notified that you declined</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-slate-600 dark:text-slate-400">You may receive another invitation in the future</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-slate-600 dark:text-slate-400">This invitation cannot be used again</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    @if(auth()->check())
                        <a href="{{ route('dashboard') }}" class="block w-full bg-gradient-to-r from-slate-600 to-gray-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-slate-700 hover:to-gray-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.02] text-center">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="block w-full bg-gradient-to-r from-slate-600 to-gray-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-slate-700 hover:to-gray-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.02] text-center">
                            Back to Home
                        </a>
                    @endif
                    
                    <div class="text-center">
                        <p class="text-slate-500 dark:text-slate-400 text-sm">
                            Changed your mind? You'll need to ask for a new invitation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

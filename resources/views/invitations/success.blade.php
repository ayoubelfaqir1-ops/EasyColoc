@extends('layouts.guest')

@section('title', 'Invitation Accepted | EasyColoc')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-50 via-sky-50 to-purple-50 dark:from-slate-900 dark:via-emerald-900/20 dark:to-sky-900/20 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-emerald-300/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-sky-300/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300/10 rounded-full blur-3xl animate-pulse delay-500"></div>
    </div>

    <div class="relative w-full max-w-lg">
        <!-- Success Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-emerald-600 to-sky-600 px-8 py-6 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Welcome Aboard!</h1>
                <p class="text-emerald-100">You've successfully joined the colocation</p>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-6">
                <!-- Success Message -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-full mb-4">
                        <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-2">
                        {{ $message }}
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400">
                        You're now a member of <strong>{{ $colocation->name }}</strong>
                    </p>
                </div>

                <!-- Colocation Info -->
                <div class="bg-gradient-to-r from-emerald-50 to-sky-50 dark:from-emerald-900/20 dark:to-sky-900/20 rounded-2xl p-6 border border-emerald-200/60 dark:border-emerald-800/60">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $colocation->name }}</h3>
                            <p class="text-slate-600 dark:text-slate-400">Your new shared living space</p>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">What's next?</h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-sky-100 dark:bg-sky-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-sky-600 dark:text-sky-400 font-semibold text-sm">1</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Explore your dashboard and view existing expenses</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-purple-600 dark:text-purple-400 font-semibold text-sm">2</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Add your first expense or track shared costs</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-amber-600 dark:text-amber-400 font-semibold text-sm">3</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Invite other roommates to join</p>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="space-y-4">
                    <a href="{{ route('dashboard') }}" class="block w-full bg-gradient-to-r from-emerald-600 to-sky-600 text-white py-4 px-6 rounded-xl font-semibold hover:from-emerald-700 hover:to-sky-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.02] text-center">
                        Go to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

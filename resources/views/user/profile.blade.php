@extends('layouts.dashboard')

@section('title', 'Profile | EasyColoc')
@section('page-title', 'Profile')
@section('page-subtitle', 'Review your personal details and account status.')

@php
    $user = auth()->user();
    $role = $user && method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : 'Member';
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $totalExpenses = $totalExpenses ?? null;
    $activeColocations = $activeColocations ?? null;
    $points = $user->points ?? 0;
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-16 w-16 overflow-hidden rounded-full border border-slate-200 dark:border-slate-700">
                        @if ($user)
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-slate-200 text-sm font-semibold text-slate-600">EC</div>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm uppercase tracking-wide text-slate-400">Profile</p>
                        <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $user?->name ?? 'Guest User' }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user?->email ?? 'guest@example.com' }}</p>
                        <span class="mt-2 inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-200">
                            {{ ucfirst($role ?? 'member') }}
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Points</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $points }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Colocations</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $activeColocations ?? '—' }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Lifetime Expenses</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $totalExpenses !== null ? $money($totalExpenses) : '—' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Contact Details</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Review the information shared with your roommates.</p>
                    </div>
                    <a href="{{ route('profile.settings') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">Edit settings</a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Full name</label>
                        <input type="text" class="form-input" value="{{ $user?->name ?? '' }}" disabled>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" value="{{ $user?->email ?? '' }}" disabled>
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-input" value="{{ $user?->phone ?? '' }}" placeholder="Add a phone number" disabled>
                    </div>
                    <div>
                        <label class="form-label">City</label>
                        <input type="text" class="form-input" value="{{ $user?->city ?? '' }}" placeholder="Add your city" disabled>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Account Summary</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Status and security overview.</p>

                <div class="mt-6 space-y-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Account status</span>
                        <span class="badge status-settled">Active</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Two-factor auth</span>
                        <span class="badge status-pending">Not enabled</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Member since</span>
                        <span class="text-slate-900 dark:text-slate-100">{{ $user?->created_at?->format('M d, Y') ?? '—' }}</span>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3 text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                        Update password, notifications, and security preferences in settings.
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Settings | EasyColoc')
@section('page-title', 'Settings')
@section('page-subtitle', 'Tune notifications, privacy, and preferences.')

@php
    $user = auth()->user();
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Account Preferences</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Control how EasyColoc communicates with you.</p>
                </div>
                <button type="button" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                    Save preferences
                </button>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Notifications</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Choose the updates you want to receive.</p>

                <div class="mt-6 space-y-5">
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Expense reminders</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Get notified when new expenses are added.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only" checked>
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-sky-600 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Payment confirmations</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Receive alerts when payments are recorded.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only" checked>
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-emerald-600 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Balance alerts</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Notify me when balances exceed a threshold.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-amber-500 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Privacy & Security</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Control visibility and security options.</p>

                <div class="mt-6 space-y-5">
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Show activity to roommates</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Allow roommates to see your expense activity.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only" checked>
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-slate-900 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Enable weekly summaries</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Receive a weekly digest of finances.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-sky-600 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                    <label class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Two-factor authentication</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Add an extra layer of security to your account.</p>
                        </div>
                        <span class="relative inline-flex h-6 w-11 items-center">
                            <input type="checkbox" class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-rose-600 dark:bg-slate-700"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
                        </span>
                    </label>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Defaults</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Set your preferred defaults for quick entry.</p>

                <div class="mt-6 space-y-4">
                    <div>
                        <label class="form-label">Default colocation</label>
                        <select class="form-select">
                            <option>Choose a colocation</option>
                            <option>Downtown Loft</option>
                            <option>Canal House</option>
                            <option>Mountain Flat</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Preferred payment method</label>
                        <select class="form-select">
                            <option>Bank transfer</option>
                            <option>Cash</option>
                            <option>Digital wallet</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Danger Zone</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Manage critical account actions.</p>

                <div class="mt-6 space-y-4">
                    <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">Export your data</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Download a copy of your EasyColoc data.</p>
                        <button type="button" class="mt-3 inline-flex text-xs font-semibold text-slate-600 hover:text-slate-500 dark:text-slate-300">Request export</button>
                    </div>
                    <div class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-500/40 dark:bg-rose-500/10 dark:text-rose-200">
                        <p class="font-semibold">Delete account</p>
                        <p class="mt-1 text-xs">This action requires admin approval and cannot be undone.</p>
                        <button type="button" class="mt-3 inline-flex text-xs font-semibold text-rose-600 hover:text-rose-500">Contact support</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

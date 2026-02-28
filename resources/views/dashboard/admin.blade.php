@extends('layouts.dashboard')

@section('title', 'Admin Dashboard | EasyColoc')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'System-wide overview and operational metrics.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
@endphp

@section('content')
    <div class="space-y-8">
        <section class="grid gap-6 lg:grid-cols-4">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Users</p>
                <p class="kpi-value dark:text-slate-100">{{ $totalUsers ?? 0 }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">All registered accounts</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Active Colocations</p>
                <p class="kpi-value dark:text-slate-100">{{ $activeColocations ?? 0 }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Currently active</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Payments</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalPayments ?? 0) }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">{{ $pendingPayments ?? 0 }} pending</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Expenses</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalExpenses ?? 0) }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Platform-wide spend</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">System Activity</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Snapshot of platform health.</p>
                    </div>
                    <a href="{{ route('admin.analytics') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View analytics</a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">New Users (30d)</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $newUsers ?? '—' }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">vs previous period</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Payments Completed (30d)</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $completedPayments ?? '—' }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">vs previous period</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Avg. Expense</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $money($averageExpense ?? 0) }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">All colocations</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Disputes Open</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $openDisputes ?? 0 }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Manual review needed</p>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Admin Actions</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Quickly manage the platform.</p>

                <div class="mt-6 space-y-3">
                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-sky-200 hover:text-sky-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-sky-500/40">
                        Manage users
                        <span class="text-xs text-slate-400">View</span>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:text-emerald-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-500/40">
                        Generate reports
                        <span class="text-xs text-slate-400">Export</span>
                    </a>
                    <a href="{{ route('admin.logs') }}" class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-amber-200 hover:text-amber-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-amber-500/40">
                        Review logs
                        <span class="text-xs text-slate-400">Audit</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Recent Users</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Newest registrations.</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View all</a>
                </div>
                <div class="mt-6 space-y-3">
                    @forelse (($recentUsers ?? collect()) as $recentUser)
                        <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $recentUser->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $recentUser->email }}</p>
                            </div>
                            <span class="badge role-member">{{ $recentUser->getRoleNames()->first() ?? 'Member' }}</span>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            No recent users found.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Recent Payments</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Latest transactions.</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View all</a>
                </div>
                <div class="mt-6 space-y-3">
                    @forelse (($recentPayments ?? collect()) as $payment)
                        <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->user?->name ?? 'User' }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $payment->colocation?->name ?? 'Colocation' }} · {{ optional($payment->payment_date)->format('M d, Y') }}</p>
                            </div>
                            <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $money($payment->amount) }}</span>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            No payments recorded yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection

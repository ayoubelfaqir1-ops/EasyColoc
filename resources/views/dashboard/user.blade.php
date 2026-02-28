@extends('layouts.dashboard')

@section('title', 'Dashboard | EasyColoc')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Track your colocations, expenses, and payments in one place.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $balanceClass = $balance >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Welcome back</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">Hi {{ auth()->user()->name ?? 'there' }}, here is your EasyColoc snapshot.</h2>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Points</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $userPoints }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-4">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Expenses</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalExpenses) }}</p>
                <p class="kpi-change trend-up">+ {{ $money($currentMonthExpenses) }} this month</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Payments</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalPayments) }}</p>
                <p class="kpi-change trend-up">+ {{ $money($currentMonthPayments) }} this month</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Net Balance</p>
                <p class="kpi-value {{ $balanceClass }}">{{ $money($balance) }}</p>
                <p class="kpi-change {{ $balance >= 0 ? 'trend-up' : 'trend-down' }}">
                    {{ $balance >= 0 ? 'In surplus' : 'Needs attention' }}
                </p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Active Colocations</p>
                <p class="kpi-value dark:text-slate-100">{{ $activeColocations }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">{{ $totalColocations }} total groups</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Recent Expenses</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Last 5 expenses you recorded.</p>
                    </div>
                    <a href="{{ route('expenses.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View all</a>
                </div>

                <div class="mt-6 table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Expense</th>
                                <th>Category</th>
                                <th>Colocation</th>
                                <th>Date</th>
                                <th class="text-right">Amount</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentExpenses as $expense)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-900 dark:text-slate-100">{{ $expense->description ?? 'Expense' }}</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">ID: #{{ $expense->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                                                <svg class="w-3 h-3 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm text-slate-700 dark:text-slate-300">{{ $expense->category?->name ?? 'Uncategorized' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-sky-500 to-emerald-500 flex items-center justify-center text-white text-xs font-bold">
                                                {{ strtoupper(substr($expense->colocation?->name ?? 'C', 0, 1)) }}
                                            </div>
                                            <span class="text-sm text-slate-700 dark:text-slate-300">{{ $expense->colocation?->name ?? '—' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-sm text-slate-700 dark:text-slate-300">{{ optional($expense->date)->format('M d, Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="text-right font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $money($expense->amount) }}
                                    </td>
                                    <td>
                                        <span class="table-status-{{ $expense->paid ? 'active' : 'pending' }}">
                                            {{ $expense->paid ? 'Paid' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button class="table-action-btn" title="View Details">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                            <button class="table-action-btn" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="table-empty-state">
                                        <div class="table-empty-state-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div class="table-empty-state-title">No expenses found</div>
                                        <div class="table-empty-state-description">You haven't recorded any expenses yet. Start tracking your shared expenses.</div>
                                        <button class="mt-4 rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-500">
                                            Add Expense
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Recent Payments</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Your latest transactions.</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View all</a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($recentPayments as $payment)
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->colocation?->name ?? 'Colocation' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ optional($payment->payment_date)->format('M d, Y') }} · {{ $payment->payment_type }}</p>
                                </div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $money($payment->amount) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            No payments recorded yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Your Colocations</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Status and balances by home.</p>
                    </div>
                    <a href="{{ route('colocations.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-500">Manage</a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($userColocations as $colocation)
                        <div class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $colocation->name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $colocation->member_count }} members · Role: {{ ucfirst($colocation->user_role ?? 'member') }}</p>
                                </div>
                                <span class="badge {{ $colocation->status === 'ACTIVE' ? 'status-settled' : 'status-pending' }}">
                                    {{ ucfirst(strtolower($colocation->status)) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-500 dark:text-slate-400">Balance</span>
                                <span class="font-semibold {{ $colocation->balance >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $money($colocation->balance) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            You are not part of any colocation yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Quick Actions</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Jump directly to your most used actions.</p>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('expenses.index') }}" class="rounded-lg border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:text-sky-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-sky-500/40">
                        Review expenses
                        <p class="mt-2 text-xs font-normal text-slate-500 dark:text-slate-400">See what has been logged this month.</p>
                    </a>
                    <a href="{{ route('balances.index') }}" class="rounded-lg border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:text-amber-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-amber-500/40">
                        Check balances
                        <p class="mt-2 text-xs font-normal text-slate-500 dark:text-slate-400">See who owes who right now.</p>
                    </a>
                    <a href="{{ route('profile.settings') }}" class="rounded-lg border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-slate-700">
                        Update settings
                        <p class="mt-2 text-xs font-normal text-slate-500 dark:text-slate-400">Manage notifications and preferences.</p>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Analytics | EasyColoc')
@section('page-title', 'Analytics')
@section('page-subtitle', 'Track engagement, revenue, and platform health.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $activeUsers = $activeUsers ?? 0;
    $monthlyRevenue = $monthlyRevenue ?? 0;
    $monthlyExpenses = $monthlyExpenses ?? 0;
    $disputeRate = $disputeRate ?? 0;
@endphp

@section('content')
    <div class="space-y-8">
        <section class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Platform Analytics</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Monitor usage and financial trends in real time.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <select class="form-select w-44">
                    <option>Last 7 days</option>
                    <option selected>Last 30 days</option>
                    <option>Last 90 days</option>
                </select>
                <button type="button" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Export data
                </button>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-4">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Active Users</p>
                <p class="kpi-value dark:text-slate-100">{{ $activeUsers }}</p>
                <p class="kpi-change trend-up">+4.2% vs last period</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Monthly Revenue</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($monthlyRevenue) }}</p>
                <p class="kpi-change trend-up">+8.1% vs last period</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Monthly Expenses</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($monthlyExpenses) }}</p>
                <p class="kpi-change trend-down">-2.4% vs last period</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Dispute Rate</p>
                <p class="kpi-value dark:text-slate-100">{{ $disputeRate }}%</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Stable</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Payment Volume</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Daily totals over the selected range.</p>
                    </div>
                </div>
                <div class="mt-6 chart-container flex h-60 items-center justify-center text-sm text-slate-400 dark:text-slate-500">
                    Chart placeholder
                </div>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">User Growth</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Registrations and activations.</p>
                    </div>
                </div>
                <div class="mt-6 chart-container flex h-60 items-center justify-center text-sm text-slate-400 dark:text-slate-500">
                    Chart placeholder
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Top Colocations</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Groups with the most activity this month.</p>
                </div>
                <button type="button" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View all</button>
            </div>
            <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Colocation</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Members</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Expenses</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300 text-right">Payments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">Downtown Loft</td>
                            <td class="dark:border-slate-800">5</td>
                            <td class="dark:border-slate-800">64</td>
                            <td class="dark:border-slate-800 text-right">{{ $money(5230) }}</td>
                        </tr>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">Canal House</td>
                            <td class="dark:border-slate-800">4</td>
                            <td class="dark:border-slate-800">48</td>
                            <td class="dark:border-slate-800 text-right">{{ $money(3820) }}</td>
                        </tr>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">Mountain Flat</td>
                            <td class="dark:border-slate-800">3</td>
                            <td class="dark:border-slate-800">31</td>
                            <td class="dark:border-slate-800 text-right">{{ $money(2140) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

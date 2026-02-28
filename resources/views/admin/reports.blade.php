@extends('layouts.dashboard')

@section('title', 'Reports | EasyColoc')
@section('page-title', 'Reports')
@section('page-subtitle', 'Generate and download operational reports.')

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Reporting Center</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Schedule or export reports to keep stakeholders informed.</p>
                </div>
                <button type="button" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                    New report
                </button>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Financial Summary</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Monthly revenue, expenses, and balance reports.</p>
                <button type="button" class="mt-6 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Generate
                </button>
            </div>
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">User Activity</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Engagement, logins, and retention metrics.</p>
                <button type="button" class="mt-6 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Generate
                </button>
            </div>
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Disputes & Issues</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Track escalations and dispute resolutions.</p>
                <button type="button" class="mt-6 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Generate
                </button>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Recent Exports</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Latest generated reports and export status.</p>
                </div>
                <button type="button" class="text-sm font-semibold text-sky-600 hover:text-sky-500">View archive</button>
            </div>

            <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Report</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Created</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Status</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">Monthly Financial Summary</td>
                            <td class="dark:border-slate-800">Feb 20, 2026</td>
                            <td class="dark:border-slate-800"><span class="badge status-settled">Ready</span></td>
                            <td class="dark:border-slate-800 text-right">
                                <button type="button" class="text-xs font-semibold text-sky-600 hover:text-sky-500">Download</button>
                            </td>
                        </tr>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">User Activity Snapshot</td>
                            <td class="dark:border-slate-800">Feb 17, 2026</td>
                            <td class="dark:border-slate-800"><span class="badge status-pending">Processing</span></td>
                            <td class="dark:border-slate-800 text-right">
                                <button type="button" class="text-xs font-semibold text-slate-600 hover:text-slate-500 dark:text-slate-300">View</button>
                            </td>
                        </tr>
                        <tr class="dark:bg-slate-900 dark:text-slate-200">
                            <td class="dark:border-slate-800">Dispute Summary</td>
                            <td class="dark:border-slate-800">Feb 10, 2026</td>
                            <td class="dark:border-slate-800"><span class="badge status-settled">Ready</span></td>
                            <td class="dark:border-slate-800 text-right">
                                <button type="button" class="text-xs font-semibold text-sky-600 hover:text-sky-500">Download</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'System Logs | EasyColoc')
@section('page-title', 'Logs')
@section('page-subtitle', 'Monitor system events and audit trails.')

@php
    $logs = $logs ?? collect();
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">System Logs</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Track authentication, payments, and admin actions.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <select class="form-select w-40">
                        <option>All levels</option>
                        <option>Info</option>
                        <option>Warning</option>
                        <option>Error</option>
                    </select>
                    <select class="form-select w-44">
                        <option>Last 24 hours</option>
                        <option selected>Last 7 days</option>
                        <option>Last 30 days</option>
                    </select>
                    <button type="button" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Export logs
                    </button>
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Timestamp</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Level</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Actor</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Event</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Context</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            @php
                                $level = strtoupper(data_get($log, 'level', 'INFO'));
                                $levelClass = $level === 'ERROR' ? 'status-overdue' : ($level === 'WARNING' ? 'status-pending' : 'status-settled');
                            @endphp
                            <tr class="dark:bg-slate-900 dark:text-slate-200">
                                <td class="dark:border-slate-800">{{ data_get($log, 'timestamp', data_get($log, 'created_at', '—')) }}</td>
                                <td class="dark:border-slate-800"><span class="badge {{ $levelClass }}">{{ strtolower($level) }}</span></td>
                                <td class="dark:border-slate-800">{{ data_get($log, 'actor', 'System') }}</td>
                                <td class="dark:border-slate-800">{{ data_get($log, 'event', 'Event recorded') }}</td>
                                <td class="dark:border-slate-800">{{ data_get($log, 'context', '—') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No log entries available for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

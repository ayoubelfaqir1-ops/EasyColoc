@extends('layouts.dashboard')

@section('title', 'Colocation Management | EasyColoc')
@section('page-title', 'Colocations')
@section('page-subtitle', 'Monitor shared homes and participation.')

@php
    $colocations = $colocations ?? collect();
    $totalColocations = $totalColocations ?? $colocations->count();
    $activeColocations = $activeColocations ?? $colocations->where('status', 'ACTIVE')->count();
    $closedColocations = $closedColocations ?? $colocations->where('status', 'CLOSED')->count();
@endphp

@section('content')
    <div class="space-y-8">
        <section class="grid gap-6 lg:grid-cols-3">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Colocations</p>
                <p class="kpi-value dark:text-slate-100">{{ $totalColocations }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">All homes</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Active Colocations</p>
                <p class="kpi-value dark:text-slate-100">{{ $activeColocations }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Currently running</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Closed Colocations</p>
                <p class="kpi-value dark:text-slate-100">{{ $closedColocations }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Archived</p>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">All Colocations</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Review colocations and member counts.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label class="relative block w-64">
                        <span class="sr-only">Search colocations</span>
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" />
                            </svg>
                        </span>
                        <input type="search" placeholder="Search colocations" class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-4 text-sm text-slate-700 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500">
                    </label>
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Colocation</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Members</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Status</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Created</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($colocations as $colocation)
                            @php
                                $status = data_get($colocation, 'status', 'ACTIVE');
                                $statusClass = $status === 'ACTIVE' ? 'status-settled' : 'status-pending';
                                $membersCount = data_get($colocation, 'users_count');
                                if ($membersCount === null) {
                                    $membersCount = $colocation->users?->count() ?? 0;
                                }
                            @endphp
                            <tr class="dark:bg-slate-900 dark:text-slate-200">
                                <td class="dark:border-slate-800">
                                    <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $colocation->name ?? 'Colocation' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">ID: {{ $colocation->id ?? '-' }}</p>
                                </td>
                                <td class="dark:border-slate-800">
                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $membersCount }}</span>
                                </td>
                                <td class="dark:border-slate-800">
                                    <span class="badge {{ $statusClass }}">{{ ucfirst(strtolower($status)) }}</span>
                                </td>
                                <td class="dark:border-slate-800">{{ $colocation->created_at?->format('M d, Y') ?? '-' }}</td>
                                <td class="dark:border-slate-800">{{ $colocation->updated_at?->format('M d, Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No colocations available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

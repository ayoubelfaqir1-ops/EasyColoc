@extends('layouts.dashboard')

@section('title', 'User Management | EasyColoc')
@section('page-title', 'Users')
@section('page-subtitle', 'Manage accounts, roles, and access.')

@php
    $users = $users ?? collect();
    $totalUsers = $totalUsers ?? $users->count();
    $activeUsers = $activeUsers ?? $users->filter(function ($user) {
        return strtolower((string) data_get($user, 'status', '')) === 'active';
    })->count();
    $admins = $admins ?? $users->filter(function ($user) {
        return method_exists($user, 'hasRole') && $user->hasRole('admin');
    })->count();
    $newUsers = $newUsers ?? 0;
@endphp

@section('content')
    <div class="space-y-8">
        <section class="grid gap-6 lg:grid-cols-4">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Total Users</p>
                <p class="kpi-value dark:text-slate-100">{{ $totalUsers }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">All accounts</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Active Users</p>
                <p class="kpi-value dark:text-slate-100">{{ $activeUsers }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Currently enabled</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Admins</p>
                <p class="kpi-value dark:text-slate-100">{{ $admins }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Platform operators</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">New Users</p>
                <p class="kpi-value dark:text-slate-100">{{ $newUsers }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Last 30 days</p>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">All Users</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Search and manage user access levels.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label class="relative block w-64">
                        <span class="sr-only">Search users</span>
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" />
                            </svg>
                        </span>
                        <input type="search" placeholder="Search users" class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-4 text-sm text-slate-700 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500">
                    </label>
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">User</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Role</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Status</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Joined</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Reputation</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            @php
                                $role = method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : data_get($user, 'role', 'Member');
                                $status = data_get($user, 'status', 'Active');
                                $statusKey = strtolower((string) $status);
                                $statusClass = $statusKey === 'active'
                                    ? 'status-settled'
                                    : ($statusKey === 'banned' ? 'status-overdue' : 'status-pending');
                            @endphp
                            <tr class="dark:bg-slate-900 dark:text-slate-200">
                                <td class="dark:border-slate-800">
                                    <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $user->name ?? 'User' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email ?? '—' }}</p>
                                </td>
                                <td class="dark:border-slate-800">
                                    <span class="badge {{ strtolower($role ?? '') === 'admin' ? 'role-admin' : 'role-member' }}">{{ ucfirst($role ?? 'member') }}</span>
                                </td>
                                <td class="dark:border-slate-800">
                                    <span class="badge {{ $statusClass }}">{{ ucfirst(strtolower($status)) }}</span>
                                </td>
                                <td class="dark:border-slate-800">{{ $user->created_at?->format('M d, Y') ?? '—' }}</td>
                                <td class="dark:border-slate-800">{{ data_get($user, 'points', '—') }}</td>
                                <td class="dark:border-slate-800">
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.users.ban') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            <button type="submit" class="text-xs font-semibold {{ $status === 'ACTIVE' ? 'text-rose-600 hover:text-rose-500' : 'text-emerald-600 hover:text-emerald-500' }}">
                                                {{ $status === 'ACTIVE' ? 'Ban' : 'Unban' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No users available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

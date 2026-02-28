@extends('layouts.dashboard')

@section('title', 'Roles & Permissions | EasyColoc')
@section('page-title', 'Roles')
@section('page-subtitle', 'Define access levels across the platform.')

@php
    $roles = $roles ?? collect([
        (object) [
            'name' => 'Admin',
            'description' => 'Full platform access and management rights.',
            'users_count' => 4,
            'permissions' => ['Manage users', 'View analytics', 'Edit roles', 'Access logs'],
        ],
        (object) [
            'name' => 'Owner',
            'description' => 'Leads a colocation and manages expenses.',
            'users_count' => 18,
            'permissions' => ['Create colocations', 'Approve expenses', 'Invite members'],
        ],
        (object) [
            'name' => 'Member',
            'description' => 'Participates in shared expenses and payments.',
            'users_count' => 112,
            'permissions' => ['Log expenses', 'Record payments', 'View balances'],
        ],
    ]);
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Role Directory</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Adjust permissions to keep data secure.</p>
                </div>
                <button type="button" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                    New role
                </button>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            @foreach ($roles as $role)
                @php
                    $permissions = collect(data_get($role, 'permissions', []))->map(function ($permission) {
                        return is_string($permission) ? $permission : data_get($permission, 'name', '');
                    })->filter()->values();
                @endphp
                <div class="surface-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ data_get($role, 'name', 'Role') }}</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ data_get($role, 'description', 'Role description') }}</p>
                        </div>
                        <span class="badge bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ data_get($role, 'users_count', 0) }} users</span>
                    </div>

                    <div class="mt-6">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Key permissions</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            @foreach ($permissions as $permission)
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 h-2 w-2 rounded-full bg-sky-500"></span>
                                    {{ $permission }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="button" class="text-sm font-semibold text-sky-600 hover:text-sky-500">Edit</button>
                        <button type="button" class="text-sm font-semibold text-slate-600 hover:text-slate-500 dark:text-slate-300">Duplicate</button>
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection

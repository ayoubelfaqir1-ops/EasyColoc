@extends('layouts.dashboard')

@section('title', 'Record Payment | EasyColoc')
@section('page-title', 'Record Payment')
@section('page-subtitle', 'Capture transfers, cash, or digital payments.')

@php
    $users = $users ?? collect();
    $colocations = $colocations ?? collect();
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">New Payment</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Log a payment to keep balances up to date.</p>
                </div>
                <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Back to payments
                </a>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <form method="POST" action="{{ route('payments.store') }}" class="surface-card p-6 lg:col-span-2">
                @csrf
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label class="form-label" for="paid_to">Paid To</label>
                        <select id="paid_to" name="paid_to" class="form-select" required>
                            <option value="">Select user</option>
                            @forelse ($users as $user)
                                <option value="{{ $user->id }}" {{ old('paid_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @empty
                                <option value="" disabled>No users loaded</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="amount">Amount</label>
                        <input id="amount" name="amount" type="number" step="0.01" min="0" class="form-input" value="{{ old('amount') }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="payment_date">Payment date</label>
                        <input id="payment_date" name="payment_date" type="date" class="form-input" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label" for="description">Description</label>
                        <input id="description" name="description" type="text" class="form-input" value="{{ old('description') }}" placeholder="Optional note about this payment">
                    </div>
                    <input type="hidden" name="payment_type" value="CASH">
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                        Record payment
                    </button>
                </div>
            </form>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Payment Guidelines</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Keep payment records accurate with these tips.</p>

                <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-2 w-2 rounded-full bg-sky-500"></span>
                        Use clear references to match bank statements.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                        Record payments as soon as they clear.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
                        Add notes when a payment covers multiple expenses.
                    </li>
                </ul>
            </div>
        </section>
    </div>
@endsection

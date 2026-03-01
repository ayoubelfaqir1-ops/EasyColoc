@extends('layouts.dashboard')

@section('title', 'Payment Details | EasyColoc')
@section('page-title', 'Payment Details')
@section('page-subtitle', 'Review the recorded payment information.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Payment Summary</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Recorded on {{ optional($payment->payment_date)->format('M d, Y') ?? '—' }}.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('payments.edit', $payment) }}" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                        Edit payment
                    </a>
                    <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Back to payments
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6 lg:col-span-2">
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Amount</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-slate-100">{{ $money($payment->amount ?? 0) }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Status</p>
                        @php
                            $status = $payment->status ?? 'PENDING';
                            $statusClass = $status === 'COMPLETED' ? 'status-settled' : ($status === 'FAILED' ? 'status-overdue' : 'status-pending');
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ ucfirst(strtolower($status)) }}</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">User</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->user?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Colocation</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->colocation?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Payment type</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->payment_type ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Reference</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $payment->reference ?? '—' }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Notes</p>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $payment->notes ?? 'No additional notes provided.' }}</p>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Actions</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Keep payment records accurate.</p>

                <div class="mt-6 space-y-3">
                    <button type="button" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Send receipt
                    </button>
                    <button type="button" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Mark as reviewed
                    </button>
                </div>
            </div>
        </section>
    </div>
@endsection

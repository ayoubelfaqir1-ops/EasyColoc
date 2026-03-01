@extends('layouts.dashboard')

@section('title', 'Payments | EasyColoc')
@section('page-title', 'Payments')
@section('page-subtitle', 'View balance settlement payments made through the balances page.')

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
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Balance Settlements</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Payments made through the "Mark as Paid" button on the balances page.</p>
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Date</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Paid By</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Paid To</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Colocation</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Type</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300 text-right">Amount</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr class="dark:bg-slate-900 dark:text-slate-200">
                                <td class="dark:border-slate-800">{{ optional($payment->payment_date)->format('M d, Y') }}</td>
                                <td class="dark:border-slate-800">{{ $payment->user?->name ?? '—' }}</td>
                                <td class="dark:border-slate-800">{{ $payment->paidToUser?->name ?? '—' }}</td>
                                <td class="dark:border-slate-800">{{ $payment->colocation?->name ?? '—' }}</td>
                                <td class="dark:border-slate-800">{{ $payment->payment_type }}</td>
                                <td class="dark:border-slate-800 text-right font-semibold">{{ $money($payment->amount) }}</td>
                                <td class="dark:border-slate-800">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-slate-500">View only</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $payments->links() }}
            </div>
        </section>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Balances | EasyColoc')
@section('page-title', 'Balances')
@section('page-subtitle', 'Track what you owe and what you are owed across all colocations.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $netBalance = $netBalance ?? 0;
    $totalOwed = $totalOwed ?? 0;
    $totalOwing = $totalOwing ?? 0;
    $balances = $balances ?? collect();
    $settlements = $settlements ?? [];
@endphp

@section('content')
    <div class="space-y-8">
        <section class="grid gap-6 lg:grid-cols-3">
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">Net Balance</p>
                <p class="kpi-value {{ $netBalance >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $money($netBalance) }}
                </p>
                <p class="kpi-change {{ $netBalance >= 0 ? 'trend-up' : 'trend-down' }}">
                    {{ $netBalance >= 0 ? 'Overall credit' : 'Overall debit' }}
                </p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">You Are Owed</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalOwed) }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Across active groups</p>
            </div>
            <div class="kpi-card dark:border-slate-800 dark:bg-slate-900">
                <p class="kpi-title dark:text-slate-400">You Owe</p>
                <p class="kpi-value dark:text-slate-100">{{ $money($totalOwing) }}</p>
                <p class="kpi-change text-slate-500 dark:text-slate-400">Outstanding balances</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Individual Balances</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Who owes whom and amounts to settle.</p>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($settlements as $settlement)
                        @php
                            $from = $settlement['from'];
                            $to = $settlement['to'];
                            $amount = (float) $settlement['amount'];
                            $isCurrentUserPayer = auth()->id() === $from->id;
                        @endphp

                        <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800">
                                    <svg class="h-4 w-4 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18m-6-6l6 6-6 6"></path>
                                    </svg>
                                </div>
                                <p class="font-medium text-slate-900 dark:text-slate-100">
                                    {{ $from->name }} pays {{ $to->name }} {{ $money($amount) }}
                                </p>
                            </div>

                            @if ($isCurrentUserPayer)
                                <button onclick="markAsPaid({{ $to->id }}, {{ $amount }})" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500">
                                    Mark as Paid
                                </button>
                            @else
                                <span class="text-xs text-slate-500 dark:text-slate-400">Pending</span>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-8 text-center text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <p class="mt-4 text-lg font-medium">No payments needed</p>
                            <p class="mt-2 text-sm">All balances are settled between colocation members.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Settlement Tips</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Stay on top of group finances with quick actions.</p>

                <div class="mt-6 space-y-4">
                    <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">View expense breakdowns</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">See which categories are driving balances.</p>
                        <a href="{{ route('expenses.index') }}" class="mt-3 inline-flex text-xs font-semibold text-emerald-600 hover:text-emerald-500">Review expenses</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

<script>
function markAsPaid(userId, amount) {
    if (confirm(`Are you sure you want to mark this payment of €${amount.toFixed(2)} as paid?`)) {
        // Create form and submit to payment store route
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("payments.store") }}';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add paid_to field
        const paidTo = document.createElement('input');
        paidTo.type = 'hidden';
        paidTo.name = 'paid_to';
        paidTo.value = userId;
        form.appendChild(paidTo);
        
        // Add amount field
        const amountField = document.createElement('input');
        amountField.type = 'hidden';
        amountField.name = 'amount';
        amountField.value = amount;
        form.appendChild(amountField);
        
        // Add description field
        const description = document.createElement('input');
        description.type = 'hidden';
        description.name = 'description';
        description.value = 'Balance settlement';
        form.appendChild(description);
        
        // Add payment_date field (format: YYYY-MM-DD)
        const paymentDate = document.createElement('input');
        paymentDate.type = 'hidden';
        paymentDate.name = 'payment_date';
        const today = new Date();
        const formattedDate = today.getFullYear() + '-' + 
            String(today.getMonth() + 1).padStart(2, '0') + '-' + 
            String(today.getDate()).padStart(2, '0');
        paymentDate.value = formattedDate;
        form.appendChild(paymentDate);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection

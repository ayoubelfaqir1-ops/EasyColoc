@extends('layouts.dashboard')

@section('title', 'Edit Payment | EasyColoc')
@section('page-title', 'Edit Payment')
@section('page-subtitle', 'Update payment details and status.')

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Edit Payment</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Adjust the recorded payment details.</p>
                </div>
                <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    Back to payments
                </a>
            </div>
        </section>

        <section class="surface-card p-6">
            <form method="POST" action="{{ route('payments.update', $payment) }}" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label class="form-label" for="amount">Amount</label>
                        <input id="amount" name="amount" type="number" step="0.01" min="0" class="form-input" value="{{ old('amount', $payment->amount ?? '') }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="payment_type">Payment type</label>
                        <select id="payment_type" name="payment_type" class="form-select" required>
                            @foreach (['CASH' => 'Cash', 'BANK_TRANSFER' => 'Bank transfer', 'DIGITAL' => 'Digital wallet'] as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_type', $payment->payment_type ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="payment_date">Payment date</label>
                        <input id="payment_date" name="payment_date" type="date" class="form-input" value="{{ old('payment_date', optional($payment->payment_date)->format('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            @foreach (['PENDING' => 'Pending', 'COMPLETED' => 'Completed', 'FAILED' => 'Failed'] as $key => $label)
                                <option value="{{ $key }}" {{ old('status', $payment->status ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="reference">Reference</label>
                        <input id="reference" name="reference" type="text" class="form-input" value="{{ old('reference', $payment->reference ?? '') }}">
                    </div>
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <input id="description" name="description" type="text" class="form-input" value="{{ old('description', $payment->description ?? '') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label" for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="4" class="form-textarea">{{ old('notes', $payment->notes ?? '') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                        Save changes
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Expenses | EasyColoc')
@section('page-title', 'Expenses')
@section('page-subtitle', 'Track and manage shared expenses.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $totalAmount = $expenses->sum('amount');
@endphp

@section('content')
    <div class="space-y-8">
        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Expenses Overview</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        @if (!empty($colocation))
                            Showing expenses for {{ $colocation->name }}.
                        @else
                            No active colocation selected.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs text-slate-400">Total</p>
                        <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $money($totalAmount) }}</p>
                    </div>
                    <button onclick="showAddExpenseModal()" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500">
                        Add Expense
                    </button>
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Description</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Category</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Paid by</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300">Date</th>
                            <th class="dark:bg-slate-800 dark:text-slate-300 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr class="dark:bg-slate-900 dark:text-slate-200">
                                <td class="dark:border-slate-800 px-6 py-4 align-middle">
                                    <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $expense->description ?? 'Expense' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $expense->colocation?->name ?? '—' }}</p>
                                </td>
                                <td class="dark:border-slate-800 px-6 py-4 align-middle">{{ $expense->category?->name ?? 'Uncategorized' }}</td>
                                <td class="dark:border-slate-800 px-6 py-4 align-middle">{{ $expense->user?->name ?? '—' }}</td>
                                <td class="dark:border-slate-800 px-6 py-4 align-middle">{{ optional($expense->date)->format('M d, Y') }}</td>
                                <td class="dark:border-slate-800 font-semibold px-6 py-4 align-middle">{{ $money($expense->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No expenses have been recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

<!-- Add Expense Modal -->
<div id="addExpenseModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="hideAddExpenseModal()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden border border-slate-200/60 dark:bg-slate-900/95 dark:border-slate-800/60">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-emerald-500 to-teal-500 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 3-2 1.343-2 3-2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Add New Expense</h3>
                            <p class="text-emerald-100 text-sm">Record a shared expense</p>
                        </div>
                    </div>
                    <button onclick="hideAddExpenseModal()" class="text-white/80 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <form id="addExpenseForm" onsubmit="handleAddExpense(event)" class="space-y-6">
                    @csrf
                    <div class="space-y-5">
                        <!-- Description Field -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                Description
                            </label>
                            <input type="text" name="description" required class="form-input" placeholder="e.g., Grocery shopping, Electricity bill, Rent">
                        </div>
                        
                        <!-- Amount Field -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 3-2 1.343-2 3-2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                Amount (€)
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500 text-sm font-medium">€</span>
                                <input type="number" name="amount" required min="0" step="0.01" class="form-input pl-8" placeholder="0.00">
                            </div>
                        </div>
                        
                        <!-- Date Field -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-sky-100 dark:bg-sky-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                Date
                            </label>
                            <input type="date" name="date" required class="form-input">
                        </div>
                        
                        <!-- Category Field -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                </div>
                                Category
                            </label>
                            <select name="categorie_id" class="form-input">
                                <option value="">Select a category (optional)</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-slate-200/60 dark:border-slate-800/60">
                        <button type="button" onclick="hideAddExpenseModal()" class="flex-1 px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                            Add Expense
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.form-group {
    @apply space-y-2;
}

.form-label {
    @apply text-sm font-semibold text-slate-700 dark:text-slate-300;
}

.form-input {
    @apply w-full rounded-lg border border-slate-200/60 bg-white/90 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm backdrop-blur-sm transition-all duration-200 focus:border-emerald-500/60 focus:bg-white focus:shadow-md focus:ring-2 focus:ring-emerald-500/20 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400/60 dark:focus:bg-slate-900 dark:focus:ring-emerald-400/20;
}
</style>

<script>
function showAddExpenseModal() {
    document.getElementById('addExpenseModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function hideAddExpenseModal() {
    document.getElementById('addExpenseModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('addExpenseForm').reset();
}

async function handleAddExpense(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch('{{ route("expenses.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                description: formData.get('description'),
                amount: formData.get('amount'),
                date: formData.get('date'),
                categorie_id: formData.get('categorie_id') || null
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            hideAddExpenseModal();
            showNotification('Expense added successfully!', 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.message || 'Error adding expense', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
        type === 'success' ? 'bg-emerald-500 text-white' : 
        type === 'error' ? 'bg-rose-500 text-white' : 
        'bg-sky-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}
</script>
@endsection

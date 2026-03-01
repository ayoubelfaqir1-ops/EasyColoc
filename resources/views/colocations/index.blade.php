@extends('layouts.dashboard')

@section('title', 'Colocations | EasyColoc')
@section('page-title', 'Colocations')
@section('page-subtitle', 'Manage your shared homes and track group balances.')

@php
    $currency = '€';
    $money = function ($amount) use ($currency) {
        return $currency . number_format((float) $amount, 2);
    };
    $total = $colocations->count();
    $active = $colocations->where('status', 'ACTIVE')->count();
    $canCreateColocation = $colocations->every(function($colocation) {
        return $colocation->pivot->status !== 'active';
    });
    $hasActiveColocation = $colocations->contains(function ($colocation) {
        return strtolower((string) ($colocation->pivot->status ?? '')) === 'active';
    });
@endphp

@section('content')
    <div class="space-y-8">
        <!-- Information Notice -->
        <section class="surface-card p-6">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Important Colocation Rules</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        You can invite members to join your colocation at any time. However, to leave a colocation, you must ensure all members have settled their financial obligations (paid all expenses and balances). While you have an active colocation, you cannot join or create new colocations - you must first close your current one. This ensures fair financial management for all members.
                    </p>
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Your Colocations</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">You are part of {{ $total }} colocations, {{ $active }} active.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="showInviteMemberModal()" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        Invite roommate
                    </button>
                    @if(!$hasActiveColocation)
                        <button onclick="showCreateColocationModal()" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                            New colocation
                        </button>
                    @endif
                </div>
            </div>
        </section>

        <section class="surface-card p-6">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Colocation</th>
                            <th>Members</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-right">Balance</th>
                            <th class="text-right">Expenses</th>
                            <th class="text-right">Payments</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($colocations as $colocation)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-sky-500 to-emerald-500 flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($colocation->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $colocation->name }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $colocation->users->count() }} roommates</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-700 dark:text-slate-300">{{ $colocation->member_count }}</span>
                                        <div class="flex -space-x-2">
                                            @for ($i = 0; $i < min(3, $colocation->member_count); $i++)
                                                <div class="w-6 h-6 rounded-full bg-slate-200 border-2 border-white dark:bg-slate-700 dark:border-slate-900"></div>
                                            @endfor
                                            @if ($colocation->member_count > 3)
                                                <div class="w-6 h-6 rounded-full bg-slate-100 border-2 border-white flex items-center justify-center text-xs text-slate-600 dark:bg-slate-800 dark:border-slate-900 dark:text-slate-400">
                                                    +{{ $colocation->member_count - 3 }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="table-status-active">{{ ucfirst($colocation->user_role ?? 'member') }}</span>
                                </td>
                                <td>
                                    <span class="table-status-{{ $colocation->status === 'ACTIVE' ? 'active' : 'pending' }}">
                                        {{ ucfirst(strtolower($colocation->status)) }}
                                    </span>
                                </td>
                                <td class="text-right font-semibold {{ $colocation->balance >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $money($colocation->balance) }}
                                </td>
                                <td class="text-right">{{ $money($colocation->total_expenses) }}</td>
                                <td class="text-right">{{ $money($colocation->total_payments) }}</td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick="leaveColocation({{ $colocation->id }})" class="table-action-btn" title="Leave Colocation">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="table-empty-state">
                                    <div class="table-empty-state-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <div class="table-empty-state-title">No colocations found</div>
                                    <div class="table-empty-state-description">You haven't joined any colocations yet. Create your first one to get started.</div>
                                    <button class="mt-4 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-500">
                                        Create Colocation
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

<!-- Create Colocation Modal -->
<div id="createColocationModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="hideCreateColocationModal()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden border border-slate-200/60 dark:bg-slate-900/95 dark:border-slate-800/60">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-sky-500 to-emerald-500 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Create New Colocation</h3>
                            <p class="text-sky-100 text-sm">Set up your shared living space</p>
                        </div>
                    </div>
                    <button onclick="hideCreateColocationModal()" class="text-white/80 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <form id="createColocationForm" onsubmit="handleCreateColocation(event)" class="space-y-6">
                    @csrf
                    <div class="form-group">
                        <label class="form-label flex items-center gap-2">
                            <div class="w-8 h-8 bg-sky-100 dark:bg-sky-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            Colocation Name
                        </label>
                        <input type="text" name="name" required class="form-input" placeholder="e.g., Downtown Apartment, Beach House, Student Dorm">
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-slate-200/60 dark:border-slate-800/60">
                        <button type="button" onclick="hideCreateColocationModal()" class="flex-1 px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-sky-500 to-emerald-500 text-white rounded-lg hover:from-sky-600 hover:to-emerald-600 transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                            Create Colocation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Invite Member Modal -->
<div id="inviteMemberModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="hideInviteMemberModal()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden border border-slate-200/60 dark:bg-slate-900/95 dark:border-slate-800/60">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Invite Roommate</h3>
                            <p class="text-purple-100 text-sm">Send invitation to join your colocation</p>
                        </div>
                    </div>
                    <button onclick="hideInviteMemberModal()" class="text-white/80 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <form id="inviteMemberForm" onsubmit="handleInviteMember(event)" class="space-y-6">
                    @csrf
                    <div class="space-y-5">
                        <!-- Colocation Selection -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                Select Colocation
                            </label>
                            <select name="colocation_id" required class="form-input">
                                <option value="">Choose a colocation...</option>
                                @foreach($colocations as $colocation)
                                    @if($colocation->pivot->role === 'owner' || $colocation->pivot->status === 'active')
                                        <option value="{{ $colocation->id }}">{{ $colocation->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="form-group">
                            <label class="form-label flex items-center gap-2">
                                <div class="w-8 h-8 bg-pink-100 dark:bg-pink-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                    </svg>
                                </div>
                                Email Address
                            </label>
                            <input type="email" name="email" required class="form-input" placeholder="roommate@example.com">
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-slate-200/60 dark:border-slate-800/60">
                        <button type="button" onclick="hideInviteMemberModal()" class="flex-1 px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg hover:from-purple-600 hover:to-pink-600 transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                            Send Invitation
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
    @apply w-full rounded-lg border border-slate-200/60 bg-white/90 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm backdrop-blur-sm transition-all duration-200 focus:border-sky-500/60 focus:bg-white focus:shadow-md focus:ring-2 focus:ring-sky-500/20 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-sky-400/60 dark:focus:bg-slate-900 dark:focus:ring-sky-400/20;
}

.form-textarea {
    @apply w-full rounded-lg border border-slate-200/60 bg-white/90 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm backdrop-blur-sm transition-all duration-200 focus:border-purple-500/60 focus:bg-white focus:shadow-md focus:ring-2 focus:ring-purple-500/20 dark:border-slate-700/60 dark:bg-slate-900/90 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-purple-400/60 dark:focus:bg-slate-900 dark:focus:ring-purple-400/20;
}
</style>

<script>
function showInviteMemberModal() {
    document.getElementById('inviteMemberModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function hideInviteMemberModal() {
    document.getElementById('inviteMemberModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('inviteMemberForm').reset();
}

async function handleInviteMember(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch('{{ route("invitations.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                colocation_id: formData.get('colocation_id'),
                email: formData.get('email')
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            hideInviteMemberModal();
            showNotification('Invitation sent successfully!', 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.message || 'Error sending invitation', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    }
}

function showCreateColocationModal() {
    document.getElementById('createColocationModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function hideCreateColocationModal() {
    document.getElementById('createColocationModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('createColocationForm').reset();
}

async function handleCreateColocation(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('{{ route("colocations.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                name: formData.get('name')
            })
        });

        const data = await response.json();

        if (response.ok) {
            hideCreateColocationModal();
            showNotification('Colocation created successfully!', 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.message || 'Error creating colocation', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    }
}

function showNotification(message, type = 'info') {
    // Create notification element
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
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

function leaveColocation(colocationId) {
    if (confirm('Are you sure you want to leave this colocation? This action cannot be undone.')) {
        fetch(`/colocations/${colocationId}/leave`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Successfully left colocation', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showNotification(data.message || 'Error leaving colocation', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        });
    }
}
</script>
@endsection

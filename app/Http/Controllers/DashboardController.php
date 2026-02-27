<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main user dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        
        // Get user's active colocations first
        $userActiveColocations = $user->colocations()
            ->wherePivot('status', 'active')
            ->pluck('id');

        // Financial Summary
        $totalExpenses = $user->expenses()->whereIn('colocation_id', $userActiveColocations)->sum('amount');
        $totalPayments = $user->payments()->whereIn('colocation_id', $userActiveColocations)->sum('amount');
        $balance = $totalPayments - $totalExpenses;
        
        // Colocation Statistics
        $userColocations = $user->colocations()
            ->with(['expenses', 'payments', 'users'])
            ->get();
            
        $activeColocations = $userColocations->where('pivot.status', 'active')->count();
        $totalColocations = $userColocations->count();
        // Monthly Statistics
        $currentMonthExpenses = $user->expenses()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
            
        $currentMonthPayments = $user->payments()
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');
        
        // Recent Activity
        $recentExpenses = $user->expenses()
            ->whereIn('colocation_id', $userActiveColocations)
            ->with('category', 'colocation')
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();
            
        $recentPayments = $user->payments()
            ->whereIn('colocation_id', $userActiveColocations)
            ->with('colocation')
            ->orderBy('payment_date', 'desc')
            ->take(5)
            ->get();
            
        // User Points/Reputation
        $userPoints = $user->points ?? 0;
        
        // Quick Stats
        $totalExpensesCount = $user->expenses()->count();
        $totalPaymentsCount = $user->payments()->count();

        return view('dashboard.user', compact(
            'totalExpenses',
            'totalPayments', 
            'balance',
            'recentExpenses',
            'recentPayments',
            'userColocations',
            'activeColocations',
            'totalColocations',
            'currentMonthExpenses',
            'currentMonthPayments',
            'userPoints',
            'totalExpensesCount',
            'totalPaymentsCount',
        ));
    }

    /**
     * Display the admin dashboard.
     */
    public function admin(): View
    {
        return view('dashboard.admin');
    }
}

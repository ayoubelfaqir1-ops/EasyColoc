<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Colocation;
use App\Services\BalanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BalancesController extends Controller
{
    protected $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }
    /**
     * Display balances for all users in active colocation.
     */
    public function index(): View
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('status', 'active')->first();

        if (!$colocation) {
            return view('user.balances', [
                'netBalance' => 0,
                'totalOwed' => 0,
                'totalOwing' => 0,
                'balances' => collect()
            ]);
        }

        // Use BalanceService to calculate balances and settlements
        $balanceData = $this->balanceService->calculate($colocation);
        $rawBalances = $balanceData['balances'];
        $settlements = $balanceData['settlements'];

        // Convert raw balances to the format expected by the view
        $balances = collect();
        $totalOwed = 0;
        $totalOwing = 0;
        $netBalance = 0;

        foreach ($rawBalances as $userId => $amount) {
            $userModel = User::find($userId);
            if (!$userModel) continue;

            $balanceData = [
                'user' => $userModel,
                'amount' => $amount,
                'status' => $amount >= 0 ? 'Owed to you' : 'You owe'
            ];

            $balances->push($balanceData);

            // Calculate totals
            if ($amount > 0) {
                $totalOwed += $amount;
            } else {
                $totalOwing += abs($amount);
            }

            // Get current user's net balance
            if ($userId == $user->id) {
                $netBalance = $amount;
            }
        }

        // Pass settlements to view for display
        return view('user.balances', compact(
            'netBalance',
            'totalOwed', 
            'totalOwing',
            'balances',
            'settlements'
        ));
    }
}

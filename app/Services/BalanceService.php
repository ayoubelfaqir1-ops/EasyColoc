<?php

namespace App\Services;

use App\Models\Colocation;
use Illuminate\Support\Collection;

class BalanceService
{
    public function calculate(Colocation $colocation): array
    {
        $balances    = $this->computeRawBalances($colocation);
        $settlements = $this->simplifyDebts($balances, $colocation);

        return [
            'balances'    => $balances,
            'settlements' => $settlements,
        ];
    }

    // -----------------------------------------------------------------------
    // STEP 1 — Raw balance per member
    // -----------------------------------------------------------------------

    private function computeRawBalances(Colocation $colocation): array
    {
        // Load all active users with their user model
        $users = $colocation->users()
            ->withPivot('role', 'status')
            ->wherePivot('status', 'active')
            ->get();

        $balances = [];

        foreach ($users as $user) {
            $userId = $user->id;

            // Money this user actually paid out of their pocket
            $totalPaid = $colocation->expenses()
                ->where('user_id', $userId)  // FIXED: was 'paid_by'
                ->sum('amount');

            // This user's cumulative share across all expenses
            // (joins through expense_splits so we only count
            //  expenses that belong to this colocation)
            $totalOwed = \DB::table('expenses_split')  // FIXED: was 'expense_splits'
                ->join('expenses', 'expenses.id', '=', 'expenses_split.expense_id')
                ->where('expenses.colocation_id', $colocation->id)
                ->where('expenses_split.user_id', $userId)
                ->sum('expenses_split.amount');

            // Cash the user already received from others
            $paymentsReceived = $colocation->payments()
                ->where('paid_to', $userId)  // FIXED: was 'payee_id'
                ->sum('amount');

            // Cash the user already sent to others
            $paymentsMade = $colocation->payments()
                ->where('user_id', $userId)  // FIXED: was 'payer_id'
                ->sum('amount');

            // Positive  → user is owed money (creditor)
            // Negative  → user owes money  (debtor)
            $balances[$userId] = round(
                $totalPaid - $totalOwed + $paymentsMade - $paymentsReceived,
                2
            );
        }

        return $balances;  // ['userId' => float, ...]
    }

    // -----------------------------------------------------------------------
    // STEP 2 — Greedy simplification: turn balances into transactions
    // -----------------------------------------------------------------------

    private function simplifyDebts(array $balances, Colocation $colocation): array
    {
        // We need User models to build the settlement objects
        $users = $colocation->users()
            ->withPivot('role', 'status')
            ->wherePivot('status', 'active')
            ->get()
            ->keyBy('id');

        // Split into creditors (owed money) and debtors (owe money)
        $creditors = [];
        $debtors   = [];

        foreach ($balances as $userId => $balance) {
            if ($balance > 0.01) {
                $creditors[] = ['user' => $users[$userId], 'amount' => $balance];
            } elseif ($balance < -0.01) {
                $debtors[]   = ['user' => $users[$userId], 'amount' => abs($balance)];
            }
            // balances between -0.01 and +0.01 are treated as settled (float noise)
        }

        // Sort both lists descending by amount so we match
        // the biggest debtor with the biggest creditor first
        usort($creditors, fn($a, $b) => $b['amount'] <=> $a['amount']);
        usort($debtors,   fn($a, $b) => $b['amount'] <=> $a['amount']);

        $settlements = [];

        // Greedy loop
        while (!empty($debtors) && !empty($creditors)) {
            // Take the largest debtor and largest creditor
            $debtor   = array_shift($debtors);
            $creditor = array_shift($creditors);

            // The transaction amount is the smaller of the two
            $amount = min($debtor['amount'], $creditor['amount']);

            $settlements[] = [
                'from'   => $debtor['user'],    // who pays
                'to'     => $creditor['user'],  // who receives
                'amount' => round($amount, 2),
            ];

            // Reduce both sides by the transaction amount
            $debtor['amount']   = round($debtor['amount']   - $amount, 2);
            $creditor['amount'] = round($creditor['amount'] - $amount, 2);

            // If they still have a remaining balance, put them back
            // at the FRONT of their list so they are processed next
            if ($debtor['amount'] > 0.01) {
                array_unshift($debtors, $debtor);
            }

            if ($creditor['amount'] > 0.01) {
                array_unshift($creditors, $creditor);
            }
        }

        return $settlements;
        // Each element: ['from' => User, 'to' => User, 'amount' => float]
    }
}

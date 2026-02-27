<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(): View
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('status', 'active')->first();

        if (!$colocation) {
            return view('payments.index', ['payments' => collect()]);
        }

        // Only show payments made through mark as paid (balance settlements)
        $payments = Payment::with(['user', 'paidToUser'])
            ->where('colocation_id', $colocation->id)
            ->where('description', 'Balance settlement')
            ->orderBy('payment_date', 'desc')
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('status', 'active')->first();

        if (!$colocation) {
            return redirect()
                ->route('balances.index')
                ->with('error', 'No active colocation found');
        }

        $validated = $request->validate([
            'paid_to' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'payment_date' => 'required|date',
        ]);

        $validated['user_id'] = $user->id;
        $validated['colocation_id'] = $colocation->id;
        $validated['payment_type'] = 'CASH';

        $payment = Payment::create($validated);

        return redirect()
            ->route('balances.index')
            ->with('success', 'Payment recorded successfully!');
    }
}

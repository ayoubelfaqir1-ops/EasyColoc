<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('status', 'active')->first();
        $expenses = collect();
        $categories = Category::all();

        if ($colocation) {
            $expenses = Expense::with(['user', 'colocation', 'category'])
                ->where('colocation_id', $colocation->id)
                ->get();
        }

        return view('expenses.index', compact('expenses', 'colocation', 'categories'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'categorie_id' => 'nullable|exists:categories,id',
        ]);

        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('status', 'active')->first();

        if (!$colocation) {
            return response()->json(['message' => 'No active colocation found'], 403);
        }

        $expense = Expense::create([
            'user_id' => $user->id,
            'colocation_id' => $colocation->id,
            'categorie_id' => $request->categorie_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        $colocationUsers = $colocation->users()->get();
        $userCount = $colocationUsers->count();
        
        foreach ($colocationUsers as $colocationUser) {
            // Create expense split
            $expense->splits()->create([
                'user_id' => $colocationUser->id,       
                'amount' => $request->amount / $userCount,
            ]);
        }

        return response()->json(['message' => 'Expense created successfully', 'expense' => $expense], 201);
    }


}

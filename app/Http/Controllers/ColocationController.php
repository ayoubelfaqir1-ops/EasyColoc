<?php

namespace App\Http\Controllers;

use App\Models\Colocation;
use App\Models\ExpenseSplit;
use App\Services\BalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ColocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get user's colocations with relationships
        $colocations = $user->colocations()
            ->with(['users', 'expenses', 'payments'])
            ->withPivot('role', 'status')
            ->get();
            
        // Add statistics to each colocation
        $colocations->each(function ($colocation) use ($user) {
            $colocation->total_expenses = $colocation->expenses->sum('amount');
            $colocation->total_payments = $colocation->payments->sum('amount');
            $colocation->balance = $colocation->total_payments - $colocation->total_expenses;
            $colocation->member_count = $colocation->users->count();
            $colocation->user_role = $colocation->pivot->role;
            $colocation->user_status = $colocation->pivot->status;
        });

        return view('colocations.index', compact('colocations'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:colocations,name'
        ]);

        $user = auth()->user();
        $hasActiveColocation = $user->colocations()
            ->wherePivot('status', 'active')
            ->exists();

        if ($hasActiveColocation) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active colocation. Leave or close it before creating a new one.'
            ], 403);
        }
        
        try {
            // Create the colocation with just the name
            $colocation = Colocation::create([
                'name' => $validated['name'],
            ]);
            
            // Add the creator as owner
            $colocation->users()->attach($user->id, [
                'role' => 'owner',
                'status' => 'active'
            ]);

            $user->assignRole('owner');
            
            // Return JSON response for AJAX
            return response()->json([
                'success' => true,
                'message' => 'Colocation created successfully!',
                'colocation' => $colocation
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating colocation: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Leave a colocation.
     */
    public function leave(Colocation $colocation)
    {
        $user = auth()->user();
        $membership = $colocation->users()
            ->where('user_id', $user->id)
            ->withPivot('role', 'status')
            ->first();

        // Check if user is part of this colocation
        if (!$membership) {
            return response()->json([
                'success' => false,
                'message' => 'You are not a member of this colocation.'
            ], 403);
        }

        $role = $membership->pivot->role ?? null;

        $balanceData = app(BalanceService::class)->calculate($colocation);
        $balances = $balanceData['balances'] ?? [];

        if ($role === 'owner') {
            $hasUnsettledBalances = collect($balances)->contains(function ($amount) {
                return abs((float) $amount) > 0.01;
            });

            if ($hasUnsettledBalances) {
                return response()->json([
                    'success' => false,
                    'message' => 'All members must settle their balances before anyone can leave the colocation.'
                ], 403);
            }

            $otherUsersCount = $colocation->users()->where('user_id', '!=', $user->id)->count();
            if ($otherUsersCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Owners cannot leave their own colocation while other members are present. Please delete the colocation or transfer ownership first.'
                ], 403);
            }
        }

        if ($role === 'member') {
            $userBalance = (float) ($balances[$user->id] ?? 0);
            if ($userBalance < -0.01) {
                $owner = $colocation->users()
                    ->wherePivot('role', 'owner')
                    ->first();

                DB::transaction(function () use ($colocation, $user, $owner, $userBalance) {
                    $remaining = round(abs($userBalance), 2);

                    if ($owner) {
                        $splits = ExpenseSplit::query()
                            ->where('user_id', $user->id)
                            ->whereIn('expense_id', function ($query) use ($colocation) {
                                $query->select('id')
                                    ->from('expenses')
                                    ->where('colocation_id', $colocation->id);
                            })
                            ->orderBy('id')
                            ->get();

                        foreach ($splits as $split) {
                            if ($remaining <= 0.01) {
                                break;
                            }

                            $splitAmount = (float) $split->amount;
                            if ($splitAmount <= $remaining + 0.01) {
                                $split->user_id = $owner->id;
                                $split->save();
                                $remaining = round($remaining - $splitAmount, 2);
                                continue;
                            }

                            $split->amount = round($splitAmount - $remaining, 2);
                            $split->save();

                            ExpenseSplit::create([
                                'expense_id' => $split->expense_id,
                                'user_id' => $owner->id,
                                'amount' => $remaining,
                            ]);

                            $remaining = 0;
                        }
                    }

                    $user->points = max(0, (int) ($user->points ?? 0) - 1);
                    $user->save();
                });
            }
        }

        try {
            // Remove user from colocation
            $colocation->users()->detach($user->id);
            
            // Remove owner/member role if user has no other colocations
            if ($user->colocations()->count() === 0) {
                $user->removeRole('owner');
                $user->removeRole('member');
            }

            return response()->json([
                'success' => true,
                'message' => 'You have successfully left the colocation.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error leaving colocation: ' . $e->getMessage()
            ], 500);
        }
    }
}

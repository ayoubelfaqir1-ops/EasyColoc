<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseSplit extends Model
{
    /** @use HasFactory<\Database\Factories\ExpenseSplitFactory> */
    use HasFactory;

    protected $table = 'expenses_split';
    protected $fillable = [
        'expense_id',
        'user_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the expense that owns the split.
     */
    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    /**
     * Get the user that owns the split.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

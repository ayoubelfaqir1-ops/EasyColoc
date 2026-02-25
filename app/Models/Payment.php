<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'colocation_id',
        'paid_to',
        'amount',
        'payment_type',
        'description',
        'payment_date',
        'reference',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    /**
     * Get the user that made the payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who received the payment.
     */
    public function paidToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_to');
    }

    /**
     * Get the colocation for the payment.
     */
    public function colocation(): BelongsTo
    {
        return $this->belongsTo(Colocation::class);
    }

    /**
     * Scope a query to only include cash payments.
     */
    public function scopeCash($query)
    {
        return $query->where('payment_type', 'CASH');
    }

    /**
     * Scope a query to only include bank transfers.
     */
    public function scopeBankTransfer($query)
    {
        return $query->where('payment_type', 'BANK_TRANSFER');
    }

    /**
     * Scope a query to only include digital payments.
     */
    public function scopeDigital($query)
    {
        return $query->where('payment_type', 'DIGITAL');
    }

    /**
     * Scope a query to only include completed payments.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'COMPLETED');
    }

    /**
     * Scope a query to only include pending payments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    /**
     * Scope a query to only include failed payments.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'FAILED');
    }
}

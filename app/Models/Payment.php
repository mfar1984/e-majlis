<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Wang masuk, atau wang dipulangkan apabila refund_of diisi.
 */
#[Fillable(['order_id', 'refund_of', 'staff_id', 'provider', 'reference', 'status', 'amount', 'method', 'reason', 'detail', 'checkout_url', 'is_test', 'completed_at'])]
class Payment extends Model
{
    public const CHIP = 'chip';

    public const MANUAL = 'manual';

    public const PENDING = 'pending';

    public const DONE = 'done';

    public const FAILED = 'failed';

    public const CANCELLED = 'cancelled';

    /** Cara bayaran yang boleh direkod sendiri oleh staf. */
    public const MANUAL_METHODS = ['transfer', 'duitnow', 'cash'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'is_test' => 'boolean', 'completed_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function original(): BelongsTo
    {
        return $this->belongsTo(self::class, 'refund_of');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(self::class, 'refund_of');
    }

    /**
     * Baki yang masih boleh dipulangkan. Pulangan yang sedang diproses turut dikira, supaya wang tidak dipulangkan dua kali.
     */
    public function refundable(): int
    {
        if ($this->refund_of || $this->status !== self::DONE) {
            return 0;
        }

        return $this->amount - (int) $this->refunds()->whereIn('status', [self::PENDING, self::DONE])->sum('amount');
    }

    public function scopeIncoming(Builder $query): void
    {
        $query->whereNull('refund_of');
    }

    public function scopeRefund(Builder $query): void
    {
        $query->whereNotNull('refund_of');
    }
}

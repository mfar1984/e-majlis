<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Panggilan daripada CHIP. Kandungannya mengandungi data pelanggan, jadi rekod dibuang selepas 90 hari.
 */
#[Fillable(['fingerprint', 'event', 'reference', 'order_id', 'status', 'attempts', 'error', 'payload'])]
class WebhookCall extends Model
{
    use MassPrunable;

    public const DONE = 'done';

    public const FAILED = 'failed';

    public const IGNORED = 'ignored';

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function prunable(): Builder
    {
        return self::query()->where('created_at', '<', now()->subDays(90));
    }
}

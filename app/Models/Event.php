<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu majlis pelanggan.
 */
#[Fillable(['customer_id', 'name', 'type', 'starts_at', 'venue', 'card', 'song_id', 'guest_limit', 'rsvp_on', 'gift_on', 'map_on', 'floor'])]
class Event extends Model
{
    protected $attributes = ['active' => false, 'album_days' => 0, 'hall_display' => false, 'rsvp_on' => true, 'gift_on' => false, 'map_on' => true, 'views' => 0];

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime', 'active' => 'boolean', 'hall_display' => 'boolean',
            'rsvp_on' => 'boolean', 'gift_on' => 'boolean', 'map_on' => 'boolean', 'floor' => 'array',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function coveredBy(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'covered_by');
    }

    /**
     * Hari terakhir album dibuka, atau null jika majlis ini tiada kamera atau belum bertarikh.
     */
    public function albumUntil(): ?CarbonImmutable
    {
        return $this->album_days ? $this->starts_at?->setTimezone(config('admin.timezone'))->addDays($this->album_days) : null;
    }

    /**
     * Kira semula apa yang majlis ini berhak dapat, daripada tempahan yang masih dibayar.
     */
    public function refreshRights(): void
    {
        $orders = Order::query()->with('items')->where('status', Order::PAID)
            ->where(fn (Builder $query) => $query->where('event_id', $this->id)->orWhere('id', $this->covered_by))
            ->orderBy('paid_at')->orderBy('id')->get();

        $plan = null;
        $days = $extra = 0;
        $hall = false;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if ($item->kind === OrderItem::PLAN && ($item->terms['days'] ?? 0) >= $days) {
                    $plan = $item->item;
                    $days = $item->terms['days'] ?? 0;
                }

                // Tambahan hanya untuk majlis dalam tempahan itu sendiri, bukan majlis lain yang diliputi.
                if ($item->kind === OrderItem::ADDON && $order->event_id === $this->id) {
                    $extra += $item->terms['days'] ?? 0;
                    $hall = $hall || $item->item === 'hall';
                }
            }
        }

        $this->forceFill([
            'active' => $orders->isNotEmpty(),
            'plan' => $plan,
            'album_days' => $days ? $days + $extra : 0,
            'hall_display' => $hall,
        ])->save();
    }

    /**
     * Majlis hari ini, akan datang (termasuk yang belum bertarikh) atau sudah berlalu, mengikut hari di Malaysia.
     */
    public function scopeDuring(Builder $query, string $tab): void
    {
        $today = CarbonImmutable::today(config('admin.timezone'));

        match ($tab) {
            'today' => $query->where('starts_at', '>=', $today->utc())->where('starts_at', '<', $today->addDay()->utc()),
            'past' => $query->where('starts_at', '<', $today->utc()),
            default => $query->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '>=', $today->addDay()->utc())),
        };
    }
}

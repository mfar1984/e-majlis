<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jawapan satu keluarga atau kumpulan. 'pax' termasuk orang yang menjawab.
 */
#[Fillable(['name', 'phone', 'reply', 'pax', 'members', 'wish', 'seat_table', 'by_staff'])]
class Rsvp extends Model
{
    public const YES = 'yes';

    public const REPLIES = [self::YES, 'maybe', 'no'];

    protected function casts(): array
    {
        return ['members' => 'array', 'pax' => 'integer', 'by_staff' => 'boolean'];
    }

    protected function phone(): Attribute
    {
        return Attribute::set(Customer::normalise(...));
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

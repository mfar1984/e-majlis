<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['song_category_id', 'song_licence_id', 'title', 'style', 'seconds', 'path', 'published'])]
class Song extends Model
{
    protected function casts(): array
    {
        return ['published' => 'boolean', 'seconds' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SongCategory::class, 'song_category_id');
    }

    public function licence(): BelongsTo
    {
        return $this->belongsTo(SongLicence::class, 'song_licence_id');
    }

    /**
     * Lagu yang boleh dipilih pelanggan: diterbitkan, dan lesennya masih sah hari ini.
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('published', true)->whereHas('licence', fn (Builder $licence) => $licence
            ->whereNull('expires_on')
            ->orWhereDate('expires_on', '>=', now(config('admin.timezone'))->toDateString()));
    }
}

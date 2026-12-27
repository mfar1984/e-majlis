<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Bukti bahawa lagu boleh digunakan. Tanpa tarikh tamat bermaksud ia kekal sah.
 */
#[Fillable(['name', 'holder', 'reference', 'expires_on'])]
class SongLicence extends Model
{
    protected function casts(): array
    {
        return ['expires_on' => 'date:Y-m-d'];
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }

    public function valid(): bool
    {
        return $this->expires_on === null || $this->expires_on->toDateString() >= now(config('admin.timezone'))->toDateString();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['names'])]
class SongCategory extends Model
{
    protected function casts(): array
    {
        return ['names' => 'array'];
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }

    public function name(): string
    {
        return $this->names[app()->getLocale()] ?? $this->names['ms'];
    }
}

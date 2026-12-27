<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Susun atur dewan sedia ada yang boleh dijadikan permulaan oleh pelanggan.
 */
#[Fillable(['name', 'tables', 'seats', 'published', 'items'])]
class FloorPlan extends Model
{
    protected function casts(): array
    {
        return ['published' => 'boolean', 'items' => 'array'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;

/**
 * Rekod log. Tiada laluan untuk mengubah atau memadamnya.
 */
#[Unguarded]
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIVITY = 'activity';

    public const SECURITY = 'security';

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }
}

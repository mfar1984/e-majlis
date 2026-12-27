<?php

namespace App\Models;

use App\Support\Permissions;
use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kumpulan staf. Kumpulan Administrator dikunci supaya pemilik tidak boleh terkunci di luar.
 */
#[Fillable(['name', 'permissions'])]
class Role extends Model
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_administrator' => 'boolean',
            'permissions' => 'array',
        ];
    }

    /**
     * @return HasMany<Staff, $this>
     */
    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    /**
     * @return array<int, string>
     */
    public function granted(): array
    {
        return $this->is_administrator ? Permissions::all() : Permissions::clean($this->permissions ?? []);
    }

    /**
     * Kumpulan Administrator, dan kumpulan permulaan jika belum ada apa-apa kumpulan.
     */
    public static function administrator(): self
    {
        $role = self::query()->where('is_administrator', true)->first();

        if ($role) {
            return $role;
        }

        $role = new self(['name' => 'Administrator', 'permissions' => []]);
        $role->is_administrator = true;
        $role->save();

        foreach (config('admin.starter_roles') as $name => $permissions) {
            self::query()->firstOrCreate(['name' => $name], ['permissions' => Permissions::clean($permissions)]);
        }

        return $role;
    }
}

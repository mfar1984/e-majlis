<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Staff>
 */
class StaffFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'role_id' => Role::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('kata-laluan-ujian'),
            'status' => Staff::ACTIVE,
        ];
    }

    public function administrator(): static
    {
        return $this->state(fn () => ['role_id' => Role::administrator()->id]);
    }

    /**
     * @param  array<int, string>  $permissions
     */
    public function can(array $permissions): static
    {
        return $this->state(fn () => ['role_id' => Role::factory()->can($permissions)]);
    }

    public function status(string $status): static
    {
        return $this->state(['status' => $status]);
    }
}

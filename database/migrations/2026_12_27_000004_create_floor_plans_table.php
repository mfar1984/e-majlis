<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floor_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->unsignedSmallInteger('tables')->default(0);
            $table->unsignedSmallInteger('seats')->default(0);
            $table->boolean('published')->default(false);
            $table->json('items');
            $table->timestamps();
        });

        // Tiga susun atur permulaan. Semuanya boleh diubah atau dipadam dalam panel.
        foreach ([['Hall for 120', 'round', 10, 4, 3], ['Restaurant for 64', 'square', 8, 4, 2], ['Tent for 80', 'round', 10, 4, 2]] as [$name, $shape, $seats, $columns, $rows]) {
            $items = [
                ['id' => 'k1', 'kind' => 'marker', 'what' => 'pelamin', 'x' => 600, 'y' => 70, 'turn' => 0],
                ['id' => 'k2', 'kind' => 'marker', 'what' => 'entrance', 'x' => 600, 'y' => 810, 'turn' => 0],
                ['id' => 'k3', 'kind' => 'marker', 'what' => 'buffet', 'x' => 180, 'y' => 810, 'turn' => 0],
            ];

            for ($n = 0; $n < $columns * $rows; $n++) {
                $items[] = ['id' => 'm'.($n + 1), 'kind' => 'table', 'shape' => $shape, 'label' => 'M'.($n + 1), 'seats' => $seats, 'role' => 'guest', 'x' => [190, 410, 790, 1010][$n % $columns], 'y' => 250 + 190 * intdiv($n, $columns), 'turn' => 0];
            }

            DB::table('floor_plans')->insert([
                'name' => $name, 'tables' => $columns * $rows, 'seats' => $columns * $rows * $seats, 'published' => true,
                'items' => json_encode($items), 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('floor_plans');
    }
};

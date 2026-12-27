<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris bagi setiap keluarga atau kumpulan. Mereka duduk semeja, jadi meja disimpan di sini juga.
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('phone', 20)->nullable();
            $table->string('reply', 6);
            $table->unsignedSmallInteger('pax')->default(1);
            $table->json('members')->nullable();
            $table->string('wish', 500)->nullable();
            $table->string('seat_table', 12)->nullable();
            $table->boolean('by_staff')->default(false);
            $table->timestamps();
            $table->index(['event_id', 'reply']);
        });

        // Gambar, video dan ucapan suara tetamu. Failnya peribadi, dalam R2 atau storage/app/private.
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 6);
            $table->string('disk', 10);
            $table->string('path');
            $table->string('thumb')->nullable();
            $table->string('mime', 60);
            $table->unsignedBigInteger('size');
            $table->string('guest', 80)->nullable();
            $table->string('table_label', 12)->nullable();
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();
            $table->index(['event_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
        Schema::dropIfExists('rsvps');
    }
};

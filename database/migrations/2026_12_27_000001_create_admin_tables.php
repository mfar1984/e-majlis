<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->boolean('is_administrator')->default(false);
            $table->json('permissions');
            $table->timestamps();
        });

        // Staf berasingan daripada users (pelanggan), jadi akaun pelanggan tidak boleh masuk ke panel admin.
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->restrictOnDelete();
            $table->string('name', 80);
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->string('status', 12)->default('invited')->index();
            $table->string('locale', 5)->nullable();
            $table->string('invite_token', 64)->nullable()->unique();
            $table->timestamp('invite_expires_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Nama pelaku disimpan sebagai teks supaya rekod kekal walaupun akaun staf dipadam.
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 10);
            $table->string('event', 40);
            $table->string('status', 8)->nullable();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('actor')->nullable();
            $table->string('subject')->nullable();
            $table->json('changes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('device', 80)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['channel', 'created_at']);
            $table->index(['event', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('roles');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('token', 40)->unique();
            $table->string('kind', 10);
            $table->string('status', 10);
            $table->string('name', 80);
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('locale', 5);
            $table->string('subject', 120);
            // Masa mesej terakhir. Senarai "New" disusun mengikut tempoh menunggu.
            $table->timestamp('last_at');
            $table->timestamps();
            $table->index(['kind', 'status', 'last_at']);
        });

        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->boolean('from_staff')->default(false);
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->text('body');
            $table->timestamp('emailed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
        Schema::dropIfExists('tickets');
    }
};

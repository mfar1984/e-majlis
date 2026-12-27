<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pelanggan, majlis, tempahan dan bayaran. Semua jumlah wang disimpan dalam sen.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable()->index();
            $table->string('locale', 5)->default('ms');
            $table->text('note')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('type', 40);
            $table->timestamp('starts_at')->nullable()->index();
            $table->string('venue', 200)->nullable();
            $table->string('card', 80)->nullable();
            $table->foreignId('song_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('guest_limit')->nullable();
            $table->boolean('rsvp_on')->default(true);
            $table->boolean('gift_on')->default(false);
            $table->boolean('map_on')->default(true);
            $table->unsignedInteger('views')->default(0);
            // Hak majlis, dikira semula daripada tempahan yang telah dibayar.
            $table->boolean('active')->default(false);
            $table->string('plan', 20)->nullable();
            $table->unsignedSmallInteger('album_days')->default(0);
            $table->boolean('hall_display')->default(false);
            $table->json('floor')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('event_id')->constrained()->restrictOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('status', 12)->default('pending');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total');
            $table->text('note')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        // Pakej Double dan Korporat meliputi lebih daripada satu majlis.
        Schema::table('events', fn (Blueprint $table) => $table->foreignId('covered_by')->nullable()->after('active')->constrained('orders')->nullOnDelete());

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 10);
            $table->string('item', 80);
            $table->string('name', 120);
            $table->unsignedInteger('list_price');
            $table->unsignedInteger('price');
            // Salinan syarat pakej semasa dibeli, supaya perubahan harga atau tempoh tidak mengubah tempahan lama.
            $table->json('terms')->nullable();
            $table->index(['kind', 'item']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('refund_of')->nullable()->constrained('payments')->restrictOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('provider', 10);
            $table->string('reference', 80)->nullable();
            $table->string('status', 12);
            $table->unsignedInteger('amount');
            $table->string('method', 40)->nullable();
            $table->string('reason', 160)->nullable();
            $table->string('detail')->nullable();
            $table->text('checkout_url')->nullable();
            $table->boolean('is_test')->default(false);
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();
            $table->unique(['provider', 'reference']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('webhook_calls', function (Blueprint $table) {
            $table->id();
            $table->char('fingerprint', 64)->unique();
            $table->string('event', 60);
            $table->string('reference', 80)->nullable();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 12);
            $table->unsignedSmallInteger('attempts')->default(1);
            $table->string('error')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('events', fn (Blueprint $table) => $table->dropConstrainedForeignId('covered_by'));

        foreach (['webhook_calls', 'payments', 'order_items', 'orders', 'events', 'customers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

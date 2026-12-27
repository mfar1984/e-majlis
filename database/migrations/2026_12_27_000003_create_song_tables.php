<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('song_categories', function (Blueprint $table) {
            $table->id();
            $table->json('names');
            $table->timestamps();
        });

        Schema::create('song_licences', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('holder', 120)->nullable();
            $table->string('reference', 200)->nullable();
            $table->date('expires_on')->nullable();
            $table->timestamps();
        });

        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('song_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('song_licence_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title', 100);
            $table->string('style', 100)->nullable();
            $table->unsignedSmallInteger('seconds');
            $table->string('path');
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        // Kategori permulaan. Semuanya boleh diubah atau dipadam dalam panel.
        foreach ([['Tradisional', 'Traditional', '传统'], ['Romantik', 'Romantic', '浪漫'], ['Islamik', 'Islamic', '伊斯兰'], ['Party', 'Party', '派对']] as [$ms, $en, $zh]) {
            DB::table('song_categories')->insert(['names' => json_encode(compact('ms', 'en', 'zh'), JSON_UNESCAPED_UNICODE), 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
        Schema::dropIfExists('song_licences');
        Schema::dropIfExists('song_categories');
    }
};

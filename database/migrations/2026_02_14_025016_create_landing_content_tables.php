<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Sliders (Hero Section)
        Schema::create('landing_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image_path');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Programs (6 Poin Program Kerja)
        Schema::create('landing_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon_name')->default('Handshake'); // Lucide icon name
            $table->string('image_path')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Leaders (Struktur Organisasi)
        Schema::create('landing_leaders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position'); // e.g., 'Ketua DPD', 'Ketua DPC Sleman'
            $table->enum('type', ['dpd', 'dpc', 'wing'])->default('dpd');
            $table->string('region_id')->nullable(); 
            $table->string('image_path')->nullable();
            $table->text('bio')->nullable();
            $table->json('social_links')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // News (Berita / Artikel)
        Schema::create('landing_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->string('image_path')->nullable();
            $table->string('author')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_news');
        Schema::dropIfExists('landing_leaders');
        Schema::dropIfExists('landing_programs');
        Schema::dropIfExists('landing_sliders');
    }
};

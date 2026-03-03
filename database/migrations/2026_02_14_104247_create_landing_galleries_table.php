<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('caption');
            $table->string('image_path');
            $table->string('instagram_url')->nullable();
            $table->integer('likes')->default(0);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_galleries');
    }
};

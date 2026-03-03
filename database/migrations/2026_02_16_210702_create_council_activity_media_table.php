<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('council_activity_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('council_activity_id')->constrained('council_activities')->cascadeOnDelete();
            $table->string('file_path');
            $table->enum('media_type', ['photo', 'video'])->default('photo');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('council_activity_media');
    }
};

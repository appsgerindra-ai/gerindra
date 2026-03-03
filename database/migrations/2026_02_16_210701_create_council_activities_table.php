<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('council_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('council_member_id')->constrained('council_members')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('activity_date');
            $table->time('activity_time')->nullable();
            $table->string('location');
            $table->string('category')->default('umum'); // rapat, kunjungan, sosialisasi, pelatihan, umum
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('council_activities');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_leaders', function (Blueprint $table) {
            $table->json('education')->nullable()->after('bio');
            $table->json('experience')->nullable()->after('education');
        });
    }

    public function down(): void
    {
        Schema::table('landing_leaders', function (Blueprint $table) {
            $table->dropColumn(['education', 'experience']);
        });
    }
};

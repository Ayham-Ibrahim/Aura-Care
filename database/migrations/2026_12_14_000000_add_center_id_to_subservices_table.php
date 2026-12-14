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
        Schema::table('subservices', function (Blueprint $table) {
            // كل خدمة فرعية يملكها مركز واحد
            $table->foreignId('center_id')->nullable()->after('service_id')
                ->constrained('centers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subservices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('center_id');
        });
    }
};

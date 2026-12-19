<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->string('type')->default('absence')->after('date'); // absence ou retard
            $table->foreignId('saisi_par')->nullable()->after('justifiee')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->dropForeign(['saisi_par']);
            $table->dropColumn(['type', 'saisi_par']);
        });
    }
};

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
       Schema::create('matieres', function (Blueprint $table) {
    $table->id();
    $table->string('libelle');
    $table->decimal('coefficient', 4, 2)->default(1);
    $table->foreignId('enseignant_id')->nullable()->constrained('users')->nullOnDelete();
    $table->foreignId('classe_id')->constrained('classes')->cascadeOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};

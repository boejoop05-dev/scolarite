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
    {Schema::create('notes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('eleve_id')->constrained()->cascadeOnDelete();
    $table->foreignId('matiere_id')->constrained()->cascadeOnDelete();
    $table->unsignedTinyInteger('trimestre'); // 1, 2 ou 3
    $table->decimal('valeur', 4, 2);          // sur 20
    $table->date('date_evaluation');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
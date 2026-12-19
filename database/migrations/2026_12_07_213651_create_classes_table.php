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
      Schema::create('classes', function (Blueprint $table) {
    $table->id();
    $table->string('libelle');
    $table->string('niveau');
    $table->string('annee_scolaire'); // ex : 2025-2026
    $table->foreignId('enseignant_referent_id')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
});
  }
  public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};

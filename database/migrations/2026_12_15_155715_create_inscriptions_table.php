<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('eleve_id')->nullable()->constrained('eleves')->nullOnDelete();
            $table->foreignId('classe_id')->constrained('classes');
            $table->string('annee_scolaire');
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->string('acte_naissance');
            $table->string('dernier_bulletin')->nullable();
            $table->string('photo')->nullable();
            $table->string('statut')->default('en_attente');
            $table->string('motif_refus')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
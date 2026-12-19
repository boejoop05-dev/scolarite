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
        Schema::create('paiements', function (Blueprint $table) {
    $table->id();
    $table->foreignId('eleve_id')->constrained()->cascadeOnDelete();
    $table->decimal('montant', 10, 2);
    $table->date('date');
    $table->string('type'); // inscription, mensualité...
    $table->string('recu_numero')->unique();
    $table->string('statut')->default('payé');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};

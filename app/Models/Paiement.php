<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    public const TYPES = [
        'inscription' => "Frais d'inscription",
        'scolarite'   => 'Frais de scolarité',
        'examen'      => "Frais d'examen",
        'autre'       => 'Autre',
    ];

    protected $fillable = ['eleve_id', 'montant', 'date', 'type', 'recu_numero', 'statut'];

    protected $casts = ['date' => 'date'];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}

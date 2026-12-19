<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = [
        'parent_id', 'eleve_id', 'classe_id', 'annee_scolaire',
        'nom', 'prenom', 'date_naissance',
        'acte_naissance', 'dernier_bulletin', 'photo',
        'statut', 'motif_refus', 'traite_par', 'traite_le',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'traite_le' => 'datetime',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function traitePar()
    {
        return $this->belongsTo(User::class, 'traite_par');
    }
}

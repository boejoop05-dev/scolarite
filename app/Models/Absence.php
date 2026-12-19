<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = [
        'eleve_id', 'date', 'type', 'heure_debut', 'heure_fin',
        'motif', 'justifiee', 'saisi_par',
    ];

    protected $casts = [
        'date' => 'date',
        'justifiee' => 'boolean',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}

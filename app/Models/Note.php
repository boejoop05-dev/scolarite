<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['eleve_id', 'matiere_id', 'trimestre', 'valeur', 'date_evaluation'];

    protected $casts = ['date_evaluation' => 'date'];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }
}

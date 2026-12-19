<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $classe_id
 * @property int|null $enseignant_id
 * @property string $libelle
 * @property-read Classe $classe
 * @property-read User $enseignant
 */
class Matiere extends Model
{
    protected $fillable = ['libelle', 'coefficient', 'enseignant_id', 'classe_id'];

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}

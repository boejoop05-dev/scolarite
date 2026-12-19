<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $libelle
 * @property string $niveau
 * @property string $annee_scolaire
 * @property int|null $enseignant_referent_id
 */
class Classe extends Model
{
    protected $fillable = ['libelle', 'niveau', 'annee_scolaire', 'enseignant_referent_id'];

    public function eleves()
    {
        return $this->hasMany(Eleve::class);
    }

    public function matieres()
    {
        return $this->hasMany(Matiere::class);
    }

    public function referent()
    {
        return $this->belongsTo(User::class, 'enseignant_referent_id');
    }
}
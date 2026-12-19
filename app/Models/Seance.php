<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $matiere_id
 * @property int $jour
 * @property string $salle
 * @property string $heure_debut
 * @property string $heure_fin
 * @property-read Matiere $matiere
 */
class Seance extends Model
{
    protected $fillable = ['matiere_id', 'salle', 'jour', 'heure_debut', 'heure_fin'];

    public const JOURS = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    // Retourne la liste des conflits pour un cours qu'on voudrait placer (liste vide = aucun conflit)
    public static function conflits(int $matiereId, int $jour, string $debut, string $fin, string $salle, ?int $ignorerId = null): array
    {
        $matiere = Matiere::findOrFail($matiereId);

        // Les séances du même jour qui se chevauchent avec la plage demandée
        $chevauchent = self::with('matiere.classe', 'matiere.enseignant')
            ->where('jour', $jour)
            ->where('heure_debut', '<', $fin)
            ->where('heure_fin', '>', $debut)
            ->when($ignorerId, fn ($q) => $q->where('id', '!=', $ignorerId))
            ->get();

        $messages = [];

        foreach ($chevauchent as $autre) {
            $plage = substr($autre->heure_debut, 0, 5) . '-' . substr($autre->heure_fin, 0, 5);

            if ($autre->matiere->enseignant_id && (int) $autre->matiere->enseignant_id === (int) $matiere->enseignant_id) {
                $messages[] = "Conflit enseignant : {$autre->matiere->enseignant->name} a déjà cours ({$autre->matiere->libelle}, {$autre->matiere->classe->libelle}, {$plage}).";
            }

            if (mb_strtolower($autre->salle) === mb_strtolower($salle)) {
                $messages[] = "Conflit de salle : la salle {$autre->salle} est déjà occupée ({$plage}).";
            }

            if ((int) $autre->matiere->classe_id === (int) $matiere->classe_id) {
                $messages[] = "Conflit de classe : la classe {$autre->matiere->classe->libelle} a déjà cours ({$autre->matiere->libelle}, {$plage}).";
            }
        }

        return array_values(array_unique($messages));
    }
}

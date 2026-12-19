<?php

namespace App\Services;

use App\Models\Classe;
use App\Models\Eleve;

class BulletinService
{
    // Calcule les résultats de toute une classe pour un trimestre
    public function classe(Classe $classe, int $trimestre): array
    {
        $matieres = $classe->matieres()->orderBy('libelle')->get();

        $eleves = $classe->eleves()
            ->with(['notes' => fn ($q) => $q->where('trimestre', $trimestre)])
            ->orderBy('nom')->orderBy('prenom')
            ->get();

        $resultats = [];

        foreach ($eleves as $eleve) {
            $notes = $eleve->notes->groupBy('matiere_id');
            $lignes = [];
            $points = 0;
            $totalCoefs = 0;

            foreach ($matieres as $matiere) {
                $valeur = $notes->has($matiere->id) ? round($notes[$matiere->id]->avg('valeur'), 2) : null;
                $coef = (float) $matiere->coefficient;

                $lignes[] = [
                    'matiere'     => $matiere->libelle,
                    'coefficient' => $coef,
                    'note'        => $valeur,
                    'points'      => $valeur !== null ? round($valeur * $coef, 2) : null,
                ];

                // Une matière sans note n'entre pas dans le calcul
                if ($valeur !== null) {
                    $points += $valeur * $coef;
                    $totalCoefs += $coef;
                }
            }

            $resultats[$eleve->id] = [
                'eleve'   => $eleve,
                'lignes'  => $lignes,
                'moyenne' => $totalCoefs > 0 ? round($points / $totalCoefs, 2) : null,
                'rang'    => null,
            ];
        }

        // Classement : du meilleur au moins bon, les égalités partagent le même rang
        $classes = collect($resultats)->filter(fn ($r) => $r['moyenne'] !== null)->sortByDesc('moyenne');
        $position = 0;
        $rang = 0;
        $precedente = null;

        foreach ($classes as $id => $r) {
            $position++;
            if ($r['moyenne'] !== $precedente) {
                $rang = $position;
                $precedente = $r['moyenne'];
            }
            $resultats[$id]['rang'] = $rang;
        }

        return [
            'matieres'       => $matieres,
            'resultats'      => $resultats,
            'moyenne_classe' => $classes->count() ? round($classes->avg('moyenne'), 2) : null,
        ];
    }

    // Résultats d'un seul élève (avec son rang dans la classe)
    public function eleve(Eleve $eleve, int $trimestre): array
    {
        $donnees = $this->classe($eleve->classe, $trimestre);
        $resultat = $donnees['resultats'][$eleve->id];

        return [
            'resultat'       => $resultat,
            'effectif'       => count($donnees['resultats']),
            'moyenne_classe' => $donnees['moyenne_classe'],
            'appreciation'   => $this->appreciation($resultat['moyenne']),
        ];
    }

    public function appreciation(?float $moyenne): string
    {
        return match (true) {
            $moyenne === null => 'Pas assez de notes',
            $moyenne >= 16    => 'Très bien',
            $moyenne >= 14    => 'Bien',
            $moyenne >= 12    => 'Assez bien',
            $moyenne >= 10    => 'Passable',
            default           => 'Insuffisant',
        };
    }
}

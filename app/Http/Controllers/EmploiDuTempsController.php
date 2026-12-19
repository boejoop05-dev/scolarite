<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Seance;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function pdf(Request $request)
    {
        $mode = $request->query('mode');
        $id = (int) $request->query('id');
        abort_unless(in_array($mode, ['classe', 'enseignant']), 404);

        /** @var User $user */
        $user = $request->user();

        // Autorisés : directeur/admin (tout), l'enseignant (le sien), l'élève (celui de sa classe)
        $autorise = $user->hasRole('directeur', 'admin')
            || ($mode === 'enseignant' && $user->hasRole('enseignant') && $user->id === $id)
            || ($mode === 'classe' && $user->hasRole('eleve')
                && Eleve::where('user_id', $user->id)->where('classe_id', $id)->exists());
        abort_unless($autorise, 403);

        $colonne = $mode === 'classe' ? 'classe_id' : 'enseignant_id';

        $seances = Seance::with('matiere.classe', 'matiere.enseignant')
            ->whereHas('matiere', fn ($q) => $q->where($colonne, $id))
            ->orderBy('heure_debut')
            ->get();

        $titre = $mode === 'classe'
            ? 'Classe ' . Classe::findOrFail($id)->libelle
            : 'Enseignant : ' . User::findOrFail($id)->name;

        return Pdf::loadView('emploi-du-temps.pdf', compact('seances', 'titre', 'mode'))
            ->setPaper('a4', 'landscape')
            ->download("emploi-du-temps-{$mode}-{$id}.pdf");
    }
}

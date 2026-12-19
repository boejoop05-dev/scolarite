<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    public function recu(Paiement $paiement)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $eleve = $paiement->eleve;

        // Autorisés : admin, directeur, le parent de l'élève, l'élève lui-même
        $autorise = $user->hasRole('admin', 'directeur')
            || $eleve->parent_id === $user->id
            || $eleve->user_id === $user->id;
        abort_unless($autorise, 403);

        // Un paiement annulé n'a pas de reçu
        abort_unless($paiement->statut === 'paye', 404);

        return Pdf::loadView('paiements.recu', ['paiement' => $paiement->load('eleve.classe')])
            ->setPaper('a5', 'landscape')
            ->download("recu-{$paiement->recu_numero}.pdf");
    }
}

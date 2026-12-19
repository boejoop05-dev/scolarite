<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Services\BulletinService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class BulletinController extends Controller
{
    public function pdf(Eleve $eleve, int $trimestre, BulletinService $service)
    {
        abort_unless(in_array($trimestre, [1, 2, 3]), 404);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Autorisés : directeur, admin, le parent de l'élève, l'élève lui-même
        $autorise = $user->hasRole('directeur', 'admin')
            || $eleve->parent_id === $user->id
            || $eleve->user_id === $user->id;
        abort_unless($autorise, 403);

        // Sans classe, impossible de calculer un bulletin
        abort_unless($eleve->classe, 404);

        $donnees = $service->eleve($eleve, $trimestre);

        return Pdf::loadView('bulletins.pdf', ['eleve' => $eleve, 'trimestre' => $trimestre] + $donnees)
            ->setPaper('a4')
            ->download("bulletin-{$eleve->matricule}-T{$trimestre}.pdf");
    }
}

<?php

namespace App\Livewire\Notes;

use App\Models\Classe;
use App\Services\BulletinService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Resultats extends Component
{
    public $classe_id = '';
    public $trimestre = 1;

    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('directeur', 'admin'), 403);
    }

    public function mount(): void
    {
        $this->autoriser();
    }

    public function render()
    {
        $this->autoriser();

        $resultats = collect();
        $stats = null;

        if ($this->classe_id) {
            $donnees = app(BulletinService::class)->classe(Classe::findOrFail($this->classe_id), (int) $this->trimestre);

            // Tri par rang (les élèves sans note à la fin)
            $resultats = collect($donnees['resultats'])->sortBy(fn ($r) => $r['rang'] ?? PHP_INT_MAX)->values();

            $moyennes = $resultats->pluck('moyenne')->filter(fn ($m) => $m !== null);
            if ($moyennes->count()) {
                $stats = [
                    'moyenne_classe' => round($moyennes->avg(), 2),
                    'meilleure'      => $moyennes->max(),
                    'plus_faible'    => $moyennes->min(),
                    'reussite'       => round($moyennes->filter(fn ($m) => $m >= 10)->count() / $moyennes->count() * 100),
                ];
            }
        }

        return view('livewire.notes.resultats', [
            'classes'   => Classe::orderBy('libelle')->get(),
            'resultats' => $resultats,
            'stats'     => $stats,
        ]);
    }
}

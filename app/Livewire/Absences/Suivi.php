<?php

namespace App\Livewire\Absences;

use App\Models\Absence;
use App\Models\Classe;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Suivi extends Component
{
    public $classe_id = '';

    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('directeur', 'admin'), 403);
    }

    public function mount(): void
    {
        $this->autoriser();
    }

    // Passe une absence de "non justifiée" à "justifiée" (et inversement)
    public function basculerJustification(int $id): void
    {
        $this->autoriser();
        $absence = Absence::findOrFail($id);
        $absence->update(['justifiee' => ! $absence->justifiee]);
    }

    public function render()
    {
        $this->autoriser();

        $absences = Absence::with(['eleve.classe'])
            ->when($this->classe_id, fn ($q) => $q->whereHas('eleve', fn ($e) => $e->where('classe_id', $this->classe_id)))
            ->latest('date')
            ->limit(50)
            ->get();

        return view('livewire.absences.suivi', [
            'classes'   => Classe::orderBy('libelle')->get(),
            'absences'  => $absences,
            'nbAbsences'    => $absences->where('type', 'absence')->count(),
            'nbRetards'     => $absences->where('type', 'retard')->count(),
            'nbNonJustif'   => $absences->where('justifiee', false)->count(),
        ]);
    }
}

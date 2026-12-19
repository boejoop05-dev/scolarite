<?php

namespace App\Livewire\Notes;

use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Saisie extends Component
{
    public $matiere_id = '';
    public $trimestre = 1;
    public array $valeurs = [];       // les notes saisies, une par élève
    public string $confirmation = '';

    // Seul un enseignant peut utiliser ce composant
    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('enseignant'), 403);
    }

    // Retourne la matière choisie, uniquement si elle appartient à cet enseignant
    private function matiereAutorisee(): Matiere
    {
        return Matiere::where('enseignant_id', Auth::id())->findOrFail($this->matiere_id);
    }

    public function mount(): void
    {
        $this->autoriser();
    }

    // Quand l'enseignant change de matière ou de trimestre, on recharge les notes existantes
    public function updatedMatiereId(): void
    {
        $this->chargerNotes();
    }

    public function updatedTrimestre(): void
    {
        $this->chargerNotes();
    }

    private function chargerNotes(): void
    {
        $this->valeurs = [];
        $this->confirmation = '';

        if (! $this->matiere_id) {
            return;
        }

        $matiere = $this->matiereAutorisee();
        $notes = Note::where('matiere_id', $matiere->id)
            ->where('trimestre', $this->trimestre)
            ->pluck('valeur', 'eleve_id');

        foreach (Eleve::where('classe_id', $matiere->classe_id)->get() as $eleve) {
            $this->valeurs[$eleve->id] = isset($notes[$eleve->id]) ? (float) $notes[$eleve->id] : '';
        }
    }

    public function enregistrer(): void
    {
        $this->autoriser();
        $matiere = $this->matiereAutorisee();

        $this->validate(
            [
                'trimestre'  => 'required|in:1,2,3',
                'valeurs.*'  => 'nullable|numeric|min:0|max:20',
            ],
            [
                'valeurs.*.numeric' => 'La note doit être un nombre.',
                'valeurs.*.min'     => 'La note doit être comprise entre 0 et 20.',
                'valeurs.*.max'     => 'La note doit être comprise entre 0 et 20.',
            ]
        );

        // On n'accepte que les élèves de la classe de cette matière
        $idsAutorises = Eleve::where('classe_id', $matiere->classe_id)->pluck('id')->all();

        foreach ($this->valeurs as $eleveId => $valeur) {
            if (! in_array((int) $eleveId, $idsAutorises) || $valeur === '' || $valeur === null) {
                continue;
            }

            // Une seule note par élève, matière et trimestre : on la crée ou on la modifie
            Note::updateOrCreate(
                ['eleve_id' => $eleveId, 'matiere_id' => $matiere->id, 'trimestre' => $this->trimestre],
                ['valeur' => $valeur, 'date_evaluation' => now()->toDateString()]
            );
        }

        $this->confirmation = 'Notes enregistrées.';
    }

    public function render()
    {
        $eleves = collect();
        if ($this->matiere_id) {
            $matiere = $this->matiereAutorisee();
            $eleves = Eleve::where('classe_id', $matiere->classe_id)->orderBy('nom')->orderBy('prenom')->get();
        }

        return view('livewire.notes.saisie', [
            'matieres' => Matiere::where('enseignant_id', Auth::id())->with('classe')->get(),
            'eleves'   => $eleves,
        ]);
    }
}

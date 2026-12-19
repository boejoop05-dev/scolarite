<?php

namespace App\Livewire\EmploiDuTemps;

use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Planning extends Component
{
    public $mode = 'classe';        // "classe" ou "enseignant"
    public $cible_id = '';          // l'id de la classe ou de l'enseignant choisi
    public $matiere_id = '';
    public $jour = 1;
    public $heure_debut = '08:00';
    public $heure_fin = '10:00';
    public $salle = '';
    public array $erreurs = [];
    public string $confirmation = '';

    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->hasRole('directeur', 'admin'), 403);
    }

    public function mount(): void
    {
        $this->autoriser();
    }

    public function updatedMode(): void
    {
        $this->cible_id = '';
        $this->matiere_id = '';
        $this->erreurs = [];
        $this->confirmation = '';
    }

    public function updatedCibleId(): void
    {
        $this->matiere_id = '';
        $this->erreurs = [];
        $this->confirmation = '';
    }

    public function ajouter(): void
    {
        $this->autoriser();
        $this->erreurs = [];
        $this->confirmation = '';

        $this->validate(
            [
                'matiere_id'  => 'required|exists:matieres,id',
                'jour'        => 'required|integer|between:1,6',
                'heure_debut' => 'required|date_format:H:i',
                'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
                'salle'       => 'required|string|max:50',
            ],
            [
                'required'    => 'Ce champ est obligatoire.',
                'exists'      => 'Choix invalide.',
                'between'     => 'Jour invalide.',
                'date_format' => 'Heure invalide.',
                'after'       => "L'heure de fin doit être après l'heure de début.",
            ]
        );

        if ($this->heure_debut < '07:00' || $this->heure_fin > '20:00') {
            $this->erreurs = ['Les cours doivent se situer entre 07:00 et 20:00.'];
            return;
        }

        $conflits = Seance::conflits((int) $this->matiere_id, (int) $this->jour, $this->heure_debut, $this->heure_fin, $this->salle);
        if ($conflits) {
            $this->erreurs = $conflits;
            return;
        }

        Seance::create([
            'matiere_id'  => $this->matiere_id,
            'salle'       => $this->salle,
            'jour'        => $this->jour,
            'heure_debut' => $this->heure_debut,
            'heure_fin'   => $this->heure_fin,
        ]);

        $this->reset(['salle']);
        $this->confirmation = 'Cours ajouté à l\'emploi du temps.';
    }

    // Appelée quand on glisse un cours vers une autre case
    public function deplacer(int $id, int $jour, string $heure): void
    {
        $this->autoriser();
        $this->erreurs = [];
        $this->confirmation = '';

        if ($jour < 1 || $jour > 6 || ! preg_match('/^\d{2}:00$/', $heure)) {
            return;
        }

        $seance = Seance::findOrFail($id);

        // On garde la durée du cours, seule l'heure de début change
        $minutes = (strtotime($seance->heure_fin) - strtotime($seance->heure_debut)) / 60;
        $debut = $heure;
        $fin = date('H:i', strtotime($heure) + $minutes * 60);

        if ($fin <= $debut || $fin > '20:00') {
            $this->erreurs = ['Ce cours dépasserait 20:00 à cet horaire.'];
            return;
        }

        $conflits = Seance::conflits($seance->matiere_id, $jour, $debut, $fin, $seance->salle, $seance->id);
        if ($conflits) {
            $this->erreurs = $conflits;
            return;
        }

        $seance->update(['jour' => $jour, 'heure_debut' => $debut, 'heure_fin' => $fin]);
        $this->confirmation = 'Cours déplacé.';
    }

    public function supprimer(int $id): void
    {
        $this->autoriser();
        Seance::findOrFail($id)->delete();
        $this->erreurs = [];
        $this->confirmation = 'Cours supprimé.';
    }

    public function render()
    {
        $this->autoriser();

        $seances = collect();
        $matieres = collect();

        if ($this->cible_id) {
            $colonne = $this->mode === 'classe' ? 'classe_id' : 'enseignant_id';

            $seances = Seance::with('matiere.classe', 'matiere.enseignant')
                ->whereHas('matiere', fn ($q) => $q->where($colonne, $this->cible_id))
                ->get();

            $matieres = Matiere::with('classe', 'enseignant')->where($colonne, $this->cible_id)->orderBy('libelle')->get();
        }

        return view('livewire.emploi-du-temps.planning', [
            'classes'     => Classe::orderBy('libelle')->get(),
            'enseignants' => User::where('role', 'enseignant')->orderBy('name')->get(),
            'seances'     => $seances,
            'matieres'    => $matieres,
        ]);
    }
}

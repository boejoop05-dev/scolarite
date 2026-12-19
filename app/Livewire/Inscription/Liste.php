<?php

namespace App\Livewire\Inscription;

use App\Models\Eleve;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Liste extends Component
{
    public array $motifs = [];        // motifs de refus saisis, un par demande
    public string $confirmation = ''; // message affiché après une action

    // Seul le directeur a le droit d'utiliser ce composant
    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('directeur'), 403);
    }

    public function mount(): void
    {
        $this->autoriser();
    }

    public function valider(int $id): void
    {
        $this->autoriser();
        $matricule = '';

        // Tout est fait d'un bloc : si une étape échoue, rien n'est enregistré
        DB::transaction(function () use ($id, &$matricule) {
            $inscription = Inscription::where('statut', 'en_attente')->lockForUpdate()->findOrFail($id);

            // Matricule unique : ELV-année-numéro (ex : ELV-2025-0002)
            $annee = substr($inscription->annee_scolaire, 0, 4);
            $numero = (Eleve::where('matricule', 'like', "ELV-$annee-%")->count()) + 1;
            do {
                $matricule = sprintf('ELV-%s-%04d', $annee, $numero);
                $numero++;
            } while (Eleve::where('matricule', $matricule)->exists());

            $eleve = Eleve::create([
                'nom'            => $inscription->nom,
                'prenom'         => $inscription->prenom,
                'date_naissance' => $inscription->date_naissance,
                'classe_id'      => $inscription->classe_id,
                'parent_id'      => $inscription->parent_id,
                'matricule'      => $matricule,
                'photo'          => $inscription->photo,
            ]);

            $inscription->update([
                'statut'     => 'validee',
                'eleve_id'   => $eleve->id,
                'traite_par' => Auth::id(),
                'traite_le'  => now(),
            ]);
        });

        $this->confirmation = "Inscription validée. Matricule attribué : $matricule";
    }

    public function refuser(int $id): void
    {
        $this->autoriser();

        // Le motif est obligatoire
        $this->validate(
            ["motifs.$id" => 'required|min:3'],
            ['required' => 'Indiquez le motif du refus.', 'min' => 'Le motif est trop court.']
        );

        $inscription = Inscription::where('statut', 'en_attente')->findOrFail($id);
        $inscription->update([
            'statut'      => 'refusee',
            'motif_refus' => $this->motifs[$id],
            'traite_par'  => Auth::id(),
            'traite_le'   => now(),
        ]);

        unset($this->motifs[$id]);
        $this->confirmation = 'La demande a été refusée.';
    }

    public function render()
    {
        return view('livewire.inscription.liste', [
            'enAttente' => Inscription::where('statut', 'en_attente')->with(['classe', 'parent'])->oldest()->get(),
            'traitees'  => Inscription::where('statut', '!=', 'en_attente')->with(['classe', 'eleve'])->latest('traite_le')->limit(20)->get(),
        ]);
    }
}
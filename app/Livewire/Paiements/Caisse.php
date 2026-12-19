<?php

namespace App\Livewire\Paiements;

use App\Models\Eleve;
use App\Models\Paiement;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Caisse extends Component
{
    public string $recherche = '';
    public $eleve_id = '';
    public $montant = '';
    public $type = 'inscription';
    public string $date = '';
    public string $confirmation = '';

    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('admin', 'directeur'), 403);
    }

    public function mount(): void
    {
        $this->autoriser();
        $this->date = now()->toDateString();
    }

    // Choisir un élève dans la liste des résultats de recherche
    public function choisir(int $id): void
    {
        $this->autoriser();
        $this->eleve_id = Eleve::findOrFail($id)->id;
        $this->recherche = '';
        $this->confirmation = '';
    }

    public function changer(): void
    {
        $this->reset(['eleve_id', 'montant']);
        $this->confirmation = '';
    }

    public function enregistrer(): void
    {
        $this->autoriser();

        $this->validate(
            [
                'eleve_id' => 'required|exists:eleves,id',
                'montant'  => 'required|numeric|min:1|max:10000000',
                'type'     => 'required|in:' . implode(',', array_keys(Paiement::TYPES)),
                'date'     => 'required|date|before_or_equal:today',
            ],
            [
                'required'            => 'Ce champ est obligatoire.',
                'numeric'             => 'Le montant doit être un nombre.',
                'montant.min'         => 'Le montant doit être supérieur à 0.',
                'montant.max'         => 'Le montant est trop élevé.',
                'date.before_or_equal' => 'La date ne peut pas être dans le futur.',
            ]
        );

        // Numéro de reçu unique : REC-année-numéro (ex : REC-2026-00001)
        $numero = sprintf('REC-%s-%05d', now()->format('Y'), (Paiement::max('id') ?? 0) + 1);

        $paiement = Paiement::create([
            'eleve_id'    => $this->eleve_id,
            'montant'     => $this->montant,
            'date'        => $this->date,
            'type'        => $this->type,
            'recu_numero' => $numero,
            'statut'      => 'paye',
        ]);

        $this->reset(['montant']);
        $this->confirmation = "Paiement enregistré. Reçu n° {$paiement->recu_numero}.";
    }

    // Un paiement annulé reste dans l'historique mais n'est plus compté
    public function annuler(int $id): void
    {
        $this->autoriser();
        Paiement::findOrFail($id)->update(['statut' => 'annule']);
        $this->confirmation = 'Paiement annulé.';
    }

    public function render()
    {
        $this->autoriser();

        $eleves = collect();
        if (! $this->eleve_id && mb_strlen($this->recherche) >= 2) {
            $mot = '%' . $this->recherche . '%';
            $eleves = Eleve::with('classe')
                ->where(fn ($q) => $q->where('nom', 'like', $mot)
                    ->orWhere('prenom', 'like', $mot)
                    ->orWhere('matricule', 'like', $mot))
                ->orderBy('nom')
                ->limit(8)
                ->get();
        }

        $eleve = $this->eleve_id ? Eleve::with('classe')->find($this->eleve_id) : null;
        $paiements = $eleve
            ? Paiement::where('eleve_id', $eleve->id)->latest('date')->latest('id')->get()
            : collect();

        return view('livewire.paiements.caisse', [
            'eleves'    => $eleves,
            'eleve'     => $eleve,
            'paiements' => $paiements,
            'totalPaye' => $paiements->where('statut', 'paye')->sum('montant'),
            'types'     => Paiement::TYPES,
        ]);
    }
}

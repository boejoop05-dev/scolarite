<?php

namespace App\Livewire\Absences;

use App\Mail\AbsenceEleve;
use App\Models\Absence;
use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Appel extends Component
{
    public $classe_id = '';
    public string $date;
    public array $statuts = [];   // eleve_id => present | absence | retard
    public array $motifs = [];    // eleve_id => motif
    public string $confirmation = '';

    private function autoriser(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof \App\Models\User && $user->hasRole('enseignant'), 403);
    }

    // Retourne la classe choisie, uniquement si l'enseignant y donne cours
    private function classeAutorisee(): Classe
    {
        $autorisee = Matiere::where('enseignant_id', Auth::id())
            ->where('classe_id', $this->classe_id)
            ->exists();
        abort_unless($autorisee, 403);

        return Classe::with('eleves')->findOrFail($this->classe_id);
    }

    public function mount(): void
    {
        $this->autoriser();
        $this->date = now()->toDateString();
    }

    public function updatedClasseId(): void
    {
        $this->charger();
    }

    public function updatedDate(): void
    {
        $this->charger();
    }

    // Charge l'appel déjà fait pour cette classe et cette date (s'il existe)
    private function charger(): void
    {
        $this->statuts = [];
        $this->motifs = [];
        $this->confirmation = '';

        if (! $this->classe_id || ! $this->date) {
            return;
        }

        $classe = $this->classeAutorisee();
        $existants = Absence::where('date', $this->date)
            ->whereIn('eleve_id', $classe->eleves->pluck('id'))
            ->get()
            ->keyBy('eleve_id');

        foreach ($classe->eleves as $eleve) {
            $absence = $existants->get($eleve->id);
            $this->statuts[$eleve->id] = $absence?->type ?? 'present';
            $this->motifs[$eleve->id] = $absence?->motif ?? '';
        }
    }

    public function enregistrer(): void
    {
        $this->autoriser();
        $classe = $this->classeAutorisee();

        $this->validate(
            [
                'date'      => 'required|date|before_or_equal:today',
                'statuts.*' => 'in:present,absence,retard',
                'motifs.*'  => 'nullable|string|max:255',
            ],
            [
                'date.required'        => 'Choisissez une date.',
                'date.before_or_equal' => 'La date ne peut pas être dans le futur.',
            ]
        );

        $alertes = 0;

        foreach ($classe->eleves as $eleve) {
            $statut = $this->statuts[$eleve->id] ?? 'present';

            // Présent : on supprime une éventuelle absence déjà saisie ce jour-là
            if ($statut === 'present') {
                Absence::where('eleve_id', $eleve->id)->where('date', $this->date)->delete();
                continue;
            }

            $absence = Absence::updateOrCreate(
                ['eleve_id' => $eleve->id, 'date' => $this->date],
                [
                    'type'      => $statut,
                    'motif'     => ($this->motifs[$eleve->id] ?? '') ?: null,
                    'saisi_par' => Auth::id(),
                ]
            );

            // L'alerte n'est envoyée qu'à la première saisie (pas à chaque modification)
            if ($absence->wasRecentlyCreated) {
                $this->alerterParent($absence);
                $alertes++;
            }
        }

        $this->confirmation = "Appel enregistré. {$alertes} alerte(s) envoyée(s) aux parents.";
    }

    private function alerterParent(Absence $absence): void
    {
        $parent = $absence->eleve->parent;

        if (! $parent || ! $parent->email) {
            return;
        }

        // Si l'envoi échoue, l'appel est quand même enregistré
        try {
            Mail::to($parent->email)->send(new AbsenceEleve($absence));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function render()
    {
        $eleves = collect();
        if ($this->classe_id) {
            $eleves = $this->classeAutorisee()->eleves->sortBy('nom')->values();
        }

        return view('livewire.absences.appel', [
            'classes' => Classe::whereIn('id', Matiere::where('enseignant_id', Auth::id())->pluck('classe_id'))
                ->orderBy('libelle')->get(),
            'eleves'  => $eleves,
        ]);
    }
}

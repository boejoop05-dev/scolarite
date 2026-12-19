<?php

namespace App\Livewire\Inscription;

use App\Models\Classe;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Formulaire extends Component
{
    use WithFileUploads; // autorise l'envoi de fichiers

    // Les champs du formulaire
    public $nom = '';
    public $prenom = '';
    public $date_naissance = '';
    public $classe_id = '';
    public ?TemporaryUploadedFile $acte_naissance = null;
    public ?TemporaryUploadedFile $dernier_bulletin = null;
    public ?TemporaryUploadedFile $photo = null;

    public $succes = false;

    // Les règles de vérification
    protected function rules(): array
    {
        return [
            'nom'              => 'required|string|max:100',
            'prenom'           => 'required|string|max:100',
            'date_naissance'   => 'required|date|before:today',
            'classe_id'        => 'required|exists:classes,id',
            'acte_naissance'   => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'dernier_bulletin' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'            => 'nullable|image|max:2048',
        ];
    }

    // Les messages d'erreur affichés au parent
    protected $messages = [
        'required' => 'Ce champ est obligatoire.',
        'mimes'    => 'Format accepté : PDF, JPG ou PNG.',
        'image'    => 'Le fichier doit être une image.',
        'max'      => 'Valeur trop longue, ou fichier trop lourd (2 Mo maximum).',
        'before'   => 'La date de naissance doit être dans le passé.',
        'exists'   => 'Choix invalide.',
    ];

    // Appelée quand le parent clique sur "Envoyer ma demande"
    public function soumettre()
    {
        $this->succes = false;
        $this->validate();

        // Les fichiers sont rangés dans un dossier privé de l'application
        $dossier = 'inscriptions/' . Auth::id();

        Inscription::create([
            'parent_id'        => Auth::id(),
            'classe_id'        => $this->classe_id,
            'annee_scolaire'   => Classe::find($this->classe_id)->annee_scolaire,
            'nom'              => $this->nom,
            'prenom'           => $this->prenom,
            'date_naissance'   => $this->date_naissance,
            'acte_naissance'   => $this->acte_naissance->store($dossier, 'local'),
            'dernier_bulletin' => $this->dernier_bulletin?->store($dossier, 'local'),
            'photo'            => $this->photo?->store($dossier, 'local'),
        ]);

        // On vide le formulaire et on affiche le message de succès
        $this->reset(['nom', 'prenom', 'date_naissance', 'classe_id', 'acte_naissance', 'dernier_bulletin', 'photo']);
        $this->succes = true;
    }

    // Envoie les données à la vue : la liste des classes et les demandes déjà faites
    public function render()
    {
        return view('livewire.inscription.formulaire', [
            'classes'  => Classe::orderBy('libelle')->get(),
            'demandes' => Inscription::where('parent_id', Auth::id())->with('classe')->latest()->get(),
        ]);
    }
}
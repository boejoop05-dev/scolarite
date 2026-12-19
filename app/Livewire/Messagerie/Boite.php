<?php

namespace App\Livewire\Messagerie;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Boite extends Component
{
    public string $vue = 'reception';   // reception, envoyes, nouveau ou lecture
    public ?int $messageId = null;
    public $destinataire_id = '';
    public $sujet = '';
    public $contenu = '';
    public string $confirmation = '';

    private function utilisateurAuthentifie(): User
    {
        /** @var User|null $user */
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function autoriser(): void
    {
        $user = $this->utilisateurAuthentifie();
        abort_unless($user->hasRole('admin', 'directeur', 'enseignant', 'parent'), 403);
    }

    // Les personnes à qui l'utilisateur a le droit d'écrire
    private function destinatairesPossibles()
    {
        $user = $this->utilisateurAuthentifie();

        // Un parent écrit uniquement au personnel
        $roles = $user->hasRole('parent')
            ? ['admin', 'directeur', 'enseignant']
            : ['admin', 'directeur', 'enseignant', 'parent'];

        return User::whereIn('role', $roles)
            ->where('id', '!=', $user->id)
            ->orderBy('role')
            ->orderBy('name')
            ->get();
    }

    // Changer d'onglet
    public function aller(string $vue): void
    {
        $this->autoriser();
        abort_unless(in_array($vue, ['reception', 'envoyes', 'nouveau']), 404);

        $this->vue = $vue;
        $this->messageId = null;
        $this->confirmation = '';
        $this->resetValidation();

        if ($vue === 'nouveau') {
            $this->reset(['destinataire_id', 'sujet', 'contenu']);
        }
    }

    // Ouvrir un message (il passe en "lu" si on en est le destinataire)
    public function voir(int $id): void
    {
        $this->autoriser();
        $moi = $this->utilisateurAuthentifie()->id;

        $message = Message::where('id', $id)
            ->where(fn ($q) => $q->where('destinataire_id', $moi)->orWhere('expediteur_id', $moi))
            ->firstOrFail();

        if ((int) $message->destinataire_id === (int) $moi && $message->lu_le === null) {
            $message->update(['lu_le' => now()]);
        }

        $this->messageId = $message->id;
        $this->vue = 'lecture';
        $this->confirmation = '';
    }

    public function repondre(): void
    {
        $this->autoriser();

        $message = Message::where('destinataire_id', $this->utilisateurAuthentifie()->id)->findOrFail($this->messageId);

        $this->reset(['contenu']);
        $this->destinataire_id = $message->expediteur_id;
        $this->sujet = str_starts_with($message->sujet, 'Re: ') ? $message->sujet : 'Re: ' . $message->sujet;
        $this->vue = 'nouveau';
        $this->resetValidation();
    }

    public function envoyer(): void
    {
        $this->autoriser();

        $autorises = $this->destinatairesPossibles()->pluck('id')->all();

        $this->validate(
            [
                'destinataire_id' => ['required', Rule::in($autorises)],
                'sujet'           => 'required|string|max:150',
                'contenu'         => 'required|string|max:5000',
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'in'       => 'Destinataire invalide.',
                'max'      => 'Le texte est trop long.',
            ]
        );

        Message::create([
            'expediteur_id'   => $this->utilisateurAuthentifie()->id,
            'destinataire_id' => $this->destinataire_id,
            'sujet'           => $this->sujet,
            'contenu'         => $this->contenu,
        ]);

        $this->reset(['destinataire_id', 'sujet', 'contenu']);
        $this->vue = 'envoyes';
        $this->confirmation = 'Message envoyé.';
    }

    public function render()
    {
        $this->autoriser();
        $moi = $this->utilisateurAuthentifie()->id;

        $message = null;
        if ($this->vue === 'lecture' && $this->messageId) {
            $message = Message::with('expediteur', 'destinataire')
                ->where('id', $this->messageId)
                ->where(fn ($q) => $q->where('destinataire_id', $moi)->orWhere('expediteur_id', $moi))
                ->first();
        }

        return view('livewire.messagerie.boite', [
            'reception'     => $this->vue === 'reception'
                ? Message::with('expediteur')->where('destinataire_id', $moi)->latest()->limit(50)->get()
                : collect(),
            'envoyes'       => $this->vue === 'envoyes'
                ? Message::with('destinataire')->where('expediteur_id', $moi)->latest()->limit(50)->get()
                : collect(),
            'destinataires' => $this->vue === 'nouveau' ? $this->destinatairesPossibles() : collect(),
            'message'       => $message,
            'nonLus'        => Message::where('destinataire_id', $moi)->whereNull('lu_le')->count(),
            'roles'         => [
                'admin'      => 'Administrateur',
                'directeur'  => 'Directeur',
                'enseignant' => 'Enseignant',
                'parent'     => 'Parent',
            ],
        ]);
    }
}

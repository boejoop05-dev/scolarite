<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    <h3 class="font-semibold mb-3">Demandes en attente ({{ $enAttente->count() }})</h3>

    @forelse ($enAttente as $d)
        <div class="border rounded p-4 mb-4">
            <p class="font-semibold">{{ $d->prenom }} {{ $d->nom }}</p>
            <p class="text-sm text-gray-600">
                Né(e) le {{ $d->date_naissance->format('d/m/Y') }}
                · Classe : {{ $d->classe->libelle }} ({{ $d->annee_scolaire }})
                · Parent : {{ $d->parent->name }}
            </p>

            <p class="text-sm mt-2">
                Pièces :
                <a class="text-blue-600 underline" target="_blank"
                   href="{{ route('inscriptions.piece', [$d, 'acte_naissance']) }}">Acte de naissance</a>
                @if ($d->dernier_bulletin)
                    · <a class="text-blue-600 underline" target="_blank"
                         href="{{ route('inscriptions.piece', [$d, 'dernier_bulletin']) }}">Dernier bulletin</a>
                @endif
                @if ($d->photo)
                    · <a class="text-blue-600 underline" target="_blank"
                         href="{{ route('inscriptions.piece', [$d, 'photo']) }}">Photo</a>
                @endif
            </p>

            <div class="mt-3 flex flex-wrap items-start gap-3">
                <button wire:click="valider({{ $d->id }})" wire:confirm="Valider cette inscription ?"
                        class="px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Valider
                </button>

                <div>
                    <input type="text" wire:model="motifs.{{ $d->id }}" placeholder="Motif du refus"
                           class="border-gray-300 rounded-md shadow-sm">
                    <button wire:click="refuser({{ $d->id }})"
                            class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Refuser
                    </button>
                    @error("motifs.{$d->id}") <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-500">Aucune demande en attente.</p>
    @endforelse

    <hr class="my-8">

    <h3 class="font-semibold mb-3">Dossiers traités (20 derniers)</h3>
    @forelse ($traitees as $t)
        <p class="py-1">
            {{ $t->prenom }} {{ $t->nom }} ({{ $t->annee_scolaire }}) :
            @if ($t->statut === 'validee')
                <span class="font-semibold text-green-700">Validée</span>
                : matricule {{ $t->eleve?->matricule }}
            @else
                <span class="font-semibold text-red-700">Refusée</span>
                : {{ $t->motif_refus }}
            @endif
        </p>
    @empty
        <p class="text-gray-500">Aucun dossier traité pour le moment.</p>
    @endforelse
</div>

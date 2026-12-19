<div>
    @if ($succes)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            Votre demande d'inscription a bien été envoyée. Elle sera examinée par le directeur.
        </div>
    @endif

    <form wire:submit="soumettre" class="space-y-4">
        <div>
            <label class="block font-medium text-sm text-gray-700">Nom de l'enfant</label>
            <input type="text" wire:model="nom" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Prénom de l'enfant</label>
            <input type="text" wire:model="prenom" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('prenom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Date de naissance</label>
            <input type="date" wire:model="date_naissance" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('date_naissance') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Classe souhaitée</label>
            <select wire:model="classe_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir une classe --</option>
                @foreach (is_iterable($classes) ? $classes : [] as $classe)
                    @if (is_object($classe))
                        <option value="{{ $classe->id }}">{{ $classe->libelle }} ({{ $classe->annee_scolaire }})</option>
                    @elseif (is_array($classe))
                        <option value="{{ $classe['id'] ?? '' }}">{{ $classe['libelle'] ?? '' }} ({{ $classe['annee_scolaire'] ?? '' }})</option>
                    @endif
                @endforeach
            </select>
            @error('classe_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Acte de naissance (obligatoire : PDF, JPG ou PNG)</label>
            <input type="file" wire:model="acte_naissance" class="mt-1 block w-full">
            <div wire:loading wire:target="acte_naissance" class="text-sm text-gray-500">Téléversement en cours...</div>
            @error('acte_naissance') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Dernier bulletin (facultatif)</label>
            <input type="file" wire:model="dernier_bulletin" class="mt-1 block w-full">
            <div wire:loading wire:target="dernier_bulletin" class="text-sm text-gray-500">Téléversement en cours...</div>
            @error('dernier_bulletin') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Photo d'identité (facultatif)</label>
            <input type="file" wire:model="photo" class="mt-1 block w-full">
            <div wire:loading wire:target="photo" class="text-sm text-gray-500">Téléversement en cours...</div>
            @error('photo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled"
                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
            Envoyer ma demande
        </button>
    </form>

    <hr class="my-8">

    <h3 class="font-semibold mb-3">Mes demandes</h3>
    @forelse ($demandes as $demande)
        <p class="py-1">
            {{ $demande->prenom }} {{ $demande->nom }} : {{ $demande->classe->libelle }} ({{ $demande->annee_scolaire }})
            :
            <span class="font-semibold">
                {{ match ($demande->statut) {
                    'en_attente' => 'En attente',
                    'validee'    => 'Validée',
                    'refusee'    => 'Refusée',
                    default      => $demande->statut,
                } }}
            </span>
        </p>
    @empty
        <p class="text-gray-500">Vous n'avez encore fait aucune demande.</p>
    @endforelse
</div>

<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    @if (count($erreurs))
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            @foreach ($erreurs as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label class="block font-medium text-sm text-gray-700">Afficher l'emploi du temps par</label>
            <select wire:model.live="mode" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="classe">Classe</option>
                <option value="enseignant">Enseignant</option>
            </select>
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">
                {{ $mode === 'classe' ? 'Classe' : 'Enseignant' }}
            </label>
           <select wire:model.live="cible_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    <option value="">-- Choisir --</option>
    @if ($mode === 'classe')
        @foreach (is_iterable($classes) ? $classes : [] as $classe)
            <option value="{{ data_get($classe, 'id') }}">
                {{ data_get($classe, 'libelle') }} ({{ data_get($classe, 'annee_scolaire') }})
            </option>
        @endforeach
    @else
        @foreach (is_iterable($enseignants) ? $enseignants : [] as $enseignant)
            <option value="{{ data_get($enseignant, 'id') }}">{{ data_get($enseignant, 'name') }}</option>
        @endforeach
    @endif
</select>
        </div>
    </div>

    @if ($cible_id)
        <div class="mb-3">
            <a class="text-blue-600 underline"
               href="{{ route('emploi.pdf', ['mode' => $mode, 'id' => $cible_id]) }}">
                Exporter en PDF
            </a>
        </div>

        <x-grille-edt :seances="$seances" :editable="true" :detail="$mode === 'classe' ? 'enseignant' : 'classe'" />
        <p class="text-sm text-gray-500 mt-2">Astuce : glissez un cours vers une autre case pour le déplacer.</p>

        <hr class="my-8">

        <h3 class="font-semibold mb-3">Ajouter un cours</h3>

        <form wire:submit="ajouter" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-3">
                <label class="block font-medium text-sm text-gray-700">Matière</label>
                <select wire:model="matiere_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Choisir une matière --</option>
                    @foreach ($matieres as $matiere)
                        <option value="{{ $matiere->id }}">
                            {{ $matiere->libelle }} : {{ $matiere->classe->libelle }} ({{ $matiere->enseignant->name ?? 'sans enseignant' }})
                        </option>
                    @endforeach
                </select>
                @error('matiere_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Jour</label>
                <select wire:model="jour" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @foreach (\App\Models\Seance::JOURS as $num => $nom)
                        <option value="{{ $num }}">{{ $nom }}</option>
                    @endforeach
                </select>
                @error('jour') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Début</label>
                <input type="time" wire:model="heure_debut" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('heure_debut') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Fin</label>
                <input type="time" wire:model="heure_fin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('heure_fin') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-sm text-gray-700">Salle</label>
                <input type="text" wire:model="salle" placeholder="Ex : A1"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('salle') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 rounded-md hover:opacity-90"
                        style="background-color:#1f2937;color:#ffffff;">
                    Ajouter le cours
                </button>
            </div>
        </form>
    @else
        <p class="text-gray-500">Choisissez une classe ou un enseignant pour afficher son emploi du temps.</p>
    @endif
</div>

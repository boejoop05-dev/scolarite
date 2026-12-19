<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label class="block font-medium text-sm text-gray-700">Classe</label>
            <select wire:model.live="classe_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir une classe --</option>
                @if (is_iterable($classes) && ! is_string($classes))
                    @foreach ($classes as $classe)
                        <option value="{{ $classe->id }}">{{ $classe->libelle }} ({{ $classe->annee_scolaire }})</option>
                    @endforeach
                @endif
            </select>
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Date</label>
            <input type="date" wire:model.live="date" max="{{ now()->toDateString() }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('date') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    @if ($classe_id)
        <form wire:submit="enregistrer">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Élève</th>
                        <th class="py-2">Statut</th>
                        <th class="py-2">Motif (facultatif)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eleves as $eleve)
                        <tr class="border-b">
                            <td class="py-2">{{ $eleve->nom }} {{ $eleve->prenom }}</td>
                            <td class="py-2">
                                <select wire:model="statuts.{{ $eleve->id }}" class="border-gray-300 rounded-md shadow-sm">
                                    <option value="present">Présent</option>
                                    <option value="absence">Absent</option>
                                    <option value="retard">En retard</option>
                                </select>
                            </td>
                            <td class="py-2">
                                <input type="text" wire:model="motifs.{{ $eleve->id }}" placeholder="Ex : maladie"
                                       class="w-full border-gray-300 rounded-md shadow-sm">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-gray-500">Aucun élève dans cette classe.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($eleves->count())
                <button type="submit" class="mt-4 px-4 py-2 rounded-md hover:opacity-90"
                        style="background-color:#1f2937;color:#ffffff;">
                    Enregistrer l'appel
                </button>
            @endif
        </form>
    @else
        <p class="text-gray-500">Choisissez une classe pour faire l'appel.</p>
    @endif
</div>

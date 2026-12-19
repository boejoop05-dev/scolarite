<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label class="block font-medium text-sm text-gray-700">Matière</label>
            <select wire:model.live="matiere_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir une matière --</option>
                @foreach ($matieres as $matiere)
                    <option value="{{ $matiere->id }}">
                        {{ $matiere->libelle }} : {{ $matiere->classe->libelle }} (coef. {{ $matiere->coefficient }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Trimestre</label>
            <select wire:model.live="trimestre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="1">1er trimestre</option>
                <option value="2">2e trimestre</option>
                <option value="3">3e trimestre</option>
            </select>
        </div>
    </div>

    @if ($matiere_id)
        <form wire:submit="enregistrer">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Élève</th>
                        <th class="py-2">Matricule</th>
                        <th class="py-2">Note / 20</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eleves as $eleve)
                        <tr class="border-b">
                            <td class="py-2">{{ $eleve->nom }} {{ $eleve->prenom }}</td>
                            <td class="py-2 text-gray-600">{{ $eleve->matricule }}</td>
                            <td class="py-2">
                                <input type="number" step="0.25" min="0" max="20"
                                       wire:model="valeurs.{{ $eleve->id }}"
                                       class="w-28 border-gray-300 rounded-md shadow-sm">
                                @error("valeurs.{$eleve->id}")
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-gray-500">Aucun élève dans cette classe.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($eleves->count())
                <button type="submit"
                        class="mt-4 px-4 py-2 rounded-md hover:opacity-90"
                        style="background-color:#1f2937;color:#ffffff;">
                    Enregistrer les notes
                </button>
            @endif
        </form>
    @else
        <p class="text-gray-500">Choisissez une matière pour afficher la liste des élèves.</p>
    @endif
</div>

<div>
    <div class="mb-6 max-w-sm">
        <label class="block font-medium text-sm text-gray-700">Filtrer par classe</label>
        <select wire:model.live="classe_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="">Toutes les classes</option>
            @foreach (($classes instanceof Traversable ? $classes : []) as $classe)
                <option value="{{ $classe->id }}">{{ $classe->libelle }} ({{ $classe->annee_scolaire }})</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="border rounded p-4">
            <p class="text-sm text-gray-500">Absences</p>
            <p class="text-2xl font-bold">{{ $nbAbsences }}</p>
        </div>
        <div class="border rounded p-4">
            <p class="text-sm text-gray-500">Retards</p>
            <p class="text-2xl font-bold">{{ $nbRetards }}</p>
        </div>
        <div class="border rounded p-4">
            <p class="text-sm text-gray-500">Non justifiées</p>
            <p class="text-2xl font-bold">{{ $nbNonJustif }}</p>
        </div>
    </div>

    <p class="text-sm text-gray-500 mb-2">Les 50 dernières entrées.</p>

    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="py-2">Date</th>
                <th class="py-2">Élève</th>
                <th class="py-2">Classe</th>
                <th class="py-2">Type</th>
                <th class="py-2">Motif</th>
                <th class="py-2">Justifiée</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absences as $a)
                <tr class="border-b">
                    <td class="py-2">{{ $a->date->format('d/m/Y') }}</td>
                    <td class="py-2">{{ $a->eleve->nom }} {{ $a->eleve->prenom }}</td>
                    <td class="py-2">{{ $a->eleve->classe->libelle ?? '-' }}</td>
                    <td class="py-2">{{ $a->type === 'retard' ? 'Retard' : 'Absence' }}</td>
                    <td class="py-2">{{ $a->motif ?? '-' }}</td>
                    <td class="py-2">
                        <button wire:click="basculerJustification({{ $a->id }})"
                                class="px-3 py-1 rounded-md text-sm"
                                style="{{ $a->justifiee ? 'background-color:#16a34a;color:#ffffff;' : 'background-color:#e5e7eb;color:#111827;' }}">
                            {{ $a->justifiee ? 'Justifiée' : 'Justifier' }}
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-4 text-gray-500">Aucune absence ni retard enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

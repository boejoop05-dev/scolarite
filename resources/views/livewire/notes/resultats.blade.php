<div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label class="block font-medium text-sm text-gray-700">Classe</label>
            <select wire:model.live="classe_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir une classe --</option>
                @foreach (is_iterable($classes) ? $classes : [] as $classe)
                    @php
                        $classeId = is_array($classe) ? ($classe['id'] ?? '') : (is_object($classe) ? ($classe->id ?? '') : '');
                        $classeLibelle = is_array($classe) ? ($classe['libelle'] ?? '') : (is_object($classe) ? ($classe->libelle ?? '') : (string) $classe);
                        $classeAnnee = is_array($classe) ? ($classe['annee_scolaire'] ?? '') : (is_object($classe) ? ($classe->annee_scolaire ?? '') : '');
                    @endphp
                    <option value="{{ $classeId }}">{{ $classeLibelle }}{{ $classeAnnee !== '' ? ' (' . $classeAnnee . ')' : '' }}</option>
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

    @if ($classe_id)
        @if ($stats)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Moyenne de la classe</p>
                    <p class="text-2xl font-bold">{{ number_format($stats['moyenne_classe'], 2, ',', ' ') }}</p>
                </div>
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Meilleure moyenne</p>
                    <p class="text-2xl font-bold">{{ number_format($stats['meilleure'], 2, ',', ' ') }}</p>
                </div>
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Plus faible moyenne</p>
                    <p class="text-2xl font-bold">{{ number_format($stats['plus_faible'], 2, ',', ' ') }}</p>
                </div>
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Taux de réussite (≥ 10)</p>
                    <p class="text-2xl font-bold">{{ $stats['reussite'] }} %</p>
                </div>
            </div>
        @else
            <p class="mb-4 text-gray-500">Aucune note saisie pour cette classe à ce trimestre.</p>
        @endif

        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="py-2">Rang</th>
                    <th class="py-2">Élève</th>
                    <th class="py-2">Matricule</th>
                    <th class="py-2">Moyenne</th>
                    <th class="py-2">Bulletin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($resultats as $r)
                    <tr class="border-b">
                        <td class="py-2">{{ $r['rang'] ?? '-' }}</td>
                        <td class="py-2">{{ $r['eleve']->nom }} {{ $r['eleve']->prenom }}</td>
                        <td class="py-2 text-gray-600">{{ $r['eleve']->matricule }}</td>
                        <td class="py-2">
                            {{ $r['moyenne'] !== null ? number_format($r['moyenne'], 2, ',', ' ') . ' / 20' : 'Pas de note' }}
                        </td>
                        <td class="py-2">
                            <a class="text-blue-600 underline" href="{{ route('bulletins.pdf', [$r['eleve'], $trimestre]) }}">
                                Télécharger le PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-gray-500">Aucun élève dans cette classe.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <p class="text-gray-500">Choisissez une classe pour afficher les résultats.</p>
    @endif
</div>

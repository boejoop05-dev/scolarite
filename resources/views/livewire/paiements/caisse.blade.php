<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    @if (! $eleve)
        {{-- Étape 1 : chercher l'élève --}}
        <label class="block font-medium text-sm text-gray-700">Rechercher un élève (nom, prénom ou matricule)</label>
        <input type="text" wire:model.live.debounce.300ms="recherche" placeholder="Ex : Fall ou ELV-2025-0001"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

        @if ($eleves->count())
            <div class="border rounded mt-2">
                @foreach ($eleves as $e)
                    <button type="button" wire:click="choisir({{ $e->id }})"
                            class="block w-full text-left px-3 py-2 border-b hover:bg-gray-100">
                        {{ $e->nom }} {{ $e->prenom }} · {{ $e->matricule }} · {{ $e->classe->libelle ?? 'sans classe' }}
                    </button>
                @endforeach
            </div>
        @elseif (mb_strlen($recherche) >= 2)
            <p class="text-gray-500 mt-2">Aucun élève trouvé.</p>
        @endif
    @else
        {{-- Étape 2 : l'élève est choisi --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6 p-4 border rounded">
            <div>
                <p class="font-semibold">{{ $eleve->nom }} {{ $eleve->prenom }}</p>
                <p class="text-sm text-gray-600">{{ $eleve->matricule }} · {{ $eleve->classe->libelle ?? 'sans classe' }}</p>
            </div>
            <button type="button" wire:click="changer" class="text-blue-600 underline text-sm">Changer d'élève</button>
        </div>

        <h3 class="font-semibold mb-3">Nouveau paiement</h3>
        <form wire:submit="enregistrer" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
            <div>
                <label class="block font-medium text-sm text-gray-700">Montant (FCFA)</label>
                <input type="number" step="1" min="1" wire:model="montant"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('montant') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Objet</label>
                <select wire:model="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @foreach ($types as $cle => $libelle)
                        <option value="{{ $cle }}">{{ $libelle }}</option>
                    @endforeach
                </select>
                @error('type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Date</label>
                <input type="date" wire:model="date" max="{{ now()->toDateString() }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('date') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-6">
                <button type="submit" class="px-4 py-2 rounded-md hover:opacity-90"
                        style="background-color:#1f2937;color:#ffffff;">
                    Enregistrer le paiement
                </button>
            </div>
        </form>

        <hr class="my-8">

        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Historique des paiements</h3>
            <p class="text-sm">Total payé : <span class="font-bold">{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</span></p>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="py-2">Date</th>
                    <th class="py-2">Reçu</th>
                    <th class="py-2">Objet</th>
                    <th class="py-2">Montant</th>
                    <th class="py-2">Statut</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($paiements as $p)
                    <tr class="border-b">
                        <td class="py-2">{{ $p->date->format('d/m/Y') }}</td>
                        <td class="py-2">{{ $p->recu_numero }}</td>
                        <td class="py-2">{{ $types[$p->type] ?? $p->type }}</td>
                        <td class="py-2">{{ number_format($p->montant, 0, ',', ' ') }} FCFA</td>
                        <td class="py-2">
                            @if ($p->statut === 'paye')
                                <span class="font-semibold" style="color:#15803d;">Payé</span>
                            @else
                                <span class="font-semibold" style="color:#b91c1c;">Annulé</span>
                            @endif
                        </td>
                        <td class="py-2">
                            @if ($p->statut === 'paye')
                                <a class="text-blue-600 underline mr-3" href="{{ route('paiements.recu', $p) }}">Reçu PDF</a>
                                <button type="button" wire:click="annuler({{ $p->id }})"
                                        wire:confirm="Annuler ce paiement ?"
                                        class="underline text-sm" style="color:#b91c1c;">
                                    Annuler
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-gray-500">Aucun paiement enregistré pour cet élève.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</div>

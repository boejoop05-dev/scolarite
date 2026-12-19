<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord : Parent</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <a href="{{ route('parent.inscription') }}"
   class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
    Faire une demande d'inscription
</a>
<x-lien-messagerie class="ml-2 mb-4" />
                <h3 class="mb-4 font-semibold">Mes enfants</h3>
                @forelse (auth()->user()->eleves as $enfant)
                    <p class="py-1">
                        {{ $enfant->prenom }} {{ $enfant->nom }}
                        @if ($enfant->classe) : {{ $enfant->classe->libelle }} @endif
                        (matricule {{ $enfant->matricule }})
                    </p>
                    @if ($enfant->classe)
    <p class="pb-3 text-sm">
        Bulletins de {{ $enfant->prenom }} :
        @foreach ([1, 2, 3] as $t)
            <a class="text-blue-600 underline mr-3" href="{{ route('bulletins.pdf', [$enfant, $t]) }}">Trimestre {{ $t }}</a>
        @endforeach
    </p>
@endif
@php
    $dernieresAbsences = $enfant->absences()->latest('date')->limit(5)->get();
@endphp
@if ($dernieresAbsences->count())
    <div class="pb-3 text-sm">
        <p class="font-semibold">Dernières absences et retards de {{ $enfant->prenom }} :</p>
        @foreach ($dernieresAbsences as $a)
            <p>
                {{ $a->date->format('d/m/Y') }} : {{ $a->type === 'retard' ? 'Retard' : 'Absence' }}
                @if ($a->motif) ({{ $a->motif }}) @endif
                : {{ $a->justifiee ? 'justifiée' : 'non justifiée' }}
            </p>
        @endforeach
    </div>
@endif
@php
    $paiementsEnfant = $enfant->paiements()->where('statut', 'paye')->latest('date')->limit(5)->get();
@endphp
@if ($paiementsEnfant->count())
    <div class="pb-3 text-sm">
        <p class="font-semibold">Derniers paiements de {{ $enfant->prenom }} :</p>
        @foreach ($paiementsEnfant as $p)
            <p>
                {{ $p->date->format('d/m/Y') }} :
                {{ \App\Models\Paiement::TYPES[$p->type] ?? $p->type }} :
                {{ number_format($p->montant, 0, ',', ' ') }} FCFA :
                <a class="text-blue-600 underline" href="{{ route('paiements.recu', $p) }}">Reçu {{ $p->recu_numero }}</a>
            </p>
        @endforeach
    </div>
@endif
                @empty
                    <p class="text-gray-500">Aucun enfant n'est rattaché à votre compte.</p>
                @endforelse
            </div>

            <div class="mt-6 p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="mb-4 font-semibold">Demander une inscription</h3>
                <livewire:inscription.formulaire />
            </div>
        </div>
    </div>
</x-app-layout>

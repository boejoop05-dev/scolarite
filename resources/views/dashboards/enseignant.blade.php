<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord : Enseignant</h2>
    </x-slot>

    @php
        $matieres = \App\Models\Matiere::where('enseignant_id', auth()->id())->with('classe')->get();
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-6">
    <a href="{{ route('enseignant.notes') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Saisir les notes
    </a>
    <a href="{{ route('enseignant.appel') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Faire l'appel
    </a>
    <x-lien-messagerie />
</div>
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="mb-4 font-semibold">Mes matières</h3>
                @forelse ($matieres as $matiere)
                    <p class="py-1">{{ $matiere->libelle }} : classe {{ $matiere->classe->libelle }} (coefficient {{ $matiere->coefficient }})</p>
                @empty
                    <p class="text-gray-500">Aucune matière ne vous est attribuée.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

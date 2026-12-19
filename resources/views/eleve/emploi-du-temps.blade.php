<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon emploi du temps</h2>
    </x-slot>

    @php
        $eleve = \App\Models\Eleve::where('user_id', auth()->id())->first();
        $seances = $eleve && $eleve->classe_id
            ? \App\Models\Seance::with('matiere.enseignant')
                ->whereHas('matiere', fn ($q) => $q->where('classe_id', $eleve->classe_id))
                ->get()
            : collect();
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if ($eleve && $eleve->classe_id)
                    <div class="mb-3">
                        <a class="text-blue-600 underline" href="{{ route('emploi.pdf', ['mode' => 'classe', 'id' => $eleve->classe_id]) }}">
                            Exporter en PDF
                        </a>
                    </div>
                    <x-grille-edt :seances="$seances" detail="enseignant" />
                @else
                    <p class="text-gray-500">Aucune classe n'est rattachée à votre compte.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

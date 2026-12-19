<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon emploi du temps</h2>
    </x-slot>

    @php
        $seances = \App\Models\Seance::with('matiere.classe')
            ->whereHas('matiere', fn ($q) => $q->where('enseignant_id', auth()->id()))
            ->get();
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="mb-3">
                    <a class="text-blue-600 underline" href="{{ route('emploi.pdf', ['mode' => 'enseignant', 'id' => auth()->id()]) }}">
                        Exporter en PDF
                    </a>
                </div>
                <x-grille-edt :seances="$seances" detail="classe" />
            </div>
        </div>
    </div>
</x-app-layout>

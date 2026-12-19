<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord : Élève</h2>
    </x-slot>

    @php
        $eleve = \App\Models\Eleve::where('user_id', auth()->id())->with(['classe', 'notes.matiere'])->first();
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                @if ($eleve)
                    <p class="mb-4">
                        <span class="font-semibold">{{ $eleve->prenom }} {{ $eleve->nom }}</span>
                        @if ($eleve->classe) : {{ $eleve->classe->libelle }} @endif
                    </p>
                    <a href="{{ route('eleve.emploi') }}"
   class="inline-block mb-4 px-4 py-2 rounded-md hover:opacity-90"
   style="background-color:#1f2937;color:#ffffff;">
    Mon emploi du temps
</a>

                    <h3 class="mb-2 font-semibold">Mes notes</h3>
                    @forelse ($eleve->notes as $note)
                        <p class="py-1">{{ $note->matiere->libelle }} (trimestre {{ $note->trimestre }}) : {{ $note->valeur }} / 20</p>
                    @empty
                        <p class="text-gray-500">Aucune note pour le moment.</p>
                    @endforelse
                    @if ($eleve->classe)
    <h3 class="font-semibold mt-6 mb-2">Mes bulletins</h3>
    @foreach ([1, 2, 3] as $t)
        <a class="text-blue-600 underline mr-4" href="{{ route('bulletins.pdf', [$eleve, $t]) }}">Trimestre {{ $t }}</a>
    @endforeach
@endif
                @else
                    <p class="text-gray-500">Aucune fiche élève n'est liée à votre compte.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord : Directeur pédagogique</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-6">
    <a href="{{ route('directeur.inscriptions') }}"
       class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
        Gérer les inscriptions
    </a>
    <a href="{{ route('directeur.resultats') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Résultats et bulletins
    </a>
     <a href="{{ route('directeur.absences') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Absences et retards
    </a>
        <a href="{{ route('directeur.emploi') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Emplois du temps
    </a>
</div>
    <a href="{{ route('paiements.index') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Paiements
    </a>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Élèves inscrits</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Eleve::count() }}</p>
                    <x-lien-messagerie />
                </div>
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Classes</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Classe::count() }}</p>
                </div>
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Moyenne générale des notes</p>
                    <p class="text-3xl font-bold">{{ round(\App\Models\Note::avg('valeur') ?? 0, 2) }} / 20</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

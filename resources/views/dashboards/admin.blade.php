<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord : Administrateur</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap gap-3">
    <a href="{{ route('paiements.index') }}"
       class="inline-block px-4 py-2 rounded-md hover:opacity-90"
       style="background-color:#1f2937;color:#ffffff;">
        Paiements
    </a>
</div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Utilisateurs</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
                    <x-lien-messagerie />
                </div>
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Élèves</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Eleve::count() }}</p>
                </div>
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <p class="text-gray-500">Classes</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Classe::count() }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


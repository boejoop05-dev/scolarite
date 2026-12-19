<div>
    @if ($confirmation)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $confirmation }}</div>
    @endif

    {{-- Les onglets --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <button type="button" wire:click="aller('reception')" class="px-4 py-2 rounded-md"
                style="{{ $vue === 'reception' ? 'background-color:#1f2937;color:#ffffff;' : 'background-color:#e5e7eb;color:#111827;' }}">
            Boîte de réception @if ($nonLus) ({{ $nonLus }}) @endif
        </button>
        <button type="button" wire:click="aller('envoyes')" class="px-4 py-2 rounded-md"
                style="{{ $vue === 'envoyes' ? 'background-color:#1f2937;color:#ffffff;' : 'background-color:#e5e7eb;color:#111827;' }}">
            Messages envoyés
        </button>
        <button type="button" wire:click="aller('nouveau')" class="px-4 py-2 rounded-md"
                style="{{ $vue === 'nouveau' ? 'background-color:#1f2937;color:#ffffff;' : 'background-color:#e5e7eb;color:#111827;' }}">
            Nouveau message
        </button>
    </div>

    {{-- Boîte de réception --}}
    @if ($vue === 'reception')
        @forelse ($reception as $m)
            <button type="button" wire:click="voir({{ $m->id }})"
                    class="block w-full text-left px-3 py-3 border-b hover:bg-gray-50"
                    style="{{ $m->lu_le ? '' : 'font-weight:bold;' }}">
                <span>{{ $m->expediteur->name }}</span>
                <span class="text-gray-500"> · {{ $m->created_at->format('d/m/Y H:i') }}</span>
                <br>
                <span>{{ $m->sujet }}</span>
            </button>
        @empty
            <p class="text-gray-500">Aucun message reçu.</p>
        @endforelse
    @endif

    {{-- Messages envoyés --}}
    @if ($vue === 'envoyes')
        @forelse ($envoyes as $m)
            <button type="button" wire:click="voir({{ $m->id }})"
                    class="block w-full text-left px-3 py-3 border-b hover:bg-gray-50">
                <span>À : {{ $m->destinataire->name }}</span>
                <span class="text-gray-500"> · {{ $m->created_at->format('d/m/Y H:i') }}</span>
                <br>
                <span>{{ $m->sujet }}</span>
                <span class="text-sm text-gray-500"> {{ $m->lu_le ? '(lu)' : '(non lu)' }}</span>
            </button>
        @empty
            <p class="text-gray-500">Vous n'avez envoyé aucun message.</p>
        @endforelse
    @endif

    {{-- Lecture d'un message --}}
    @if ($vue === 'lecture')
        @if ($message)
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-1">{{ $message->sujet }}</h3>
                <p class="text-sm text-gray-600 mb-4">
                    De : {{ $message->expediteur->name }} · À : {{ $message->destinataire->name }}
                    · {{ $message->created_at->format('d/m/Y H:i') }}
                </p>
                <div>{!! nl2br(e($message->contenu)) !!}</div>
            </div>

            <div class="mt-4 flex gap-3">
                @if ((int) $message->destinataire_id === (int) auth()->id())
                    <button type="button" wire:click="repondre" class="px-4 py-2 rounded-md hover:opacity-90"
                            style="background-color:#1f2937;color:#ffffff;">
                        Répondre
                    </button>
                @endif
                <button type="button" wire:click="aller('reception')" class="px-4 py-2 rounded-md"
                        style="background-color:#e5e7eb;color:#111827;">
                    Retour
                </button>
            </div>
        @else
            <p class="text-gray-500">Message introuvable.</p>
        @endif
    @endif

    {{-- Nouveau message --}}
    @if ($vue === 'nouveau')
        <form wire:submit="envoyer" class="space-y-4">
            <div>
                <label class="block font-medium text-sm text-gray-700">Destinataire</label>
                <select wire:model="destinataire_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Choisir un destinataire --</option>
                    @foreach ($destinataires as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $roles[$d->role] ?? $d->role }})</option>
                    @endforeach
                </select>
                @error('destinataire_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Sujet</label>
                <input type="text" wire:model="sujet" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('sujet') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Message</label>
                <textarea wire:model="contenu" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                @error('contenu') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded-md hover:opacity-90"
                    style="background-color:#1f2937;color:#ffffff;">
                Envoyer
            </button>
        </form>
    @endif
</div>

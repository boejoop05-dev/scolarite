@props(['seances', 'editable' => false, 'detail' => 'enseignant'])

@php
    $jours = \App\Models\Seance::JOURS;
    $heures = range(8, 17);
@endphp

<div class="overflow-x-auto" @if ($editable) x-data="{ dragId: null }" @endif>
    <table class="w-full border-collapse text-sm" style="min-width:720px;">
        <thead>
            <tr>
                <th class="border p-2 bg-gray-50" style="width:70px;">Heure</th>
                @foreach ($jours as $nom)
                    <th class="border p-2 bg-gray-50">{{ $nom }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($heures as $h)
                <tr>
                    <td class="border p-2 text-gray-500 align-top">{{ sprintf('%02d:00', $h) }}</td>

                    @foreach ($jours as $numJour => $nom)
                        <td class="border p-1 align-top" style="height:64px;"
                            @if ($editable)
                                x-on:dragover.prevent
                                x-on:drop.prevent="if (dragId) { $wire.deplacer(dragId, {{ $numJour }}, '{{ sprintf('%02d:00', $h) }}'); dragId = null; }"
                            @endif>

                            @foreach ($seances->filter(fn ($s) => (int) $s->jour === $numJour && (int) substr($s->heure_debut, 0, 2) === $h) as $s)
                                <div class="rounded p-1 mb-1"
                                     style="background-color:#dbeafe;color:#1e3a8a;{{ $editable ? 'cursor:grab;' : '' }}"
                                     @if ($editable) draggable="true" x-on:dragstart="dragId = {{ $s->id }}" @endif>
                                    <p class="font-semibold">{{ $s->matiere->libelle }}</p>
                                    <p>{{ substr($s->heure_debut, 0, 5) }}-{{ substr($s->heure_fin, 0, 5) }} · Salle {{ $s->salle }}</p>
                                    <p>
                                        @if ($detail === 'classe')
                                            {{ $s->matiere->classe->libelle }}
                                        @else
                                            {{ $s->matiere->enseignant->name ?? '' }}
                                        @endif
                                    </p>
                                    @if ($editable)
                                        <button type="button" wire:click="supprimer({{ $s->id }})"
                                                wire:confirm="Supprimer ce cours ?"
                                                class="text-xs underline" style="color:#b91c1c;">
                                            Supprimer
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

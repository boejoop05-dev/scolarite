<p>Bonjour {{ $absence->eleve->parent->name }},</p>

<p>
    Nous vous informons que <strong>{{ $absence->eleve->prenom }} {{ $absence->eleve->nom }}</strong>
    ({{ $absence->eleve->classe->libelle ?? '' }}) a été signalé(e)
    <strong>{{ $absence->type === 'retard' ? 'en retard' : 'absent(e)' }}</strong>
    le {{ $absence->date->format('d/m/Y') }}.
</p>

@if ($absence->motif)
    <p>Motif indiqué : {{ $absence->motif }}</p>
@endif

<p>Merci de contacter l'établissement pour justifier cette {{ $absence->type === 'retard' ? 'arrivée tardive' : 'absence' }} si nécessaire.</p>

<p>Cordialement,<br>La direction</p>

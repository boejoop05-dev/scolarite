<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        h1 { text-align: center; font-size: 16px; margin: 0; }
        h2 { text-align: center; font-size: 12px; font-weight: normal; margin: 4px 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 4px; vertical-align: top; }
        th { background: #e5e7eb; }
        .cours { background: #dbeafe; margin-bottom: 3px; padding: 3px; }
    </style>
</head>
<body>
    <h1>EMPLOI DU TEMPS</h1>
    <h2>{{ $titre }}</h2>

    <table>
        <thead>
            <tr>
                <th style="width:50px;">Heure</th>
                @foreach (\App\Models\Seance::JOURS as $nom)
                    <th>{{ $nom }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach (range(8, 17) as $h)
                <tr>
                    <td>{{ sprintf('%02d:00', $h) }}</td>
                    @foreach (\App\Models\Seance::JOURS as $num => $nom)
                        <td>
                            @foreach ($seances->filter(fn ($s) => (int) $s->jour === $num && (int) substr($s->heure_debut, 0, 2) === $h) as $s)
                                <div class="cours">
                                    <strong>{{ $s->matiere->libelle }}</strong><br>
                                    {{ substr($s->heure_debut, 0, 5) }}-{{ substr($s->heure_fin, 0, 5) }}<br>
                                    Salle {{ $s->salle }}<br>
                                    {{ $mode === 'classe' ? ($s->matiere->enseignant->name ?? '') : $s->matiere->classe->libelle }}
                                </div>
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

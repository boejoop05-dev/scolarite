<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { text-align: center; font-size: 20px; margin-bottom: 0; }
        h2 { text-align: center; font-size: 13px; font-weight: normal; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #444; padding: 6px 8px; }
        th { background: #e5e7eb; text-align: left; }
        .centre { text-align: center; }
        .droite { text-align: right; }
        .infos td { border: none; padding: 2px 0; }
        .total td { background: #f3f4f6; font-weight: bold; }
        .signature { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <h1>BULLETIN DE NOTES</h1>
    <h2>Trimestre {{ $trimestre }} · Année scolaire {{ $eleve->classe->annee_scolaire }}</h2>

    <table class="infos">
        <tr>
            <td><strong>Élève :</strong> {{ $eleve->nom }} {{ $eleve->prenom }}</td>
            <td><strong>Matricule :</strong> {{ $eleve->matricule }}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le :</strong> {{ $eleve->date_naissance->format('d/m/Y') }}</td>
            <td><strong>Classe :</strong> {{ $eleve->classe->libelle }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th class="centre">Coef.</th>
                <th class="centre">Note / 20</th>
                <th class="centre">Points</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resultat['lignes'] as $ligne)
                <tr>
                    <td>{{ $ligne['matiere'] }}</td>
                    <td class="centre">{{ rtrim(rtrim(number_format($ligne['coefficient'], 2, ',', ''), '0'), ',') }}</td>
                    <td class="centre">{{ $ligne['note'] !== null ? number_format($ligne['note'], 2, ',', ' ') : '-' }}</td>
                    <td class="centre">{{ $ligne['points'] !== null ? number_format($ligne['points'], 2, ',', ' ') : '-' }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" class="droite">Moyenne générale</td>
                <td class="centre">{{ $resultat['moyenne'] !== null ? number_format($resultat['moyenne'], 2, ',', ' ') . ' / 20' : '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tr>
            <td><strong>Rang dans la classe :</strong> {{ $resultat['rang'] ?? '-' }} / {{ $effectif }}</td>
            <td><strong>Moyenne de la classe :</strong> {{ $moyenne_classe !== null ? number_format($moyenne_classe, 2, ',', ' ') : '-' }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Appréciation :</strong> {{ $appreciation }}</td>
        </tr>
    </table>

    <p class="signature">Fait le {{ now()->format('d/m/Y') }}<br>La direction</p>
</body>
</html>

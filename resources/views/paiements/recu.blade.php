<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { text-align: center; font-size: 20px; margin: 0; }
        h2 { text-align: center; font-size: 13px; font-weight: normal; margin: 4px 0 18px; }
        table { width: 100%; border-collapse: collapse; }
        td { border: 1px solid #444; padding: 7px 9px; }
        td.libelle { width: 30%; background: #e5e7eb; font-weight: bold; }
        .montant { text-align: center; font-size: 22px; font-weight: bold; margin: 18px 0; }
        .signature { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <h1>REÇU DE PAIEMENT</h1>
    <h2>N° {{ $paiement->recu_numero }}</h2>

    <table>
        <tr>
            <td class="libelle">Date</td>
            <td>{{ $paiement->date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="libelle">Élève</td>
            <td>{{ $paiement->eleve->nom }} {{ $paiement->eleve->prenom }}</td>
        </tr>
        <tr>
            <td class="libelle">Matricule</td>
            <td>{{ $paiement->eleve->matricule }}</td>
        </tr>
        <tr>
            <td class="libelle">Classe</td>
            <td>{{ $paiement->eleve->classe->libelle ?? '-' }}</td>
        </tr>
        <tr>
            <td class="libelle">Objet du paiement</td>
            <td>{{ \App\Models\Paiement::TYPES[$paiement->type] ?? $paiement->type }}</td>
        </tr>
    </table>

    <p class="montant">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</p>

    <p class="signature">
        Reçu émis le {{ now()->format('d/m/Y') }}<br>
        La direction
    </p>
</body>
</html>

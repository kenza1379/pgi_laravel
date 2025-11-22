<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            padding: 40px;
            color: #333;
            font-size: 13px;
        }

        .header {
            width: 100%;
            margin-bottom: 40px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #000;
            text-transform: uppercase;
        }

        .company-info {
            margin-top: 5px;
            font-size: 12px;
            color: #555;
        }

        h1 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 22px;
            color: #222;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 6px;
            font-size: 14px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 8px;
        }

        th {
            background: #f2f2f2;
            text-align: left;
            font-size: 13px;
        }

        tfoot td {
            font-weight: bold;
            border-top: 2px solid #000;
        }

        .total-box {
            text-align: right;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">LES FOUS DU GUIDON</div>
        <div class="company-info">
            12 rue de la Liberté, 75000 Paris<br>
            Email : contact@fousduguidon.fr<br>
            Téléphone : 01 23 45 67 89
        </div>
    </div>

    <h1>FACTURE N° {{ $facture->id }}</h1>

    <!-- INFOS FACTURE -->
    <div>
        <p><strong>Date :</strong> {{ $facture->date_facture }}</p>
        <p><strong>Client :</strong> {{ $facture->client->prenom }} {{ $facture->client->nom }}</p>
        <p><strong>Commande associée :</strong> #{{ $facture->commande->id }}</p>
    </div>

    <!-- TABLE PRODUITS -->
    <div class="section-title">Détails des produits</div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix U. (€)</th>
                <th>Total (€)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($facture->commande->lignes as $ligne)
            <tr>
                <td>{{ $ligne->produit->nom }}</td>
                <td>{{ $ligne->quantite }}</td>
                <td>{{ number_format($ligne->prix_vente, 2, ',', ' ') }}</td>
                <td>{{ number_format($ligne->total, 2, ',', ' ') }}</td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">TOTAL FACTURE</td>
                <td>{{ number_format($facture->montant_total, 2, ',', ' ') }} €</td>
            </tr>
        </tfoot>
    </table>

    <!-- TOTAL -->
    <div class="total-box">
        Montant total : {{ number_format($facture->montant_total, 2, ',', ' ') }} €
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Merci pour votre confiance.<br>
        Les Fous du Guidon 🚲 — Votre spécialiste vélo depuis 1998.
    </div>

</body>
</html>

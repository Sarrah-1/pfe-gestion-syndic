<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu</title>
    <style>
        body { font-family: sans-serif; }
        .container { padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Reçu de paiement</h1>
        <p><strong>Nom :</strong> {{ $nom }}</p>
        <p><strong>Montant :</strong> {{ $montant }} DH</p>
        <p><strong>Date :</strong> {{ $date }}</p>
    </div>
</body>
</html>

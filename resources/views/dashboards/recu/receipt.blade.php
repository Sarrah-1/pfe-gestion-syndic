<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; }
        .box {
            border: 1px solid black;
            padding: 20px;
            width: 400px;
        }
        .line { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="line">No immeuble : {{ $immeuble }}</div>
        <div class="line">Nom et prénom : {{ $nom }}</div>
        <div class="line">Période : {{ $periode }}</div>
        <div class="line">Montant : {{ number_format($montant, 2, ',', ' ') }} DH</div>
        <div class="line">Mode de paiement :
            <ul>
                <li>{{ $mode }}</li>
            </ul>
        </div>
        <div class="line">Signature</div>
        <div class="line">L’intéressé : ____________________</div>
        <div class="line">Trésorier : ______________________</div>
    </div>
</body>
</html>

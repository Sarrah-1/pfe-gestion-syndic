<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reçu de Paiement</title>
  <style>
    @page {
      size: A4;
      margin: 15mm;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      width: 210mm;
      height: 297mm;
      font-family: 'Arial', sans-serif;
      line-height: 1.6;
      color: #333;
      margin: 0 auto;
      padding: 0;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      background: white;
    }

    .receipt-container {
      width: 180mm;
      min-height: 267mm; /* 297mm - 2*15mm margin */
      margin: 0;
      padding: 15mm;
      display: flex;
      flex-direction: column;
      background-color: white;
      overflow: hidden;
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #3498db;
      padding-bottom: 15px;
    }

    .header h1 {
      font-size: 24px;
      margin-bottom: 5px;
      color: #2c3e50;
    }

    .header p {
      font-size: 16px;
      color: #7f8c8d;
    }

    .content {
      flex: 1;
      margin-bottom: 20px;
    }

    .detail-row {
      display: flex;
      margin-bottom: 10px;
      padding-bottom: 5px;
      border-bottom: 1px dashed #eee;
    }

    .detail-label {
      font-weight: bold;
      width: 150px;
      color: #2c3e50;
    }

    .detail-value {
      flex: 1;
    }

    .payment-method {
      margin-top: 15px;
      margin-bottom: 15px;
    }

    .amount-row {
      text-align: right;
      margin: 30px 0;
    }

    .amount {
      font-size: 24px;
      font-weight: bold;
      color: #27ae60;
    }

    .signature-section {
      margin-top: 50px;
    }

    .signature-row {
      display: flex;
      justify-content: flex-end;
    }

    .signature-box {
      text-align: center;
      width: 200px;
    }

    .signature-line {
      border-top: 1px solid #333;
      margin: 15px 0;
      height: 1px;
    }

    .signature-date {
  margin-top: 5px;
  font-size: 14px;
}

    .footer {
      text-align: center;
      margin-top: auto;
      padding-top: 15px;
      border-top: 1px solid #eee;
      font-size: 12px;
      color: #7f8c8d;
    }

    @media print {
      html, body {
        width: 210mm;
        height: 297mm;
        margin: 0;
        padding: 0;
      }

      body {
        display: block;
      }

      .receipt-container {
        width: 180mm;
        min-height: 267mm;
        margin: 0;
        padding: 15mm;
        box-shadow: none;
      }

      .header {
        margin-top: 0;
        padding-top: 0;
      }

      .footer {
        position: fixed;
        bottom: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="receipt-container">
    <div class="header">
      <h1>REÇU DE PAIEMENT</h1>
      <p>Copropriété {{ $immeuble }}</p>
    </div>

    <div class="content">
      <div class="detail-row">
        <div class="detail-label">Date :</div>
        <div class="detail-value">{{ date('d/m/Y') }}</div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Nom et prénom :</div>
        <div class="detail-value">{{ $nom }}</div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Période :</div>
        <div class="detail-value">{{ $periode }}</div>
      </div>
      <div class="payment-method">
        <div class="detail-row">
          <div class="detail-label">Mode de paiement :</div>
          <div class="detail-value">{{ $mode }}</div>
        </div>
      </div>
      <div class="amount-row">
        <div class="amount">{{ number_format($montant, 2, ',', ' ') }} DH</div>
      </div>

      <div class="signature-section">
        <div class="signature-row">
          <div class="signature-box">
            <div>L'intéressé(e)</div>
            <div class="signature-line"></div>
            <div class="signature-date">Date: {{ date('d/m/Y') }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer">
      <p>Ce document fait foi de règlement - Merci pour votre confiance</p>
    </div>
  </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>État Journalier - Synthèse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
        }
        .total-badge {
            font-size: 1.1rem;
            background-color: rgba(255,255,255,0.2);
        }
        .table th {
            background-color: #e9ecef;
        }
        .btn-print {
            background-color: #20c997;
            color: white;
        }
        .date-header {
            border-left: 5px solid #0d6efd;
            padding-left: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="date-header">
                <i class="bi bi-calendar-check me-2"></i>
                État Journalier du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
            </h2>
            <button class="btn btn-print" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Imprimer
            </button>
        </div>

        @if($grouped_by_mode_paiement->isEmpty())
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Aucune cotisation trouvée pour cette date.
            </div>
        @else
            @foreach($grouped_by_mode_paiement as $mode => $data)
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">
                                <i class="bi bi-credit-card me-2"></i>
                                {{ ucfirst($mode) }}
                            </h4>
                        </div>
                        <span class="total-badge badge rounded-pill">
                            Total: {{ number_format($data['total'], 2, ',', ' ') }} MAD
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="bi bi-person-fill me-1"></i> Nom</th>
                                        <th><i class="bi bi-house-door-fill me-1"></i> Appartement</th>
                                        <th><i class="bi bi-cash-coin me-1"></i> Montant (MAD)</th>
                                        <th><i class="bi bi-receipt me-1"></i> ID Reçu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['entries'] as $entry)
                                        <tr>
                                            <td>{{ $entry['nom'] }}</td>
                                            <td>{{ $entry['appartement'] }}</td>
                                            <td class="fw-bold">{{ number_format($entry['montant'], 2, ',', ' ') }}</td>
                                            <td><span class="badge bg-secondary">{{ $entry['recu_id'] }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="{{ route('etats.journalier.form') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle-fill me-1"></i> Retour au formulaire
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
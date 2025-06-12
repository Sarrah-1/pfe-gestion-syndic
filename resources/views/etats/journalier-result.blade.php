<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résumé Journalier - Détails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
        }
        body {
            background-color: #f8f9fc;
        }
        .summary-card {
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
        }
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            border-bottom: none;
        }
        .payment-method-icon {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }
        .total-amount {
            font-size: 1.25rem;
            background-color: rgba(255,255,255,0.1);
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
        }
        .table thead th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            background-color: #f8f9fc;
            color: #5a5c69;
            border-bottom: 1px solid #e3e6f0;
        }
        .table tbody tr:hover {
            background-color: #f8f9fc;
        }
        .btn-export {
            background-color: #1cc88a;
            color: white;
        }
        .no-data {
            background-color: #f6f6f6;
            border-left: 4px solid #f6c23e;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h3 text-gray-800 mb-0">
                    <i class="bi bi-file-earmark-text-fill text-primary me-2"></i>
                    Résumé Journalier
                </h1>
                <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($date)->isoFormat('dddd D MMMM YYYY') }}</p>
            </div>
            <div>
                <button onclick="printSectionAsPDF('context')" class="btn btn-export me-2">
                    <i class="bi bi-printer-fill me-1"></i> Imprimer
                </button>
                @if (auth()->user()->role_id == 1)
               <a href="{{ route('dashboard.collecteur') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>  
                @else
                 <a href="{{ route('dashboard.syndic') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>
                @endif
            </div>
        </div>
<div id="context">
        @if(empty($grouped_by_mode_paiement) || count($grouped_by_mode_paiement) === 0)
            <div class="alert no-data alert-dismissible fade show">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Aucune donnée disponible</strong> pour la date sélectionnée.
            </div>
        @else
            @foreach($grouped_by_mode_paiement as $mode => $data)
                <div class="card summary-card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            @if($mode === 'espèce')
                                <i class="bi bi-cash-stack payment-method-icon"></i>
                            @elseif($mode === 'chèque')
                                <i class="bi bi-wallet2 payment-method-icon"></i>
                            @else
                                <i class="bi bi-credit-card payment-method-icon"></i>
                            @endif
                            <h4 class="mb-0">Paiements par {{ ucfirst($mode) }}</h4>
                        </div>
                        <div class="total-amount">
                            {{ number_format($data['total'], 2, ',', ' ') }} MAD
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Résident</th>
                                        <th>Appartement</th>
                                        <th class="text-end">Montant</th>
                                        <th>N° Reçu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['entries'] as $entry)
                                    <tr>
                                        <td class="fw-bold">{{ $entry['nom'] }}</td>
                                        <td><span class="badge bg-light text-dark">{{ $entry['appartement'] }}</span></td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($entry['montant'], 2, ',', ' ') }}</td>
                                        <td><code>{{ $entry['recu_id'] }}</code></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card border-left-success shadow-sm h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Général
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($grouped_by_mode_paiement->sum('total'), 2, ',', ' ') }} MAD
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-currency-exchange fs-1 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function printSectionAsPDF(sectionId) {
  const printContents = document.getElementById(sectionId).innerHTML;
  const originalContents = document.body.innerHTML;
  
  document.body.innerHTML = printContents;
  window.print();
  document.body.innerHTML = originalContents;
}
    </script>

</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résumé Mensuel - Détails</title>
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
        .immeuble-badge {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 600;
        }
        .stats-card {
            border-left: 0.25rem solid;
            height: 100%;
        }
        .stats-card .bi {
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h3 text-gray-800 mb-0">
                    <i class="bi bi-calendar-month-fill text-primary me-2"></i>
                    Résumé Mensuel
                </h1>
                <p class="text-muted mb-0">{{ Carbon\Carbon::createFromDate($annee, $mois, 1)->locale('fr')->monthName }} {{ $annee }}</p>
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
        @if($synthese_par_immeuble->isEmpty())
            <div class="alert no-data alert-dismissible fade show">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Aucune donnée disponible</strong> pour le mois sélectionné.
            </div>
        @else
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stats-card border-left-primary shadow-sm h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Immeubles avec paiements
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $synthese_par_immeuble->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-building text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stats-card border-left-info shadow-sm h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Espèces
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($synthese_par_immeuble->sum('espece'), 2, ',', ' ') }} MAD
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-cash-stack text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stats-card border-left-success shadow-sm h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Général
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($synthese_par_immeuble->sum('total'), 2, ',', ' ') }} MAD
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-currency-exchange text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($synthese_par_immeuble as $immeuble)
                <div class="card summary-card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-building payment-method-icon"></i>
                            <h4 class="mb-0">{{ $immeuble->immeuble_nom }}</h4>
                        </div>
                        <div class="total-amount">
                            {{ number_format($immeuble->total, 2, ',', ' ') }} MAD
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Mode de paiement</th>
                                        <th class="text-end">Montant</th>
                                        <th>Pourcentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">
                                            <i class="bi bi-cash-stack me-2"></i>Espèces
                                        </td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($immeuble->espece, 2, ',', ' ') }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $immeuble->total > 0 ? ($immeuble->espece / $immeuble->total * 100) : 0 }}%" 
                                                     aria-valuenow="{{ $immeuble->espece }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="{{ $immeuble->total }}">
                                                    {{ $immeuble->total > 0 ? round($immeuble->espece / $immeuble->total * 100, 1) : 0 }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">
                                            <i class="bi bi-wallet2 me-2"></i>Chèques
                                        </td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($immeuble->cheque, 2, ',', ' ') }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-info" role="progressbar" 
                                                     style="width: {{ $immeuble->total > 0 ? ($immeuble->cheque / $immeuble->total * 100) : 0 }}%" 
                                                     aria-valuenow="{{ $immeuble->cheque }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="{{ $immeuble->total }}">
                                                    {{ $immeuble->total > 0 ? round($immeuble->cheque / $immeuble->total * 100, 1) : 0 }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">
                                            <i class="bi bi-credit-card me-2"></i>Virements
                                        </td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($immeuble->virement, 2, ',', ' ') }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-warning" role="progressbar" 
                                                     style="width: {{ $immeuble->total > 0 ? ($immeuble->virement / $immeuble->total * 100) : 0 }}%" 
                                                     aria-valuenow="{{ $immeuble->virement }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="{{ $immeuble->total }}">
                                                    {{ $immeuble->total > 0 ? round($immeuble->virement / $immeuble->total * 100, 1) : 0 }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card border-left-info shadow-sm h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Répartition des modes de paiement
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-4">
                                            <span class="badge bg-success me-1"></span> Espèces: 
                                            {{ number_format($synthese_par_immeuble->sum('espece'), 2, ',', ' ') }} MAD
                                        </div>
                                        <div class="col-4">
                                            <span class="badge bg-info me-1"></span> Chèques: 
                                            {{ number_format($synthese_par_immeuble->sum('cheque'), 2, ',', ' ') }} MAD
                                        </div>
                                        <div class="col-4">
                                            <span class="badge bg-warning me-1"></span> Virements: 
                                            {{ number_format($synthese_par_immeuble->sum('virement'), 2, ',', ' ') }} MAD
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-pie-chart-fill fs-1 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-left-success shadow-sm h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Général
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($synthese_par_immeuble->sum('total'), 2, ',', ' ') }} MAD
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
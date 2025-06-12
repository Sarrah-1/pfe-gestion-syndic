<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>États Financiers - Espace Copropriétaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #2ecc71;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        
        .financial-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .financial-header {
            background-color: white;
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .financial-body {
            background-color: white;
            padding: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .summary-item:last-child {
            border-bottom: none;
            font-weight: bold;
        }
        
        .payment-method {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .payment-icon {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .cash { background-color: #e3f2fd; color: #1976d2; }
        .check { background-color: #e8f5e9; color: #388e3c; }
        .transfer { background-color: #f3e5f5; color: #8e24aa; }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }
        
        .highlight-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .highlight-value {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .positive { color: var(--success-color); }
        .negative { color: var(--accent-color); }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="bi bi-graph-up me-2"></i>
                États Financiers - <span id="current-month">Mai 2023</span>
            </h2>
            <div>
                <button class="btn btn-outline-primary me-2" onclick="printReport()">
                    <i class="bi bi-printer"></i> Imprimer
                </button>
                <button class="btn btn-primary" onclick="downloadPDF()">
                    <i class="bi bi-download"></i> PDF
                </button>
            </div>
        </div>
        
        <!-- Sélection du mois -->
        <div class="card financial-card mb-4">
            <div class="financial-header">
                <i class="bi bi-calendar2-month me-2"></i>
                Sélection du mois
            </div>
            <div class="financial-body">
                <div class="row">
                    <div class="col-md-6">
                        <select class="form-select" id="month-selector">
                            <option value="1">Janvier</option>
                            <option value="2">Février</option>
                            <option value="3">Mars</option>
                            <option value="4">Avril</option>
                            <option value="5" selected>Mai</option>
                            <option value="6">Juin</option>
                            <option value="7">Juillet</option>
                            <option value="8">Août</option>
                            <option value="9">Septembre</option>
                            <option value="10">Octobre</option>
                            <option value="11">Novembre</option>
                            <option value="12">Décembre</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select class="form-select" id="year-selector">
                            <option value="2022">2022</option>
                            <option value="2023" selected>2023</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary mt-3" onclick="loadFinancialData()">
                    <i class="bi bi-arrow-repeat"></i> Actualiser
                </button>
            </div>
        </div>
        
        <!-- Synthèse mensuelle -->
        <div class="row">
            <div class="col-md-4">
                <div class="highlight-card">
                    <div>Recettes du mois</div>
                    <div class="highlight-value positive">8,500 MAD</div>
                    <small>Cumul annuel: 42,500 MAD</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-card">
                    <div>Versements</div>
                    <div class="highlight-value">5,500 MAD</div>
                    <small>Cumul annuel: 27,500 MAD</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-card">
                    <div>Restant en caisse</div>
                    <div class="highlight-value positive">3,000 MAD</div>
                    <small>Espèces + Chèques uniquement</small>
                </div>
            </div>
        </div>
        
        <!-- Détails par mode de paiement -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card financial-card">
                    <div class="financial-header">
                        <i class="bi bi-cash-stack me-2"></i>
                        Recettes du mois
                    </div>
                    <div class="financial-body">
                        <div class="payment-method">
                            <div class="payment-icon cash">
                                <i class="bi bi-cash"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span>Espèces</span>
                                    <span>4,200 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-method">
                            <div class="payment-icon check">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span>Chèques</span>
                                    <span>2,800 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-method">
                            <div class="payment-icon transfer">
                                <i class="bi bi-bank2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span>Virements</span>
                                    <span>1,500 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="summary-item mt-3">
                            <span>Total recettes</span>
                            <span class="fw-bold">8,500 MAD</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card financial-card">
                    <div class="financial-header">
                        <i class="bi bi-arrow-up-circle me-2"></i>
                        Versements en banque
                    </div>
                    <div class="financial-body">
                        <div class="payment-method">
                            <div class="payment-icon cash">
                                <i class="bi bi-cash"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span>Espèces</span>
                                    <span>3,000 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-method">
                            <div class="payment-icon check">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span>Chèques</span>
                                    <span>2,500 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="summary-item mt-3">
                            <span>Total versements</span>
                            <span class="fw-bold">5,500 MAD</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Virements reçus</span>
                            <span>1,500 MAD</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Graphiques -->
        <div class="card financial-card mt-4">
            <div class="financial-header">
                <i class="bi bi-pie-chart me-2"></i>
                Répartition des paiements
            </div>
            <div class="financial-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <canvas id="paymentMethodsChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <canvas id="incomeVsDepositChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Calcul du restant en caisse -->
        <div class="card financial-card mt-4">
            <div class="financial-header">
                <i class="bi bi-calculator me-2"></i>
                Calcul du restant en caisse
            </div>
            <div class="financial-body">
                <div class="alert alert-info">
                    <strong>Formule :</strong> (Recettes en espèces + chèques) - (Versements en espèces + chèques)
                </div>
                <div class="calculation-steps">
                    <div class="calculation-step">
                        <span class="step-number">1</span>
                        <span class="step-text">Recettes (Espèces + Chèques) = 4,200 MAD + 2,800 MAD = <strong>7,000 MAD</strong></span>
                    </div>
                    <div class="calculation-step">
                        <span class="step-number">2</span>
                        <span class="step-text">Versements (Espèces + Chèques) = 3,000 MAD + 2,500 MAD = <strong>5,500 MAD</strong></span>
                    </div>
                    <div class="calculation-step result">
                        <span class="step-number">=</span>
                        <span class="step-text">Restant en caisse = 7,000 MAD - 5,500 MAD = <strong class="positive">3,000 MAD</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialisation des graphiques
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des méthodes de paiement
            const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
            new Chart(paymentMethodsCtx, {
                type: 'pie',
                data: {
                    labels: ['Espèces', 'Chèques', 'Virements'],
                    datasets: [{
                        data: [4200, 2800, 1500],
                        backgroundColor: [
                            '#1976d2',
                            '#388e3c',
                            '#8e24aa'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Répartition des recettes'
                        }
                    }
                }
            });
            
            // Graphique recettes vs versements
            const incomeVsDepositCtx = document.getElementById('incomeVsDepositChart').getContext('2d');
            new Chart(incomeVsDepositCtx, {
                type: 'bar',
                data: {
                    labels: ['Recettes', 'Versements'],
                    datasets: [{
                        label: 'MAD',
                        data: [8500, 5500],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 99, 132, 0.7)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Recettes vs Versements'
                        }
                    }
                }
            });
        });
        
        // Fonctions de contrôle
        function loadFinancialData() {
            const month = document.getElementById('month-selector').value;
            const year = document.getElementById('year-selector').value;
            
            const monthNames = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", 
                              "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
            
            document.getElementById('current-month').textContent = `${monthNames[month-1]} ${year}`;
            
            // Ici, vous feriez un appel AJAX pour récupérer les données réelles
            // fetch(`/api/financial-data?month=${month}&year=${year}`)
            //   .then(response => response.json())
            //   .then(data => updateUI(data));
            
            alert(`Chargement des données pour ${month}/${year}...`);
        }
        
        function printReport() {
            window.print();
        }
        
        function downloadPDF() {
            alert("Génération du PDF en cours...");
            // Implémentez la génération/export PDF ici
        }
    </script>
</body>
</html>
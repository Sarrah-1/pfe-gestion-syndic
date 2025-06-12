<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Copropriétaire</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #2ecc71;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--dark-color);
            color: white;
            padding: 20px 0;
        }
        
        .main-content {
            flex: 1;
            background-color: #f5f7fa;
            overflow-y: auto;
        }
        
        /* Profil utilisateur */
        .user-profile {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-profile h3 {
            margin: 10px 0 5px;
            font-size: 1.2rem;
        }
        
        .user-profile p {
            color: #bdc3c7;
            font-size: 0.9rem;
            margin: 0;
        }
        
        /* Menu de navigation */
        .nav-menu {
            list-style: none;
            padding: 20px 0;
        }
        
        .nav-menu li {
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }
        
        .nav-menu li:hover {
            background-color: rgba(255,255,255,0.1);
        }
        
        .nav-menu li.active {
            background-color: var(--primary-color);
        }
        
        .nav-menu li .menu-icon {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        /* Header main content */
        .content-header {
            background-color: white;
            color: var(--dark-color);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .logout-btn {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
        
        /* Contenu principal */
        .container {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Sections de contenu */
        .dashboard-section {
            display: none;
        }
        
        .dashboard-section.active {
            display: block;
        }
        
        /* Styles pour les sous-menus */
        .data-section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .data-section h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .welcome-message {
            text-align: center;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .welcome-message h2 {
            color: var(--dark-color);
            margin-bottom: 10px;
        }
        
        /* Menu items */
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px;
            margin: 10px 0;
            background-color: #f9f9f9;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .menu-item:hover {
            background-color: #f0f0f0;
            transform: translateX(5px);
        }
        
        .menu-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--light-color);
            border-radius: 50%;
            margin-right: 15px;
            font-size: 1.2rem;
            color: var(--primary-color);
        }
        
        .menu-text {
            font-size: 1rem;
            font-weight: 500;
        }
        
        /* Stats cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--dark-color);
        }
        
        .stat-card .positive {
            color: var(--success-color);
        }
        
        .stat-card .negative {
            color: var(--accent-color);
        }
        
        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: var(--primary-color);
            color: white;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .payment-status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .paid {
            background-color: #e8f5e9;
            color: var(--success-color);
        }
        
        .pending {
            background-color: #fff3e0;
            color: #ffa000;
        }
        
        .overdue {
            background-color: #ffebee;
            color: var(--accent-color);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Nouveaux styles pour la section Situation Personnelle */
        .situation-personnelle-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .situation-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .situation-card h3 {
            color: var(--dark-color);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .situation-value {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .situation-positive {
            color: var(--success-color);
        }

        .situation-negative {
            color: var(--accent-color);
        }

        .situation-neutral {
            color: var(--primary-color);
        }

        /* CSS for the Sidebar Footer Button */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* CSS for the Contact Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .modal-overlay.visible {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background-color: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            width: 40%;
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            transform: translateY(-50px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.visible .modal-content {
            transform: translateY(0);
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            color: #aaa;
            cursor: pointer;
            transition: color 0.2s;
        }
        .modal-close:hover {
            color: #333;
        }

        #contact-form h2 {
            color: var(--dark-color);
            text-align: center;
            margin-bottom: 10px;
        }
        #contact-form p {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }

        #contact-form .form-group {
            margin-bottom: 15px;
        }

        #contact-form .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }

        #contact-form input,
        #contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        #contact-form input:focus,
        #contact-form textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        #contact-form .btn-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 6px;
            background-color: var(--primary-color);
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        #contact-form .btn-submit:hover {
            background-color: var(--secondary-color);
        }
        #contact-form .btn-submit:disabled {
            background-color: #95a5a6;
            cursor: not-allowed;
        }

        #form-feedback {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-weight: 500;
        }
        #form-feedback.success {
            background-color: #d4edda;
            color: #155724;
        }
        #form-feedback.error {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Month select styles */
        .month-select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            background-color: white;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .month-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .financial-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .financial-table th, .financial-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .financial-table th {
            background-color: var(--primary-color);
            color: white;
        }

        .action-btn {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .action-btn:hover {
            background-color: var(--secondary-color);
        }

        .action-btn .menu-icon {
            margin-right: 8px;
            font-size: 1rem;
        }

        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .error-message {
            color: var(--accent-color);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="user-profile">
            <div class="avatar">👤</div>
            <h3 id="sidebar-username">coproprietaire</h3>  
        </div>  
        <ul class="nav-menu">
            <li class="active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </li>
            <li data-section="personal">
                <span class="menu-icon">📋</span>
                <span>Situation Personnelle</span>
            </li>
            <li data-section="financial">
                <span class="menu-icon">📈</span>
                <span>États Financiers</span>
            </li>
        </ul>
        <div class="sidebar-footer">
            <div class="nav-menu">
                <li id="contact-support-btn">
                    <span class="menu-icon">✉</span>
                    <span>Contact Support</span>
                </li>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="content-header">
            <h1 id="content-title">Tableau de Bord</h1>
            <button class="logout-btn">Déconnexion</button>
        </div>
        
        <div class="container">
            <!-- Tableau de Bord -->
            <div class="dashboard-section active" id="dashboard-section">
                <div class="welcome-message">
                    <h2>Bienvenue dans votre espace copropriétaire</h2>
                    <p>Consultez votre situation financière et gérez vos interactions avec la copropriété.</p>
                </div>
                
                <div class="data-section">
                    <h2>Ma Situation Financière</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Cotisation Mensuelle</h3>
                            <div class="value">{{$versements->sum('montant')}} MAD</div>
                        </div>
                        <div class="stat-card">
                            <h3>Prochain Paiement</h3>
                            <div class="value">{{$next}}</div>
                        </div>
                        <div class="stat-card">
                            <h3>Statut</h3>
                            <div class="value positive">À jour</div>
                        </div>
                    </div>
                </div>
                
                <div class="data-section">
                    <h2>Derniers Paiements</h2>    
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Statut</th>
                                <th>Reçu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($versements as $versement)
                            
                            <tr>
                                <td>{{$versement->date_versement}}</td>
                                <td>{{$versement->montant}}</td>
                                <td>{{$versement->recu->mode_paiement}}</td>
                                @if ($versement->recu->valider)
                                <td><span class="payment-status paid">Payé</span></td>
                                @else
                                <td><span class="payment-status pending">En attente</span></td>
                                @endif
                                <td><button class="action-btn">Télécharger</button></td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Situation Personnelle -->
            <div class="dashboard-section" id="personal-section">
                <div class="data-section">
                    <h2>Ma Situation Personnelle</h2>                   
                    <div class="situation-personnelle-grid">
                        <div class="situation-card">
                            <h3>Dernier Paiement</h3>
                            <div class="situation-value situation-neutral">{{$date}}</div>
                            <p>Date de votre dernier versement</p>
                        </div>                      
                        <div class="situation-card">
                            <h3>Prochaine Échéance</h3>
                            <div class="situation-value">{{$next}}</div>
                            <p>Date du prochain prélèvement</p>
                        </div>
                    </div>                 
                    <div id="trans-table">
                        <h3 style="margin-top: 30px;">Historique des Transactions</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Libellé</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($versements as $versement)                         
                                <tr>
                                    <td>{{$versement->date_versement}}</td>
                                    <td>{{$versement->montant}} MAD</td>                              
                                </tr>                     
                                @endforeach
                            </tbody>
                        </table>
                    </div>              
                    <div style="margin-top: 20px;">
                        <button class="action-btn" onclick="printSectionAsPDF('trans-table')">
                            <i class="bi bi-printer"></i> Imprimer ma situation
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- États Financiers -->
            <div class="dashboard-section" id="financial-section">
                <div class="data-section">
                    <h2>États Financiers</h2>
                    
                    <!-- Menu déroulant pour la sélection du mois -->
                    <div style="margin-bottom: 20px;">
                        <label for="month-select" style="display: block; margin-bottom: 8px; font-weight: 500;">Sélectionnez un mois :</label>
                        <select id="month-select" class="month-select">
                            <option value="">-- Choisir un mois --</option>
                            <option value="2025-01">Janvier 2025</option>
                            <option value="2025-02">Février 2025</option>
                            <option value="2025-03">Mars 2025</option>
                            <option value="2025-04">Avril 2025</option>
                            <option value="2025-05">Mai 2025</option>
                            <option value="2025-06">Juin 2025</option>
                            <option value="2025-07">Juillet 2025</option>
                            <option value="2025-08">Août 2025</option>
                            <option value="2025-09">Septembre 2025</option>
                            <option value="2025-10">Octobre 2025</option>
                            <option value="2025-11">Novembre 2025</option>
                            <option value="2025-12">Décembre 2025</option>
                        </select>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                        <button class="action-btn" id="download-pdf-btn">
                            <span class="menu-icon">📥</span> Télécharger l'état mensuel en PDF
                        </button>
                        <button class="action-btn" id="print-btn">
                            <span class="menu-icon">🖨️</span> Imprimer l'état financier
                        </button>
                    </div>
                    
                    <!-- Section d'affichage des données financières -->
                    <div id="financial-data" style="display: none;">
                        <div id="print">
                        <h3>Synthèse mensuelle</h3>
                        <table class="financial-table" >
                            <thead>
                                <tr>
                                    <th>Montant</th>
                                    <th>Date de versement</th>
                                    <th>Charge de collect</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be populated here -->
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Modal -->
            <div id="contact-modal" class="modal-overlay">
                <div class="modal-content">
                    <button id="modal-close-btn" class="modal-close">&times;</button>
                    <form id="contact-form">
                        @csrf
                        <h2>Contact Support</h2>
                        
                        <div class="form-group">
                            <label for="contact-name">Your Name</label>
                            <input type="text" id="contact-name" name="name" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-email">Your Email</label>
                            <input type="email" id="contact-email" name="email" value="{{ auth()->user()->email ?? '' }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-subject">Subject</label>
                            <input type="text" id="contact-subject" name="subject" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-message">How can we help?</label>
                            <textarea id="contact-message" name="message" rows="2" required></textarea>
                        </div>

                        <div id="form-feedback"></div>
                        
                        <button type="submit" id="contact-submit-btn" class="btn-submit">
                            <span class="btn-text">Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navigation handling
            document.querySelectorAll('.nav-menu li').forEach(item => {
                if(item.dataset.section) {
                    item.addEventListener('click', function() {
                        // Update menu
                        document.querySelectorAll('.nav-menu li').forEach(i => i.classList.remove('active'));
                        this.classList.add('active');
                        
                        // Hide all sections
                        document.querySelectorAll('.dashboard-section').forEach(section => {
                            section.classList.remove('active');
                        });
                        
                        // Show corresponding section
                        const sectionId = this.dataset.section + '-section';
                        document.getElementById(sectionId).classList.add('active');
                        
                        // Update title
                        const sectionNames = {
                            'dashboard': 'Tableau de Bord',
                            'personal': 'Situation Personnelle',
                            'financial': 'États Financiers'
                        };
                        document.getElementById('content-title').textContent = 
                            sectionNames[this.dataset.section];
                    });
                }
            });
            
            // Logout handling
            document.querySelector('.logout-btn').addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm("Déconnecter votre session ?")) {
                    document.getElementById('logout-form').submit();
                }
            });
            
            // Contact modal handling
            const contactBtn = document.getElementById('contact-support-btn');
            const contactModal = document.getElementById('contact-modal');
            const closeModalBtn = document.getElementById('modal-close-btn');
            const contactForm = document.getElementById('contact-form');
            const feedbackDiv = document.getElementById('form-feedback');
            const submitBtn = document.getElementById('contact-submit-btn');

            if (contactBtn && contactModal && closeModalBtn && contactForm) {
                // Open Modal
                contactBtn.addEventListener('click', () => {
                    console.log('ana hna');
                    
                    contactModal.style.display = 'flex';
                    setTimeout(() => contactModal.classList.add('visible'), 10);
                });

                // Close Modal
                const closeModal = () => {
                    contactModal.classList.remove('visible');
                    setTimeout(() => {
                        contactModal.style.display = 'none';
                        feedbackDiv.style.display = 'none';
                        feedbackDiv.className = '';
                    }, 300);
                };

                closeModalBtn.addEventListener('click', closeModal);
                contactModal.addEventListener('click', (e) => {
                    if (e.target === contactModal) {
                        closeModal();
                    }
                });

                // Handle Form Submission
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const btnText = submitBtn.querySelector('.btn-text');

                    // Show loader and disable button
                    submitBtn.disabled = true;
                    feedbackDiv.style.display = 'none';

                    fetch("{{ route('syndic.contact') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                           return response.json().then(errorData => {
                               throw errorData;
                           });
                        }
                        return response.json();
                    })
                    .then(data => {
                        feedbackDiv.className = 'success';
                        feedbackDiv.textContent = data.message;
                        feedbackDiv.style.display = 'block';
                        contactForm.reset();
                        setTimeout(closeModal, 2500);
                    })
                    .catch(errorData => {
                        feedbackDiv.className = 'error';
                        if (errorData && errorData.errors) {
                            const firstError = Object.values(errorData.errors)[0][0];
                            feedbackDiv.textContent = firstError;
                        } else {
                            feedbackDiv.textContent = errorData.message || 'An unknown error occurred. Please try again.';
                        }
                        feedbackDiv.style.display = 'block';
                        console.error('Error:', errorData);
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                    });
                });
            }

            // Financial data handling
            const monthSelect = document.getElementById('month-select');
            const downloadPdfBtn = document.getElementById('download-pdf-btn');
            const printBtn = document.getElementById('print-btn');
            

            monthSelect?.addEventListener('change', function() {
                if (this.value) {
                    console.log('Fetching data for month:', this.value);
                    
                    fetchVersementsData(this.value);
                } else {
                    document.getElementById('financial-data').style.display = 'none';
                }
            });

            downloadPdfBtn?.addEventListener('click', function() {
                if (monthSelect.value) {
                    printSectionAsPDF('print');
                } else {
                    alert('Veuillez sélectionner un mois');
                }
            });

            printBtn?.addEventListener('click', function() {
                if (monthSelect.value) {
                    window.print();
                } else {
                    alert('Veuillez sélectionner un mois');
                }
            });

            // Set username from session
            const username = sessionStorage.getItem('username') || 'coproprietaire';
            document.getElementById('sidebar-username').textContent = username;
        });

        // Fetch financial data
   async function fetchVersementsData(monthValue) {
    const financialData = document.getElementById('financial-data');
    const tableBody = document.querySelector('#financial-data tbody');
    
    try {
        // Show loading state
        financialData.style.display = 'block';
        tableBody.innerHTML = '<tr><td colspan="3">Chargement des données...</td></tr>';
console.log(monthValue);

        const response = await fetch('/financialData?month=' + monthValue);


        if (!response.ok) throw new Error('Erreur réseau');

        const { success, data } = await response.json();
        if (!success) throw new Error('Erreur de données');



        populateVersementsTable(data);
        
    } catch (error) {
        console.error('Erreur:', error);
        tableBody.innerHTML = `
            <tr>
                <td colspan="3" class="error-message">Erreur lors du chargement: ${error.message}</td>
            </tr>
        `;
    }
}
        // Populate financial table
        function populateVersementsTable(versements) {
            console.log(versements);
            
            const tbody = document.querySelector('#financial-data tbody');
            tbody.innerHTML = '';

            if (!versements || versements.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3">Aucun versement pour ce mois</td></tr>';
                return;
            }

            versements.forEach(versement => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${versement.montant} €</td>
                    <td>${versement.date_versement}</td>
                    <td>${versement.charge_collect}</td>
                `;
                tbody.appendChild(row);
            });

            // Add total row
           const total = versements.reduce((sum, v) => sum + parseFloat(v.montant), 0);

            const totalRow = document.createElement('tr');
            totalRow.className = 'total-row';
            totalRow.innerHTML = `
                <td><strong>${total} €</strong></td>
                <td colspan="2"><strong>Total</strong></td>
            `;
            tbody.appendChild(totalRow);
        }

        // Get month name from YYYY-MM format
        function getMonthName(monthValue) {
            const [year, month] = monthValue.split('-');
            const months = [
                'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
            ];
            return months[parseInt(month) - 1] + ' ' + year;
        }

        // Print section as PDF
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
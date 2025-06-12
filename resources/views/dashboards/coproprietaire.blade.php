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
            <li data-section="financial">
                <span class="menu-icon">📈</span>
                <span>États Financiers</span>
            </li>
            <li data-section="contacts">
                <span class="menu-icon">📧</span>
                <span>Contacts</span>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="content-header">
            <h1 id="content-title">Tableau de Bord </h1>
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
                            <div class="value">850 MAD</div>
                        </div>
                        <div class="stat-card">
                            <h3>Prochain Paiement</h3>
                            <div class="value">01/06/2023</div>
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
                            <tr>
                                <td>15/05/2023</td>
                                <td>850,00</td>
                                <td>Virement</td>
                                <td><span class="payment-status paid">Payé</span></td>
                                <td><button class="action-btn">Télécharger</button></td>
                            </tr>
                            <tr>
                                <td>15/04/2023</td>
                                <td>850,00</td>
                                <td>Virement</td>
                                <td><span class="payment-status paid">Payé</span></td>
                                <td><button class="action-btn">Télécharger</button></td>
                            </tr>
                            <tr>
                                <td>15/03/2023</td>
                                <td>850,00</td>
                                <td>Chèque</td>
                                <td><span class="payment-status paid">Payé</span></td>
                                <td><button class="action-btn">Télécharger</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- États Financiers -->
            <div class="dashboard-section" id="financial-section">
                <div class="data-section">
                    <h2>États Financiers</h2>
                    
                    <div class="menu-item" onclick="alert('Consulter l\'état mensuel des recettes')">
                        <div class="menu-icon">📆</div>
                        <div class="menu-text">État mensuel des recettes</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Consulter la situation globale')">
                        <div class="menu-icon">🏘️</div>
                        <div class="menu-text">Situation globale de la résidence</div>
                    </div>
                </div>
            </div>
            
            <!-- Contacts -->
            <div class="dashboard-section" id="contacts-section">
                <div class="data-section">
                    <h2>Contacts Utiles</h2>
                    
                    <div class="menu-item" onclick="window.open('mailto:syndic@residence.com')">
                        <div class="menu-icon">👔</div>
                        <div class="menu-text">Contacter le syndic</div>
                    </div>
                    
                    <div class="menu-item" onclick="window.open('mailto:regisseur@residence.com')">
                        <div class="menu-icon">👤</div>
                        <div class="menu-text">Contacter le régisseur</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Voir les autres copropriétaires')">
                        <div class="menu-icon">👥</div>
                        <div class="menu-text">Autres copropriétaires</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de la navigation
            document.querySelectorAll('.nav-menu li').forEach(item => {
                if(item.dataset.section) {
                    item.addEventListener('click', function() {
                        // Mise à jour du menu
                        document.querySelectorAll('.nav-menu li').forEach(i => i.classList.remove('active'));
                        this.classList.add('active');
                        
                        // Masquer toutes les sections
                        document.querySelectorAll('.dashboard-section').forEach(section => {
                            section.classList.remove('active');
                        });
                        
                        // Afficher la section correspondante
                        const sectionId = this.dataset.section + '-section';
                        document.getElementById(sectionId).classList.add('active');
                        
                        // Mettre à jour le titre
                        const sectionNames = {
                            'dashboard': 'Tableau de Bord',
                            'financial': 'États Financiers',
                            'contacts': 'Contacts'
                        };
                        document.getElementById('content-title').textContent = 
                            sectionNames[this.dataset.section] ;
                    });
                }
            });
            
            // Déconnexion
            document.querySelector('.logout-btn').addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm("Déconnecter votre session ?")) {
                    document.getElementById('logout-form').submit();
                }
            });
            
            // Récupération des infos utilisateur
            const username = sessionStorage.getItem('username') || 'coproprietaire';
            const appartement = sessionStorage.getItem('appartement') || 'Appartement A12 - Les Cèdres';
            
            document.getElementById('sidebar-username').textContent = username;
            document.getElementById('sidebar-appartement').textContent = appartement;
        });
    </script>
</body>
</html>
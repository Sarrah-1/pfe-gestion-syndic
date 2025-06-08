<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Régisseur</title>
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
        .submenu {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .submenu h2 {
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
        
        .action-btn {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .validate-btn {
            background-color: var(--success-color);
            color: white;
        }
        
        .reject-btn {
            background-color: var(--accent-color);
            color: white;
        }
        
        .view-btn {
            background-color: var(--primary-color);
            color: white;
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
            <h3 id="sidebar-username">Régisseur</h3>
            <p id="sidebar-email">regisseur@immeuble.com</p>
        </div>
       
        <ul class="nav-menu">
            <li class="active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </li>
            <li data-section="bordereaux">
                <span class="menu-icon">🏦</span>
                <span>Bordereaux de Versement</span>
            </li>
            <li data-section="rectifications">
                <span class="menu-icon">✏️</span>
                <span>Rectifications</span>
            </li>
            <li data-section="recus">
                <span class="menu-icon">📝</span>
                <span>Gestion des Reçus</span>
            </li>
            <li data-section="rapports">
                <span class="menu-icon">📈</span>
                <span>Rapports</span>
            </li>
        </ul>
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
                    <h2>Bienvenue dans votre espace régisseur</h2>
                    <p>Gérez les bordereaux de versement et validez les paiements des copropriétaires.</p>
                </div>
                
                <div class="submenu">
                    <h2>Statistiques des Validations</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Bordereaux en attente</h3>
                            <div class="value">12</div>
                        </div>
                        <div class="stat-card">
                            <h3>Rectifications à traiter</h3>
                            <div class="value">5</div>
                        </div>
                        <div class="stat-card">
                            <h3>Reçus à signer</h3>
                            <div class="value">8</div>
                        </div>
                        <div class="stat-card">
                            <h3>Taux de traitement</h3>
                            <div class="value">78%</div>
                        </div>
                    </div>
                </div>
                
                <div class="submenu">
                    <h2>Derniers bordereaux en attente</h2>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>N° Bordereau</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>BV-2023-045</td>
                                <td>15/05/2023</td>
                                <td>€2,850.00</td>
                                <td>En attente</td>
                                <td>
                                    <button class="action-btn validate-btn">Valider</button>
                                    <button class="action-btn reject-btn">Rejeter</button>
                                    <button class="action-btn view-btn">Détails</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BV-2023-044</td>
                                <td>14/05/2023</td>
                                <td>€1,720.00</td>
                                <td>En attente</td>
                                <td>
                                    <button class="action-btn validate-btn">Valider</button>
                                    <button class="action-btn reject-btn">Rejeter</button>
                                    <button class="action-btn view-btn">Détails</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BV-2023-043</td>
                                <td>12/05/2023</td>
                                <td>€3,920.00</td>
                                <td>En attente</td>
                                <td>
                                    <button class="action-btn validate-btn">Valider</button>
                                    <button class="action-btn reject-btn">Rejeter</button>
                                    <button class="action-btn view-btn">Détails</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Bordereaux de Versement -->
            <div class="dashboard-section" id="bordereaux-section">
                <div class="submenu">
                    <h2>Bordereaux de Versement</h2>
                    
                    <div class="menu-item" onclick="alert('Valider les bordereaux de versement')">
                        <div class="menu-icon">✅</div>
                        <div class="menu-text">Valider les bordereaux de versement</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Valider les bordereaux de paiement')">
                        <div class="menu-icon">💰</div>
                        <div class="menu-text">Valider les bordereaux de paiement</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Historique des bordereaux')">
                        <div class="menu-icon">📜</div>
                        <div class="menu-text">Historique des bordereaux</div>
                    </div>
                </div>
            </div>
            
            <!-- Rectifications -->
            <div class="dashboard-section" id="rectifications-section">
                <div class="submenu">
                    <h2>Gestion des Rectifications</h2>
                    
                    <div class="menu-item" onclick="alert('Valider les demandes de rectification')">
                        <div class="menu-icon">✏️</div>
                        <div class="menu-text">Valider les demandes de rectification</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Historique des rectifications')">
                        <div class="menu-icon">🔄</div>
                        <div class="menu-text">Historique des rectifications</div>
                    </div>
                </div>
            </div>
            
            <!-- Gestion des Reçus -->
            <div class="dashboard-section" id="recus-section">
                <div class="submenu">
                    <h2>Validation des Reçus</h2>
                    
                    <div class="menu-item" onclick="alert('Signature des reçus')">
                        <div class="menu-icon">📝</div>
                        <div class="menu-text">Signature des reçus (caissier et intéressé)</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Archivage des reçus')">
                        <div class="menu-icon">📁</div>
                        <div class="menu-text">Archivage des reçus validés</div>
                    </div>
                </div>
            </div>
            
            <!-- Rapports -->
            <div class="dashboard-section" id="rapports-section">
                <div class="submenu">
                    <h2>Rapports</h2>
                    
                    <div class="menu-item" onclick="alert('Générer des rapports de validation')">
                        <div class="menu-icon">📊</div>
                        <div class="menu-text">Générer des rapports de validation</div>
                    </div>
                    
                    <div class="menu-item" onclick="alert('Audit des opérations')">
                        <div class="menu-icon">🔍</div>
                        <div class="menu-text">Audit des opérations</div>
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
                            'bordereaux': 'Bordereaux de Versement',
                            'rectifications': 'Rectifications',
                            'recus': 'Gestion des Reçus',
                            'rapports': 'Rapports'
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
            
            // Gestion des boutons de validation/rejet
            document.querySelectorAll('.validate-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('tr');
                    if (confirm("Valider ce bordereau ?")) {
                        row.remove();
                        alert("Bordereau validé avec succès !");
                    }
                });
            });
            
            document.querySelectorAll('.reject-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('tr');
                    if (confirm("Rejeter ce bordereau ?")) {
                        const reason = prompt("Veuillez indiquer la raison du rejet :");
                        if (reason !== null) {
                            row.remove();
                            alert("Bordereau rejeté avec succès !");
                        }
                    }
                });
            });
            
            // Récupération des infos utilisateur
            const username = sessionStorage.getItem('username') || 'Régisseur';
            const email = sessionStorage.getItem('email') || 'regisseur@immeuble.com';
            
            document.getElementById('sidebar-username').textContent = username;
            document.getElementById('sidebar-email').textContent = email;
        });
    </script>
</body>
</html>
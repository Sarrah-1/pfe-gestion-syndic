<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Chargé de la Collecte</title>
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
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
            background-color: rgba(255, 255, 255, 0.1);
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
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .data-section h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="date"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.95rem;
        }

        .form-group input[readonly] {
            background-color: #f0f0f0;
        }
        
        .form-actions {
            margin-top: 20px;
            text-align: right;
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

        .menu-icon { /* This class is used for both nav menu and item menu, ensure consistency or separate */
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
        .nav-menu li .menu-icon { /* Specific for nav menu icons if needed */
             background-color: transparent;
             color: white;
             width: auto;
             height: auto;
             font-size: 1.1rem; /* Already defined */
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        th,
        td {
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
            font-size: 0.9rem;
        }

        .validate-btn { /* This class exists in CSS but not used in HTML, can be used for future */
            background-color: var(--success-color);
            color: white;
        }

        .edit-btn { /* This class is used for table action and form submit, style accordingly */
            background-color: var(--primary-color);
            color: white;
        }
        .form-actions .edit-btn { /* Specific for form submit button if needed */
             background-color: var(--success-color); /* Example: green for save */
        }


        .print-btn {
            background-color: #9b59b6;
            color: white;
        }
        
        .btn { /* General button styling, similar to action-btn */
            padding: 8px 15px;
            margin-right: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.95rem;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        .btn-success {
            background-color: var(--success-color);
            color: white;
        }
        .btn-success:hover {
            background-color: #27ae60;
        }
        .btn-warning {
            background-color: #f39c12;
            color: white;
        }
        .btn-warning:hover {
            background-color: #e67e22;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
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
    <div class="sidebar">
        <div class="user-profile">
            <div class="avatar">👤</div>
            <h3 id="sidebar-username"> {{ auth()->user()->username}}</h3>
          
        </div>

        <ul class="nav-menu">
            <li class="active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </li>
            <li data-section="data"> <span class="menu-icon">👤</span> <span>Gestion Utilisateurs</span> </li>
            <li data-section="versements">
                <span class="menu-icon">💰</span>
                <span>Saisie des Versements</span>
            </li>
            <li data-section="recus">
                <span class="menu-icon">📄</span>
                <span>Gestion des Reçus</span>
            </li>
            <li data-section="etats">
                <span class="menu-icon">📋</span>
                <span>Édition des États</span>
            </li>
            <li data-section="bordereaux">
                <span class="menu-icon">🏦</span>
                <span>Bordereaux</span>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="content-header">
            <h1 id="content-title">Tableau de Bord</h1>
            <button class="logout-btn">Déconnexion</button>
        </div>

        <div class="container">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="dashboard-section active" id="dashboard-section">
                <div class="welcome-message">
                    <h2>Bienvenue dans votre espace Chargé de la Collecte</h2>
                    <p>Gérez les versements, éditez les reçus et générez les états financiers.</p>
                </div>

                <div class="data-section">
                    <h2>Statistiques de Collecte</h2>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Versements aujourd'hui</h3>
                            <div class="value">12</div> </div>
                        <div class="stat-card">
                            <h3>Montant collecté</h3>
                            <div class="value">2,850</div> </div>
                        <div class="stat-card">
                            <h3>Reçus à éditer</h3>
                            <div class="value">5</div> </div>
                        
                    </div>
                </div>

                <div class="data-section">
                    <h2>Derniers versements</h2>

                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Immeuble</th>
                                <th>Appartement</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($versements as $versement)
                            <tr>
                                <td>{{$versement->date_versement}}</td>
                                <td>{{$versement->coproprietaire->appartement->immeuble->name}}</td>
                                <td>Appart {{$versement->coproprietaire->appartement->num_appartement}}</td>
                                <td> {{$versement->montant}} MAD</td>
                                <td>
                                    <button class="action-btn edit-btn">Modifier</button>
                                    <button class="action-btn print-btn">Reçu</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-section" id="data-section">
                <div class="data-section">
                    <h2 id="user-form-title">Ajouter un Copropriétaire</h2> <form id="user-form" action="{{route('addUser')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="user-name">Nom complet</label>
                            <input type="text" id="user-name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="user-role">Rôle</label>
                            <input type="text" placeholder="Copropriétaire" value="Copropriétaire" readonly>
                            <input type="hidden" name="role" value="3" readonly> </div>

                        <div class="form-group" id="building-group">
                            <label for="user-building">Immeuble</label>
                            <select id="user-building" name="building" required> <option value="">Sélectionner un immeuble</option>
                                @foreach($immeubles as $immeuble)
                                <option value="{{ $immeuble->id }}">{{ $immeuble->name }} ({{ $immeuble->adresse }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" id="appartement-group">
                            <label for="appartement">Appartement</label>
                            <select id="appartement" name="appart" required> <option value="">Sélectionner d'abord un immeuble</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="action-btn" id="cancel-user-btn">Annuler</button>
                            <button type="submit" class="action-btn edit-btn">Enregistrer</button> </div>
                    </form>
                </div>
            </div>

            <div class="dashboard-section" id="versements-section">
                <div class="data-section">
                    <h2>Saisie des Versements</h2>
                    <form action="{{route('versement.store')}}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="immeubless">Immeuble</label>
                            <select class="form-control" id="immeubless" name="immeuble" required>
                                <option value="">Sélectionner un immeuble</option>
                                @foreach($immeubles as $immeuble)
                                <option value="{{ $immeuble->id }}">{{ $immeuble->name }} ({{ $immeuble->adresse }})</option> @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="appartementsss">Appartement</label>
                            <select class="form-control" id="appartementsss" name="appartement" required>
                                <option value="">Sélectionner d'abord un immeuble</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="coproprietaire">Copropriétaire</label>
                            <input type="text" class="form-control" id="coproprietaire" readonly>
                            <input type="hidden" name="coproprietaire" id="coproprietaire_id">
                        </div>

                        <div class="form-group">
                            <label for="montant">Montant </label>
                            <input type="number" step="0.01" class="form-control" id="montant" name="montant" required>
                        </div>
                        <div class="form-group">
                            <label for="date">Date de versement</label>
                            <input type="date" class="form-control" id="date" name="date" required> </div>

                        <div class="form-group">
                            <label for="mode_paiement">Mode de paiement</label>
                            <select class="form-control" id="mode_paiement" name="mode_paiement" required>
                                <option value="espece">Espèce</option>
                                <option value="cheque">Chèque</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>

                        <div id="cheque_fields" style="display: none;">
                            <div class="form-group">
                                <label for="numero_cheque">Numéro du chèque</label>
                                <input type="text" class="form-control" id="numero_cheque" name="numero_cheque">
                            </div>
                            <div class="form-group">
                                <label for="banque">Banque</label>
                                <input type="text" class="form-control" id="banque" name="banque">
                            </div>
                            <div class="form-group">
                                <label for="date_cheque">Date du chèque</label>
                                <input type="date" class="form-control" id="date_cheque" name="date_cheque">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Enregistrer le versement</button>
                    </form>
                </div>
            </div>

            <div class="dashboard-section" id="recus-section">
                <div class="data-section">
                    <h2>Gestion des Reçus</h2>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>N° Reçu</th>
                                <th>Date</th>
                                <th>Copropriétaire</th>
                                <th>Immeuble/Appartement</th>
                                <th>Montant</th>
                                <th>Mode Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recus as $recu)
                            <tr>
                                <td>{{ $recu->numero }}</td>
                                <td>{{ $recu->created_at->format('d/m/Y') }}</td>
                                <td>{{ $recu->versement->coproprietaire->name }}</td> <td>{{ $recu->versement->coproprietaire->appartement->immeuble->name }} - Appt {{ $recu->versement->coproprietaire->appartement->num_appartement}}</td>
                                <td>{{ number_format($recu->versement->montant, 2, ',', ' ') }} </td>
                                <td>{{ ucfirst($recu->versement->mode_paiement) }}</td> <td>
                                    <a href="{{route('recu.imprimer',$recu->id)}}" class="btn btn-sm btn-primary" target="_blank">
                                        Imprimer
                                    </a>
                                    <a href="{{ route('recus.edit', $recu->id) }}" class="btn btn-sm btn-warning">
                                         Modifier
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-section" id="etats-section">
                <div class="data-section">
                    <h2>Édition des États</h2>
                    <div class="row mb-4" style="display: flex; gap: 20px;"> <div class="col-md-6" style="flex: 1;">
                            <h3>État Journalier</h3>
                           <form action="{{ route('etats.journalier') }}" method="POST" target="_blank">
                                @csrf
                                <div class="form-group">
                                    <label for="date_journalier">Date</label>
                                    <input type="date" class="form-control" id="date_journalier" name="date" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Générer l'état journalier</button>
                            </form>
                        </div>

                        <div class="col-md-6" style="flex: 1;">
                            <h3>État Mensuel</h3>
                           <form action="{{ route('etats.mensuel') }}" method="POST" target="_blank">
                                @csrf
                                <div class="form-group">
                                    <label for="mois_mensuel">Mois</label>
                                    <select class="form-control" id="mois_mensuel" name="mois" required>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $i == date('n') ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                                            </div>
                                <div class="form-group">
                                    <label for="annee_mensuel">Année</label>
                                    <input type="number" class="form-control" id="annee_mensuel" name="annee" value="{{ date('Y') }}" required min="2000" max="{{ date('Y') + 5 }}">
                                </div>
                                <button type="submit" class="btn btn-primary">Générer l'état mensuel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" id="bordereaux-section">
                <div class="data-section">
                    <h2>Bordereaux de Versement</h2>
                    <div class="mb-4" style="margin-bottom: 20px;">
                        <a href="" class="btn btn-success">
                            Créer un nouveau bordereau
                        </a>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>N° Bordereau</th>
                                <th>Date</th>
                                <th>Montant Total</th>
                                <th>Nombre de versements</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bordereaux as $bordereau)
                            <tr>
                                <td>{{ $bordereau->numero }}</td>
                                <td>{{ $bordereau->date->format('d/m/Y') }}</td>
                                <td>{{ number_format($bordereau->montant_total, 2, ',', ' ') }} €</td>
                                <td>{{ $bordereau->versements->count() }}</td>
                                <td>
                                    @if($bordereau->valide)
                                    <span class="badge badge-success" style="background-color: var(--success-color); color: white; padding: 3px 6px; border-radius: 3px;">Validé</span>
                                    @else
                                    <span class="badge badge-warning" style="background-color: #f39c12; color: white; padding: 3px 6px; border-radius: 3px;">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('bordereau.show', $bordereau->id) }}"
                                        class="btn btn-sm btn-primary" target="_blank">
                                        Voir/Imprimer
                                    </a>
                                    @if(!$bordereau->valide)
                                    <a href="{{ route('bordereau.edit', $bordereau->id) }}"
                                        class="btn btn-sm btn-warning">
                                        Modifier
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Navigation Menu ===
        document.querySelectorAll('.nav-menu li').forEach(item => {
            if (item.dataset.section) {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.nav-menu li').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    document.querySelectorAll('.dashboard-section').forEach(section => {
                        section.classList.remove('active');
                    });

                    const sectionId = this.dataset.section + '-section';
                    const sectionElement = document.getElementById(sectionId);
                    if (sectionElement) {
                        sectionElement.classList.add('active');
                    }

                    const sectionNames = {
                        'dashboard': 'Tableau de Bord',
                        'data': 'Gestion Utilisateurs', // Updated Name
                        'versements': 'Saisie des Versements',
                        'recus': 'Gestion des Reçus',
                        'etats': 'Édition des États',
                        'bordereaux': 'Bordereaux'
                    };
                    document.getElementById('content-title').textContent = sectionNames[this.dataset.section] || 'Section';
                });
            }
        });

        // === Logout Button ===
        const logoutButton = document.querySelector('.logout-btn');
        if (logoutButton) {
            logoutButton.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm("Déconnecter votre session ?")) {
                    const logoutForm = document.getElementById('logout-form');
                    if (logoutForm) {
                        logoutForm.submit();
                    }
                }
            });
        }

        // === Placeholder Alert Buttons for table actions ===
        document.querySelectorAll('#dashboard-section .data-section table .edit-btn').forEach(btn => {
            btn.addEventListener('click', function(event) {
                // Prevent form submission if this button is inside a form and not type="button"
                // However, these are specifically for table rows, so direct action or modal is expected.
                alert("Fonction de modification du versement à implémenter.");
            });
        });

        document.querySelectorAll('#dashboard-section .data-section table .print-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert("Fonction d'impression du reçu à implémenter.");
            });
        });

        // === Sidebar User Info from SessionStorage ===
        const sidebarUsername = document.getElementById('sidebar-username');
        const sidebarEmail = document.getElementById('sidebar-email');
        // if (sidebarUsername && sidebarEmail) {
        //     const username = sessionStorage.getItem('username') || 'Chargé de la Collecte';
        //     const email = sessionStorage.getItem('email') || 'collecte@immeuble.com';
        //     sidebarUsername.textContent = username;
        //     sidebarEmail.textContent = email;
        // }

        // === Dynamic Apartment Loading Function ===
        function setupDynamicApartmentLoading(buildingSelectElement, apartmentSelectElement, coOwnerNameInputElement, coOwnerIdInputElement, fetchUrlPrefix) {
            let fetchedApartmentData = [];

            if (!buildingSelectElement || !apartmentSelectElement) {
                return;
            }

            buildingSelectElement.addEventListener('change', function() {
                const buildingId = this.value;
                apartmentSelectElement.innerHTML = '<option value="">Chargement...</option>'; // Clear previous options and show loading
                if (coOwnerNameInputElement) coOwnerNameInputElement.value = '';
                if (coOwnerIdInputElement) coOwnerIdInputElement.value = '';
                fetchedApartmentData = [];

                if (buildingId) {
                    fetch(`${fetchUrlPrefix}${buildingId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Erreur HTTP ! Statut: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            apartmentSelectElement.innerHTML = '<option value="">Sélectionner un appartement</option>'; // Reset after loading
                            fetchedApartmentData = data;
                            if (data.length === 0) {
                                apartmentSelectElement.innerHTML = '<option value="">Aucun appartement trouvé</option>';
                            }
                            data.forEach(appartement => {
                                const option = document.createElement('option');
                                option.value = appartement.id;
                                option.textContent = appartement.num_appartement;
                                apartmentSelectElement.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Erreur AJAX lors du chargement des appartements:', error);
                            apartmentSelectElement.innerHTML = '<option value="">Erreur de chargement</option>';
                            // alert('Impossible de charger les appartements. Vérifiez la console pour les erreurs.');
                        });
                } else {
                     apartmentSelectElement.innerHTML = '<option value="">Sélectionner d\'abord un immeuble</option>';
                }
            });

            if (apartmentSelectElement && coOwnerNameInputElement && coOwnerIdInputElement) { // Ensure coOwner inputs are there for this part
                apartmentSelectElement.addEventListener('change', function() {
                    const selectedApartmentId = parseInt(this.value);
                    const selectedAppartement = fetchedApartmentData.find(app => app.id === selectedApartmentId);

                    if (selectedAppartement && selectedAppartement.coproprietaire) {
                        coOwnerNameInputElement.value = selectedAppartement.coproprietaire.name || 'Nom inconnu';
                        coOwnerIdInputElement.value = selectedAppartement.coproprietaire.id || '';
                    } else {
                        coOwnerNameInputElement.value = '';
                        coOwnerIdInputElement.value = '';
                    }
                });
            }
        }

        // --- Setup for "Saisie des Versements" Form ---
        const versementImmeubleSelect = document.getElementById('immeubless');
        const versementApartmentSelect = document.getElementById('appartementsss');
        const versementCoproprietaireInput = document.getElementById('coproprietaire');
        const versementCoproprietaireIdInput = document.getElementById('coproprietaire_id');

        if (versementImmeubleSelect && versementApartmentSelect) { // coOwner inputs are optional for the function itself but required for their specific event listener part
            setupDynamicApartmentLoading(
                versementImmeubleSelect,
                versementApartmentSelect,
                versementCoproprietaireInput, // Can be null if not needed for a specific form
                versementCoproprietaireIdInput, // Can be null
                '/immeuble/appartement/' // Ensure this is your correct API endpoint prefix
            );
        }

        // --- Setup for "Ajouter un Utilisateur" Form ---
        const userImmeubleSelect = document.getElementById('user-building');
        const userApartmentSelect = document.getElementById('appartement');

        if (userImmeubleSelect && userApartmentSelect) {
            setupDynamicApartmentLoading(
                userImmeubleSelect,
                userApartmentSelect,
                null, // No dedicated co-owner name input in user form to auto-fill by this script
                null, // No dedicated co-owner ID input in user form to auto-fill by this script
                '/immeuble/available/' // Ensure this is your correct API endpoint prefix
            );
        }

        // === Cheque Fields Toggle Logic ===
        const modePaiementSelect = document.getElementById('mode_paiement');
        const chequeFieldsDiv = document.getElementById('cheque_fields');

        if (modePaiementSelect && chequeFieldsDiv) {
            modePaiementSelect.addEventListener('change', function() {
                if (this.value === 'cheque') {
                    chequeFieldsDiv.style.display = 'block';
                } else {
                    chequeFieldsDiv.style.display = 'none';
                }
            });
            // Trigger change on load in case 'cheque' is pre-selected (e.g. form validation error or edit)
            if (modePaiementSelect.value === 'cheque') {
                 chequeFieldsDiv.style.display = 'block';
            }
        }
        
        // === Cancel User Form Button ===
        const cancelUserBtn = document.getElementById('cancel-user-btn');
        const userForm = document.getElementById('user-form'); 

        if (cancelUserBtn && userForm) {
            cancelUserBtn.addEventListener('click', function() {
                if (confirm("Voulez-vous annuler et effacer les champs du formulaire ?")) {
                    userForm.reset(); 
                    // Also reset dynamically populated selects like apartments
                    if(userApartmentSelect) {
                        userApartmentSelect.innerHTML = '<option value="">Sélectionner d\'abord un immeuble</option>';
                    }
                }
            });
        }

    });
    </script>
</body>
</html>
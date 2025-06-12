<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Syndic </title>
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
        .submenu {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        .menu-item .menu-icon {
            /* Adjusted to not conflict with nav-menu icon if it's different */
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

        .menu-item.active-sub-content {
            background-color: var(--secondary-color) !important;
            color: white;
        }

        .menu-item.active-sub-content .menu-text,
        .menu-item.active-sub-content .menu-icon {
            color: white !important;
        }

        .action-btn {
            padding: 6px 12px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .edit-btn {
            background-color: #3498db;
            color: white;
        }

        .edit-btn:hover {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c0392b;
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

        .welcome-message {
            text-align: center;
            padding: 20px;
            margin-bottom: 30px;
        }

        .welcome-message h2 {
            color: var(--dark-color);
            margin-bottom: 10px;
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
        }

        .edit-btn {
            background-color: var(--primary-color);
            color: white;
        }

        .delete-btn {
            background-color: var(--accent-color);
            color: white;
        }

        .add-btn {
            background-color: var(--success-color);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
            display: inline-block;
        }

        /* Form styles */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-actions {
            margin-top: 20px;
            text-align: right;
        }

        /* Table and Filter Styles */
        .syndic-table {
            width: 100%;
            border-collapse: collapse;
            /* margin-top is handled by .visible class */
        }

        .syndic-table th,
        .syndic-table td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }

        .syndic-table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }

        .syndic-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .syndic-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        #recus-filter-container {
            padding: 10px 15px;
            /* Adjusted padding */
            background-color: #e9ecef;
            /* Lightened background */
            border-radius: 6px;
            /* margin-top is handled by .visible class */
            transition: opacity 0.4s ease, max-height 0.4s ease-out, margin-top 0.4s ease, padding 0.3s ease;
            overflow: hidden;
            opacity: 0;
            max-height: 0;
            margin-top: 0;
            border: 1px solid #dee2e6;
            /* Added border */
        }

        #filter-recus {
            padding: 8px 10px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            /* Standard bootstrap-like border color */
            min-width: 220px;
            /* Slightly wider */
            background-color: white;
        }

        #recus-table {
            transition: opacity 0.4s ease, max-height 0.4s ease-out, margin-top 0.4s ease;
            overflow: hidden;
            opacity: 0;
            max-height: 0;
            display: table;
            margin-top: 0;
            width: 100%;
            /* Ensure it takes full width if not already */
            border-collapse: collapse;
            /* Ensure this is set */
        }

        #recus-filter-container.visible {
            opacity: 1;
            max-height: 100px;
            margin-top: 20px;
            /* Add margin when visible */
            padding: 10px 15px;
            /* Restore padding */
        }

        #recus-table.visible {
            opacity: 1;
            max-height: 1500px;
            margin-top: 20px;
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

            #filter-recus {
                min-width: 100%;
                margin-top: 5px;
            }

            #recus-filter-container label {
                display: block;
                /* Stack label on small screens */
            }
        }

        form {
            margin-bottom: 20px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="user-profile">
            <div class="avatar">👤</div>
            <h3 id="sidebar-username">Syndic</h3>
            <p id="sidebar-email">{{ auth()->user()->username }}</p>
        </div>

        <ul class="nav-menu">
            <li class="active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </li>
            <li data-section="users">
                <span class="menu-icon">👥</span>
                <span>Gestion Copropriétaire</span>
            </li>
            <li data-section="buildings">
                <span class="menu-icon">🏢</span>
                <span>Gestion Immeubles</span>
            </li>
            <li data-section="payments">
                <span class="menu-icon">💵</span>
                <span>Validation des Paiements</span>
            </li>
            <li data-section="etats">
                <span class="menu-icon">📈</span>
                <span>Consultation des États</span>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="content-header">
            <h1 id="content-title">Tableau de Bord</h1>
            <button class="logout-btn">Déconnexion</button>
        </div>

        <div class="container">
            <div class="dashboard-section active" id="dashboard-section">
                <div class="welcome-message">
                    <h2>Bienvenue dans votre espace syndic</h2>
                    <p>Consultez les statistiques financières et gérez les cotisations de votre immeuble.</p>
                </div>

                <div class="submenu">
                    <h2>Synthèse Financière</h2>

                    <div class="stats-grid">
                        <!-- Carte 1: Nombre de copropriétaires -->
                        <div class="stat-card">
                            <h3>Copropriétaires</h3>
                            <div class="value">{{ count($coproprietaires) }}</div>
                        </div>

                        <!-- Carte 2: Nombre d'immeubles -->
                        <div class="stat-card">
                            <h3>Immeubles</h3>
                            <div class="value">{{ count($immeubles) }}</div>
                        </div>

                        <!-- Carte 3: Reçus à valider -->
                        <div class="stat-card">
                            <h3>Reçus en attente</h3>
                            <div class="value">{{ $recus->where('valider', false)->count() }}</div>
                        </div>

                        <!-- Carte 4: Total des paiements ce mois -->
                        <div class="stat-card">
                            <h3>Paiements ce mois</h3>
                            <div class="value">
                                {{ $recus->where('versement.date_versement', '>=', now()->startOfMonth())->sum('versement.montant') }}
                                MAD
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" id="users-section">
                <div class="submenu">
                    <h2>Gestion des Copropriétaires</h2>

                    <div class="menu-item active-sub-content" id="add-user-trigger">
                        <div class="menu-icon">➕</div>
                        <div class="menu-text">Ajouter un Copropriétaire</div>
                    </div>

                    <div class="menu-item" id="list-users-trigger">
                        <div class="menu-icon">📋</div>
                        <div class="menu-text">Liste des Copropriétaires</div>
                    </div>
                </div>

                <!-- Formulaire d'ajout -->
                <div id="add-user-form" style="display: none;">
                    <div class="submenu">
                        <h2>Ajouter un Copropriétaire</h2>
                        <form id="user-form" action="{{ route('addUser') }}" method="post">
                            @csrf
                            <input type="hidden" name="_method" id="form-method" value="POST">
                            <div class="form-group">
                                <label for="user-name">Nom complet</label>
                                <input type="text" id="user-name" name="name" required>
                            </div>

                            <div class="form-group">
                                <label for="user-role">Rôle</label>
                                <input type="text" placeholder="Copropriétaire" value="Copropriétaire" readonly>
                                <input type="hidden" name="role" value="3" readonly>
                            </div>

                            <div class="form-group" id="building-group">
                                <label for="user-building">Immeuble</label>
                                <select id="user-building" name="building" required>
                                    <option value="">Sélectionner un immeuble</option>
                                    @foreach ($immeubles as $immeuble)
                                        <option value="{{ $immeuble->id }}">{{ $immeuble->name }}
                                            ({{ $immeuble->adresse }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group" id="appartement-group">
                                <label for="appartement">Appartement</label>
                                <select id="appartement" name="appart" required>
                                    <option value="">Sélectionner d'abord un immeuble</option>
                                </select>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="action-btn" id="cancel-user-btn">Annuler</button>
                                <button type="submit" class="action-btn edit-btn">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Liste des utilisateurs -->
                <div id="users-list" style="display: none; margin-top: 20px;">
                    <div class="submenu">
                        <h2>Liste des Copropriétaires</h2>
                        <table id="users-table" class="syndic-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Immeuble</th>
                                    <th>Appartement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($coproprietaires as $coproprietaire)
                                    <tr>
                                        <td>{{ $coproprietaire->username }}</td>

                                        <td>{{ $coproprietaire->appartement->immeuble->name ?? 'N/A' }}</td>
                                        <td>Appt {{ $coproprietaire->appartement->num_appartement ?? 'N/A' }}</td>
                                        <td>
                                            <button class="action-btn edit-btn"
                                                data-id="{{ $coproprietaire->id }}">Modifier</button>
                                            <button class="action-btn delete-btn"
                                                data-id="{{ $coproprietaire->id }}">Supprimer</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <!-- Gestion des Immeubles -->
            <div class="dashboard-section" id="buildings-section">
                <button class="add-btn" id="add-imm-btn">+ Ajouter un Immeuble</button>
                <div class="data-section">
                    <h2>Gestion des Immeubles</h2>
                    <table id="immeubles-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Adresse</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($immeubles as $immeuble)
                                <tr>
                                    <td>{{ $immeuble->name }}</td>
                                    <td>{{ $immeuble->adresse ?? 'N/A' }}</td>
                                    <td>
                                        <button class="action-btn edit-btn"
                                            data-id="{{ $immeuble->id }}">Modifier</button>
                                        <button class="action-btn delete-btn"
                                            data-id="{{ $immeuble->id }}">Supprimer</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="data-section" id="immeuble-form-section" style="display: none; margin-top: 20px;">
                    <div>
                        <h3 id="immeuble-form-title">Ajouter un Immeuble</h3>
                        <form id="immeuble-form" method="post" action="{{ route('immeuble.create') }}">
                            @csrf
                            <div class="form-group">
                                <label for="immeuble-name">Nom</label>
                                <input type="text" id="immeuble-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="immeuble-adresse">Adresse</label>
                                <input type="text" id="immeuble-adresse" name="adresse" required>
                            </div>
                            <div class="form-group">
                                <label for="immeuble-num">Numéro Immeuble</label>
                                <input type="text" id="immeuble-num" name="numImmeuble" required>
                            </div>
                            <div class="form-group">
                                <label for="immeuble-nb-appartements">Nombre d'Appartements</label>
                                <input type="number" id="immeuble-nb-appartements" name="nbAppartement" required>
                            </div>
                            <button type="submit">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" id="payments-section">
                <div class="submenu">
                    <h2>Validation des Paiements</h2>

                    <div class="menu-item" id="valider-recus-trigger">
                        <div class="menu-icon">📝</div>
                        <div class="menu-text">Valider les reçus</div>
                    </div>
                </div>

                <div id="recus-filter-container">
                    <label for="filter-recus" style="margin-right: 10px; font-weight: 500;">Filtrer par
                        statut:</label>
                    <select id="filter-recus">
                        <option value="all">Tous</option>
                        <option value="valides">Validés (Oui)</option>
                        <option value="non_valides">Non Validés (Non)</option>
                    </select>
                </div>

                <table id="recus-table" class="syndic-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Validé</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($recus) && count($recus) > 0)
                            @foreach ($recus as $recu)
                                <tr data-valider="{{ $recu->valider ? 'true' : 'false' }}">
                                    <td>{{ $recu->id }}</td>
                                    <td>{{ $recu->versement->coproprietaire->username }}</td>
                                    <td>{{ $recu->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $recu->versement->montant }} MAD</td>
                                    <td><a href="{{ route('valider', $recu->id) }}"
                                            type="button">{{ $recu->valider ? 'Oui' : 'Non' }}</a></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">Aucun reçu à afficher.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section" id="etats-section">
                <div class="data-section">
                    <h2>Consultation des États</h2>
                    <div class="row mb-4" style="display: flex; gap: 20px;">
                        <div class="col-md-6" style="flex: 1;">
                            <h3>État Journalier</h3>
                            <form action="{{ route('etats.journalier') }}" method="POST" target="_blank">
                                @csrf
                                <div class="form-group">
                                    <label for="date_journalier">Date</label>
                                    <input type="date" class="form-control" id="date_journalier" name="date"
                                        value="{{ date('Y-m-d') }}" required>
                                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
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
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}"
                                                {{ $i == date('n') ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="annee_mensuel">Année</label>
                                    <input type="number" class="form-control" id="annee_mensuel" name="annee"
                                        value="{{ date('Y') }}" required min="2000"
                                        max="{{ date('Y') + 5 }}">
                                </div>
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                <button type="submit" class="btn btn-primary">Générer l'état mensuel</button>
                            </form>
                        </div>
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
                if (item.dataset.section) {
                    item.addEventListener('click', function() {
                        document.querySelectorAll('.nav-menu li').forEach(i => i.classList.remove(
                            'active'));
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
                            'users': 'Gestion Copropriétaire',
                            'payments': 'Validation des Paiements',
                            'buildings': 'Gestion Immeubles',
                            'etats': 'Consultation des États'
                        };
                        const contentTitleElement = document.getElementById('content-title');
                        if (contentTitleElement) {
                            contentTitleElement.textContent = sectionNames[this.dataset.section] ||
                                'Section';
                        }
                    });
                }
            });

            // Déconnexion
            const logoutButton = document.querySelector('.logout-btn');
            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm("Déconnecter votre session ?")) {
                        const logoutForm = document.getElementById('logout-form');
                        if (logoutForm) logoutForm.submit();
                    }
                });
            }

            // Validation des Reçus - Toggle Table and Filter
            const validerRecusTrigger = document.getElementById('valider-recus-trigger');
            const recusTable = document.getElementById('recus-table');
            const recusFilterContainer = document.getElementById('recus-filter-container');
            const filterRecusSelect = document.getElementById('filter-recus');

            if (validerRecusTrigger && recusTable && recusFilterContainer && filterRecusSelect) {
                validerRecusTrigger.addEventListener('click', () => {
                    const isCurrentlyVisible = recusTable.classList.contains('visible');

                    if (!isCurrentlyVisible) {
                        recusFilterContainer.classList.add('visible');
                        recusTable.classList.add('visible');
                        validerRecusTrigger.classList.add('active-sub-content');
                    } else {
                        recusFilterContainer.classList.remove('visible');
                        recusTable.classList.remove('visible');
                        validerRecusTrigger.classList.remove('active-sub-content');
                    }
                });

                filterRecusSelect.addEventListener('change', () => {
                    const filterValue = filterRecusSelect.value;
                    const rows = recusTable.querySelectorAll('tbody tr');

                    let visibleRows = 0;
                    rows.forEach(row => {
                        if (!row.hasAttribute('data-valider')) {
                            if (row.querySelector('td[colspan="5"]')) {
                                return;
                            }
                        }

                        const isValide = row.dataset.valider === 'true';
                        let showRow = false;

                        if (filterValue === 'all') {
                            showRow = true;
                        } else if (filterValue === 'valides' && isValide) {
                            showRow = true;
                        } else if (filterValue === 'non_valides' && !isValide) {
                            showRow = true;
                        }

                        row.style.display = showRow ? '' : 'none';
                        if (showRow) visibleRows++;
                    });

                    const noResultsRow = recusTable.querySelector('tbody tr td[colspan="5"]');
                    if (noResultsRow) {
                        if (rows.length === 1 && noResultsRow) {
                            noResultsRow.parentElement.style.display = '';
                        } else if (visibleRows === 0 && rows.length > 1) {
                            // Gérer le cas où aucun résultat ne correspond au filtre
                        } else if (visibleRows > 0 && noResultsRow) {
                            noResultsRow.parentElement.style.display = 'none';
                        }
                    }
                });

                filterRecusSelect.addEventListener('change', () => {
                    const filterValue = filterRecusSelect.value;
                    const rows = recusTable.querySelectorAll('tbody tr');

                    let visibleRows = 0;
                    rows.forEach(row => {
                        // Ignorer la ligne "Aucun reçu à afficher"
                        if (row.querySelector('td[colspan="5"]')) {
                            // On ne masque pas encore, on décidera plus bas
                            return;
                        }

                        const isValide = row.dataset.valider === 'true';
                        let showRow = false;

                        if (filterValue === 'all') {
                            showRow = true;
                        } else if (filterValue === 'valides' && isValide) {
                            showRow = true;
                        } else if (filterValue === 'non_valides' && !isValide) {
                            showRow = true;
                        }

                        row.style.display = showRow ? '' : 'none';
                        if (showRow) visibleRows++;
                    });

                    // Afficher ou cacher la ligne "Aucun reçu à afficher"
                    const noResultsRow = recusTable.querySelector('tbody tr td[colspan="5"]');
                    if (noResultsRow) {
                        if (visibleRows === 0) {
                            noResultsRow.parentElement.style.display = '';
                        } else {
                            noResultsRow.parentElement.style.display = 'none';
                        }
                    }
                });

            }

            // Gestion des utilisateurs
            const addUserTrigger = document.getElementById('add-user-trigger');
            const listUsersTrigger = document.getElementById('list-users-trigger');
            const addUserForm = document.getElementById('add-user-form');
            const usersList = document.getElementById('users-list');
            const cancelUserBtn = document.getElementById('cancel-user-btn');

            if (addUserTrigger && listUsersTrigger && addUserForm && usersList) {
                addUserTrigger.addEventListener('click', () => {
                    addUserForm.style.display = 'block';
                    usersList.style.display = 'none';
                    addUserTrigger.classList.add('active-sub-content');
                    listUsersTrigger.classList.remove('active-sub-content');
                    document.getElementById('user-form').reset();
                    document.getElementById('user-form').action = "{{ route('addUser') }}";
                    document.getElementById('form-method').value = 'POST';
                });

                listUsersTrigger.addEventListener('click', () => {
                    addUserForm.style.display = 'none';
                    usersList.style.display = 'block';
                    listUsersTrigger.classList.add('active-sub-content');
                    addUserTrigger.classList.remove('active-sub-content');
                    setupEditButtons();
                });

                if (cancelUserBtn) {
                    cancelUserBtn.addEventListener('click', () => {
                        document.getElementById('user-form').reset();
                        addUserForm.style.display = 'none';
                        addUserTrigger.classList.remove('active-sub-content');
                        document.getElementById('user-form').action = "{{ route('addUser') }}";
                        document.getElementById('form-method').value = 'POST';
                    });
                }
            }



            // Chargement dynamique des appartements
            const userBuildingSelect = document.getElementById('user-building');
            const userApartmentSelect = document.getElementById('appartement');

            if (userBuildingSelect && userApartmentSelect) {
                userBuildingSelect.addEventListener('change', function() {
                    const buildingId = this.value;
                    userApartmentSelect.innerHTML = '<option value="">Chargement...</option>';

                    if (buildingId) {
                        fetch(`/immeuble/appartement/${buildingId}`)
                            .then(response => response.json())
                            .then(data => {
                                userApartmentSelect.innerHTML =
                                    '<option value="">Sélectionner un appartement</option>';
                                data.forEach(appartement => {
                                    const option = document.createElement('option');
                                    option.value = appartement.id;
                                    option.textContent = appartement.num_appartement;
                                    userApartmentSelect.appendChild(option);
                                });
                            })
                            .catch(error => {
                                console.error('Erreur:', error);
                                userApartmentSelect.innerHTML =
                                    '<option value="">Erreur de chargement</option>';
                            });
                    } else {
                        userApartmentSelect.innerHTML =
                            '<option value="">Sélectionner d\'abord un immeuble</option>';
                    }
                });
            }

            // Gestion des boutons Supprimer
            document.querySelectorAll('#users-table .delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm("Êtes-vous sûr de vouloir supprimer cet utilisateur ?")) {
                        const userId = this.dataset.id;
                        const form = document.getElementById('delete-form');
                        form.action = `/utilisateurs/${userId}`;
                        form.submit();
                    }
                });
            });

            // Fonction pour configurer les boutons d'édition
            function setupEditButtons() {
                document.querySelectorAll('#users-table .edit-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const userId = this.dataset.id;
                        const row = this.closest('tr');
                        const username = row.cells[0].textContent.trim();
                        const building = row.cells[1].textContent.trim();
                        const appartement = row.cells[2].textContent.replace('Appt ', '').trim();

                        addUserForm.style.display = 'block';
                        usersList.style.display = 'none';
                        addUserTrigger.classList.remove('active-sub-content');
                        listUsersTrigger.classList.remove('active-sub-content');

                        document.getElementById('user-name').value = username;

                        const buildingSelect = document.getElementById('user-building');
                        for (let i = 0; i < buildingSelect.options.length; i++) {
                            if (buildingSelect.options[i].text.includes(building)) {
                                buildingSelect.value = buildingSelect.options[i].value;
                                break;
                            }
                        }

                        const event = new Event('change');
                        buildingSelect.dispatchEvent(event);

                        setTimeout(() => {
                            const appartSelect = document.getElementById('appartement');
                            for (let i = 0; i < appartSelect.options.length; i++) {
                                if (appartSelect.options[i].text === appartement) {
                                    appartSelect.value = appartSelect.options[i].value;
                                    break;
                                }
                            }
                        }, 500);

                        document.getElementById('user-form').action = `/utilisateurs/${userId}`;
                        document.getElementById('form-method').value = 'PUT';
                    });
                });
            }

            // Initialiser les boutons d'édition au chargement si la section est active
            if (document.getElementById('users-section').classList.contains('active')) {
                setupEditButtons();
            }
        });
        const ImmFormSection = document.getElementById('immeuble-form-section');
        const ImmForm = document.getElementById('immeuble-form');
        const addImmBtn = document.getElementById('add-imm-btn');
        addImmBtn.addEventListener('click', function() {
            ImmFormSection.style.display = 'block';
            document.getElementById('immeuble-form-title').textContent = 'Ajouter un Immeuble';
            ImmForm.reset();
            window.scrollTo({
                top: ImmFormSection.offsetTop - 20,
                behavior: 'smooth'
            });
        });


        // Gestion des clics sur les boutons Modifier/Supprimer
        document.querySelectorAll('#immeubles-table .edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const cells = row.querySelectorAll('td');

                const nom = cells[0].textContent.trim();
                const adresse = cells[1].textContent.trim();

                const immeubleId = this.dataset.id;

                document.getElementById('immeuble-name').value = nom;
                document.getElementById('immeuble-adresse').value = adresse;

                const immeubleForm = document.getElementById('immeuble-form');
                immeubleForm.action = `/immeubles/${immeubleId}`;
                let methodInput = document.querySelector('input[name="_method"][value="PUT"]');
                if (!methodInput) {
                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    immeubleForm.appendChild(methodInput);
                }

                document.getElementById('immeuble-form-section').style.display = 'block';
                window.scrollTo(0, document.getElementById('immeuble-form-section').offsetTop);
            });
        });
    </script>
    <form id="delete-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</body>

</html>

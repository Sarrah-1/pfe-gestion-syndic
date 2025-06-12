<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Administrateur</title>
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
            <h3 id="sidebar-username">Administrateur</h3>
            <p id="sidebar-email">{{ auth()->user()->username}}</p>
        </div>

        <ul class="nav-menu">
            <li class="active" data-section="dashboard">
                <span class="menu-icon">📊</span>
                <span>Tableau de Bord</span>
            </li>
            <li data-section="users">
                <span class="menu-icon">👥</span>
                <span>Gestion Utilisateurs</span>
            </li>
            <li data-section="buildings">
                <span class="menu-icon">🏢</span>
                <span>Gestion Immeubles</span>
            </li>
            <li data-section="financial">
                <span class="menu-icon">💰</span>
                <span>Gestion Financière</span>
            </li>
            
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="content-header">
            <h1 id="content-title">Tableau de Bord Administrateur</h1>
            <button class="logout-btn">Déconnexion</button>
        </div>

        <div class="container">
            <!-- Tableau de Bord -->
            <div class="dashboard-section active" id="dashboard-section">
                <div class="welcome-message">
                    <h2>Bienvenue dans votre espace administrateur</h2>
                    <p>Supervisez l'ensemble du système de gestion des immeubles et des copropriétés.</p>
                </div>

                <div class="data-section">
                    <h2>Statistiques Globales</h2>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Utilisateurs</h3>
                            <div class="value">124</div>
                        </div>
                        <div class="stat-card">
                            <h3>Immeubles</h3>
                            <div class="value">8</div>
                        </div>
                        <div class="stat-card">
                            <h3>Cotisations Mensuelles</h3>
                            <div class="value">24,560</div>
                        </div>
                        
                    </div>
                </div>

                
            </div>

            <!-- Gestion des Utilisateurs -->
            <div class="dashboard-section" id="users-section">
                <button class="add-btn" id="add-user-btn">+ Ajouter un Utilisateur</button>
                <div class="data-section">
                    <h2>Liste des Utilisateurs</h2>
                    <table id="users-table">
                        <thead>
                            <tr>
                                <th>Nom</th>

                                <th>Rôle</th>

                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->role->name ?? 'N/A' }}</td>
                                <td>
                                    <button class="action-btn edit-btn" data-id="{{ $user->id }}">Modifier</button>
                                    <button class="action-btn delete-btn" data-id="{{ $user->id }}">Supprimer</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Formulaire d'ajout/modification d'utilisateur -->
                <div class="data-section" id="user-form-section" style="display: none;">
                    <h2 id="user-form-title">Ajouter un Utilisateur</h2>
                    <form id="user-form" action="{{route('addUser')}}" method="post">
                        @csrf

                        <input type="hidden" name="_method" id="form-method" value="POST">

                        <div class="form-group">
                            <label for="user-name">Nom complet</label>
                            <input type="text" id="user-name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="user-role">Rôle</label>
                            <select id="user-role" name="role" required>
                                <option value="">Sélectionner un rôle</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" id="building-group" style="display: none;">
                            <label for="user-building">Immeuble</label>
                            <select id="user-building" name="building">
                                <option value="">Tous les immeubles</option>
                                @foreach($immeubles as $immeuble)
                                <option value="{{ $immeuble->id }}">{{ $immeuble->nom }} ({{ $immeuble->adresse }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" id="appartement-group" style="display:none;">
                            <label for="appartement">Appartement</label>
                            <select id="appartement" name="appart">
                                <option value="">Sélectionner un appartement</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="action-btn" id="cancel-user-btn">Annuler</button>
                            <button type="submit" class="action-btn edit-btn">Enregistrer</button>
                        </div>
                    </form>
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
                            @foreach($immeubles as $immeuble)
                            <tr>
                                <td>{{ $immeuble->name }}</td>
                                <td>{{ $immeuble->adresse ?? 'N/A' }}</td>
                                <td>
                                    <button class="action-btn edit-btn" data-id="{{ $immeuble->id }}">Modifier</button>
                                    <button class="action-btn delete-btn" data-id="{{ $immeuble->id }}">Supprimer</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="data-section">
                    <div id="immeuble-form-section" style="display: none; margin-top: 20px;">
                        <h3 id="immeuble-form-title">Ajouter un Immeuble</h3>
                        <form id="immeuble-form" method="post" action="{{route('immeuble.create')}}">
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

            <!-- Gestion Financière -->
            <div class="dashboard-section" id="financial-section">
                <div class="data-section">
                    <h2>Gestion Financière</h2>
                    <p>Section en cours de développement...</p>
                </div>
            </div>

           
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentUserId = null;
            // Gestion de la navigation
            document.querySelectorAll('.nav-menu li').forEach(item => {
                if (item.dataset.section) {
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
                            'users': 'Gestion Utilisateurs',
                            'buildings': 'Gestion Immeubles',
                            'financial': 'Gestion Financière',
                        };
                        document.getElementById('content-title').textContent =
                            sectionNames[this.dataset.section] + ' - Administrateur';
                    });
                }
            });

            // Gestion des utilisateurs
            const addUserBtn = document.getElementById('add-user-btn');
            const addImmBtn = document.getElementById('add-imm-btn');
            const userFormSection = document.getElementById('user-form-section');
            const cancelUserBtn = document.getElementById('cancel-user-btn');

            addUserBtn.addEventListener('click', function() {
                userFormSection.style.display = 'block';
                document.getElementById('user-form-title').textContent = 'Ajouter un Utilisateur';
                document.getElementById('user-form').reset();
                window.scrollTo(0, document.getElementById('user-form-section').offsetTop);
            });



            cancelUserBtn.addEventListener('click', function() {
                userFormSection.style.display = 'none';
            });

            const ImmFormSection = document.getElementById('immeuble-form-section');
            const ImmForm = document.getElementById('immeuble-form');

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
        document.querySelectorAll('#users-table .edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const cells = row.querySelectorAll('td');

        const username = cells[0].textContent.trim();
        const roleName = cells[1].textContent.trim();

        currentUserId = this.dataset.id;

        document.getElementById('user-name').value = username;

        const roleSelect = document.getElementById('user-role');
        for(let option of roleSelect.options){
            if(option.text === roleName){
                roleSelect.value = option.value;
                break;
            }
        }

        document.getElementById('user-form-title').textContent = 'Modifier Utilisateur';
        document.getElementById('user-form').action = `/utilisateurs/${currentUserId}`;
        document.getElementById('form-method').value = 'PUT'; 

        document.getElementById('user-form-section').style.display = 'block';
        window.scrollTo(0, document.getElementById('user-form-section').offsetTop);
    });
});
addUserBtn.addEventListener('click', function() {
    currentUserId = null;
    userFormSection.style.display = 'block';
    document.getElementById('user-form-title').textContent = 'Ajouter un Utilisateur';
    document.getElementById('user-form').reset();
    document.getElementById('user-form').action = "{{ route('addUser') }}";
    document.getElementById('form-method').value = 'POST';
    window.scrollTo(0, document.getElementById('user-form-section').offsetTop);
});


            document.querySelectorAll('#users-table .delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm("Êtes-vous sûr de vouloir supprimer cet utilisateur ?")) {
            const userId = this.dataset.id;
            const form = document.getElementById('delete-form');
            form.action = `/utilisateurs/${userId}`; // adapte ce chemin selon ta route
            form.submit();
        }
    });
});


            // Soumission du formulaire utilisateur
            // document.getElementById('user-form').addEventListener('submit', function(e) {
            //     e.preventDefault();
            //     alert('Utilisateur enregistré avec succès !');
            //     userFormSection.style.display = 'none';
            // });

            // Déconnexion
            document.querySelector('.logout-btn').addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm("Déconnecter votre session ?")) {
                    document.getElementById('logout-form').submit();
                }
            });
        });

        document.getElementById('user-role').addEventListener('change', function() {
            const role = this.value;
            console.log(role);

            const buildingGroup = document.getElementById('building-group');

            if (role == 3) {
                buildingGroup.style.display = 'block';
            } else {
                buildingGroup.style.display = 'none';
            }
        });

        const immeubleSelect = document.getElementById('user-building');
        const appartementSelect = document.getElementById('appartement');
        const appartementGroup = document.getElementById('appartement-group');
        let appartementData = [];

        immeubleSelect.addEventListener('change', function() {
            const immeubleId = this.value;

            if (!immeubleId) {
                appartementSelect.innerHTML = '<option value="">Sélectionner un appartement</option>';
                appartementGroup.style.display = 'none';
                return;
            }

            fetch(`/immeuble/available/${immeubleId}`)
                .then(response => response.json())
                .then(data => {
                    appartementData = data;
                    appartementGroup.style.display = 'block';

                    appartementSelect.innerHTML = '<option value="">Sélectionner un appartement</option>';
                    data.forEach(app => {
                        appartementSelect.innerHTML += `<option value="${app.id}">Appartement ${app.num_appartement || app.id}</option>`;
                    });
                });
        });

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
        if(!methodInput){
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

document.querySelectorAll('#immeubles-table .delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm("Êtes-vous sûr de vouloir supprimer cet immeuble ?")) {
            const immeubleId = this.dataset.id;
            const form = document.getElementById('delete-form');
            form.action = `/immeubles/${immeubleId}`; 
            form.submit();
        }
    });
});
    </script>
    <form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>
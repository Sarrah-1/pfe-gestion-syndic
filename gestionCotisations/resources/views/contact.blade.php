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
            display: flex;
            flex-direction: column; /* To allow for footer */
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

        /* Styling for the new footer section in the sidebar */
        .sidebar-footer {
            margin-top: auto; /* Pushes this to the bottom */
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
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

        .menu-item .menu-icon { /* Adjusted to not conflict with nav-menu icon if it's different */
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

        /* Table and Filter Styles */
        .syndic-table {
            width: 100%;
            border-collapse: collapse;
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
            background-color: #e9ecef;
            border-radius: 6px;
            transition: opacity 0.4s ease, max-height 0.4s ease-out, margin-top 0.4s ease, padding 0.3s ease;
            overflow: hidden;
            opacity: 0;
            max-height: 0;
            margin-top: 0;
            border: 1px solid #dee2e6;
        }

        #filter-recus {
            padding: 8px 10px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            min-width: 220px;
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
            border-collapse: collapse;
        }

        #recus-filter-container.visible {
            opacity: 1;
            max-height: 100px;
            margin-top: 20px;
            padding: 10px 15px;
        }
        #recus-table.visible {
            opacity: 1;
            max-height: 1500px;
            margin-top: 20px;
        }

        /* =================================== */
        /* ======== MODAL STYLES ============= */
        /* =================================== */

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
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 550px;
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
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div>
            <div class="user-profile">
                <div class="avatar">👤</div>
                <h3 id="sidebar-username">Syndic</h3>
                <p id="sidebar-email">syndic@immeuble.com</p>
            </div>

            <ul class="nav-menu">
                <li class="active" data-section="dashboard">
                    <span class="menu-icon">📊</span>
                    <span>Tableau de Bord</span>
                </li>
                <li data-section="situation">
                    <span class="menu-icon">👥</span>
                    <span>Gestion des Opérateurs</span>
                </li>
                <li data-section="bordereaux">
                    <span class="menu-icon">🏦</span>
                    <span>Bordereaux de Versement</span>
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

        <div class="sidebar-footer">
             <div class="nav-menu">
                <li id="contact-support-btn">
                    <span class="menu-icon">✉</span>
                    <span>Contact Support</span>
                </li>
            </div>
        </div>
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
                        <div class="stat-card">
                            <h3>Total Cotisations</h3>
                            <div class="value">€245,600</div>
                        </div>
                        <div class="stat-card">
                            <h3>Total Dépenses</h3>
                            <div class="value">€187,500</div>
                        </div>
                        <div class="stat-card">
                            <h3>Solde Global</h3>
                            <div class="value">€58,100</div>
                        </div>
                        <div class="stat-card">
                            <h3>Taux de Recouvrement</h3>
                            <div class="value">92%</div>
                        </div>
                    </div>

                    <div class="menu-item" onclick="alert('Voir le détail de la synthèse financière')">
                        <div class="menu-icon">📊</div>
                        <div class="menu-text">Voir le rapport complet</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" id="situation-section">
                <div class="submenu">
                    <h2>Gestion des Opérateurs</h2>

                    <div class="menu-item" onclick="alert('Gestion des opérateurs')">
                        <div class="menu-icon">👤</div>
                        <div class="menu-text">Liste des opérateurs</div>
                    </div>

                    <div class="menu-item" onclick="alert('Ajouter un opérateur')">
                        <div class="menu-icon">➕</div>
                        <div class="menu-text">Ajouter un opérateur</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" id="bordereaux-section">
                <div class="submenu">
                    <h2>Bordereaux de Versement</h2>

                    <div class="menu-item" onclick="alert('Valider les bordereaux')">
                        <div class="menu-icon">✅</div>
                        <div class="menu-text">Valider les bordereaux</div>
                    </div>

                    <div class="menu-item" onclick="alert('Versements bancaires')">
                        <div class="menu-icon">🏦</div>
                        <div class="menu-text">Versements bancaires</div>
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

                    <div class="menu-item" onclick="alert('Vérifier les historiques')">
                        <div class="menu-icon">🕵</div>
                        <div class="menu-text">Vérifier les historiques</div>
                    </div>
                </div>

                <div id="recus-filter-container">
                    <label for="filter-recus" style="margin-right: 10px; font-weight: 500;">Filtrer par statut:</label>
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
                        @if(isset($recus) && count($recus) > 0)
                            @foreach($recus as $recu)
                            <tr data-valider="{{ $recu->valider ? 'true' : 'false' }}">
                                <td>{{ $recu->id }}</td>
                                <td>{{ $recu->versement->coproprietaire->username }}</td>
                                <td>{{ $recu->created_at->format('d/m/Y') }}</td>
                                <td>{{ $recu->versement->montant }} €</td>
                                <td>{{ $recu->valider ? 'Oui' : 'Non' }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">Aucun reçu à afficher.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section" id="etats-section">
                <div class="submenu">
                    <h2>Consultation des États</h2>

                    <div class="menu-item" onclick="alert('État journalier')">
                        <div class="menu-icon">📅</div>
                        <div class="menu-text">État journalier</div>
                    </div>

                    <div class="menu-item" onclick="alert('État mensuel')">
                        <div class="menu-icon">📆</div>
                        <div class="menu-text">État mensuel</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div id="contact-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <button id="modal-close-btn" class="modal-close">&times;</button>
            <form id="contact-form">
                @csrf
                <h2>Contact Support</h2>
                <p>Have a question or need help? Send us a message below.</p>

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
                    <textarea id="contact-message" name="message" rows="5" required></textarea>
                </div>

                <div id="form-feedback" style="display: none;"></div>

                <button type="submit" id="contact-submit-btn" class="btn-submit">
                    <span class="btn-text">Send Message</span>
                    <span class="btn-loader" style="display: none;">Sending...</span>
                </button>
            </form>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de la navigation
            document.querySelectorAll('.nav-menu li').forEach(item => {
                if(item.dataset.section) {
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
                            'situation': 'Gestion des Opérateurs',
                            'bordereaux': 'Bordereaux de Versement',
                            'payments': 'Validation des Paiements',
                            'etats': 'Consultation des États'
                        };
                        const contentTitleElement = document.getElementById('content-title');
                        if (contentTitleElement) {
                            contentTitleElement.textContent = sectionNames[this.dataset.section] || 'Section';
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

            // Récupération des infos utilisateur
            const sidebarUsername = document.getElementById('sidebar-username');
            const sidebarEmail = document.getElementById('sidebar-email');
            if (sidebarUsername) {
                sidebarUsername.textContent = sessionStorage.getItem('username') || 'Syndic';
            }
            if (sidebarEmail) {
                sidebarEmail.textContent = sessionStorage.getItem('email') || 'syndic@immeuble.com';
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

                    rows.forEach(row => {
                        if (!row.hasAttribute('data-valider')) return;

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
                    });
                });
            }

            // ===================================
            // ===== CONTACT MODAL SCRIPT ========
            // ===================================
            const contactBtn = document.getElementById('contact-support-btn');
            const contactModal = document.getElementById('contact-modal');
            const closeModalBtn = document.getElementById('modal-close-btn');
            const contactForm = document.getElementById('contact-form');
            const feedbackDiv = document.getElementById('form-feedback');
            const submitBtn = document.getElementById('contact-submit-btn');

            if (contactBtn && contactModal && closeModalBtn && contactForm) {
                // Open Modal
                contactBtn.addEventListener('click', () => {
                    contactModal.style.display = 'flex';
                    setTimeout(() => contactModal.classList.add('visible'), 10);
                });

                // Close Modal
                const closeModal = () => {
                    contactModal.classList.remove('visible');
                    setTimeout(() => {
                        contactModal.style.display = 'none';
                        feedbackDiv.style.display = 'none'; // Hide feedback on close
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
                    const btnLoader = submitBtn.querySelector('.btn-loader');

                    // Show loader and disable button
                    submitBtn.disabled = true;
                    btnText.style.display = 'none';
                    btnLoader.style.display = 'inline';
                    feedbackDiv.style.display = 'none';

                    fetch("", {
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
                        // Display validation errors or a generic message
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
                        // Restore button
                        submitBtn.disabled = false;
                        btnText.style.display = 'inline';
                        btnLoader.style.display = 'none';
                    });
                });
            }
        });
    </script>
</body>
</html>
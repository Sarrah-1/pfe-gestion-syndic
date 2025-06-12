<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarocSyndic - Gestion Professionnelle des Copropriétés</title>
    <meta name="description" content="Solution complète de gestion des cotisations pour syndics et copropriétés au Maroc">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #f8f9fa;
            --dark: #333;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }
        
        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logo i {
            color: var(--secondary);
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .nav-links a {
            color: var(--dark);
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
        }
        
        .nav-links a:hover {
            color: var(--secondary);
        }
        
        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: var(--secondary);
            transition: var(--transition);
        }
        
        .nav-links a:hover:after {
            width: 100%;
        }
        
        .btn {
            display: inline-block;
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
        }
        
        .btn-primary {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .btn-outline {
            border: 2px solid var(--secondary);
            color: var(--secondary);
            background: transparent;
        }
        
        .btn-outline:hover {
            background: var(--secondary);
            color: white;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 6rem 5% 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        /* Sections */
        .section {
            padding: 5rem 5%;
        }
        
        .section-light {
            background-color: var(--light);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2rem;
            color: var(--primary);
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--secondary);
            margin: 1rem auto 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .card-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 1.5rem;
        }
        
        .card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .card ul {
            text-align: left;
            padding-left: 20px;
            list-style-type: none;
        }
        
        .card li {
            margin-bottom: 0.5rem;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .card li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-weight: bold;
        }
        
        /* CTA Section */
        .cta-section {
            background: var(--primary);
            color: white;
            text-align: center;
            padding: 4rem 5%;
        }
        
        .cta-section h2 {
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }
        
        /* Footer */
        footer {
            background: #f8f9fa;
            color: var(--primary);
            padding: 3rem 5%;
            text-align: center;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin: 1.5rem 0;
        }
        
        .footer-links a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--secondary);
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .social-links a {
            color: var(--primary);
            font-size: 1.5rem;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            color: var(--secondary);
            transform: translateY(-3px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }
            
            .nav-links {
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
            }
            
            .nav-links a {
                display: block;
                width: 100%;
                text-align: center;
                padding: 0.5rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .section {
                padding: 3rem 5%;
            }
        }
        .cta-simplify {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            text-align: center;
            padding: 5rem 5%;
            position: relative;
            overflow: hidden;
        }
        
        .cta-simplify h2 {
            font-size: 2.2rem;
            margin-bottom: 2rem;
        }
        
        .cta-simplify .btn {
            font-size: 1.1rem;
            padding: 0.8rem 2.5rem;
        }
        
        @media (max-width: 768px) {
            .cta-simplify h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-building"></i>
            <span>MarocSyndic</span>
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}">Accueil</a>
            <a href="#about">À propos</a>
            <a href="#features">Fonctionnalités</a>
            <a href="#services">Services</a>
            <a href="{{ url('/login') }}" class="btn btn-primary">Connexion</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Solution digitale pour la gestion de votre copropriété</h1>
            <p>Optimisez le recouvrement des cotisations et simplifiez la gestion financière de votre syndic</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Démarrer maintenant</a>
        </div>
    </section>

    <!-- À propos -->
    <section id="about" class="section section-light">
        <div class="container">
            <h2 class="section-title">QUI SOMMES-NOUS ?</h2>
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <p>
                    MarocSyndic est une plateforme spécialisée dans la gestion digitale des copropriétés au Maroc. 
                    Forts de notre expérience depuis 2020, nous accompagnons les syndics et régisseurs dans leur 
                    transformation numérique.
                </p>
                <p>
                    Notre équipe combine expertise technique et connaissance métier pour vous proposer des solutions 
                    adaptées aux spécificités du marché marocain.
                </p>
            </div>
        </div>
    </section>

    <!-- Que Faisons-Nous -->
    <section id="services" class="section">
        <div class="container">
            <h2 class="section-title">NOS SOLUTIONS CLÉS</h2>
            <div class="card-grid">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>GESTION DES COTISATIONS</h3>
                    <ul>
                        <li>Recouvrement et suivi des paiements</li>
                        <li>Édition automatique des reçus</li>
                        <li>Tableaux de bord analytiques</li>
                        <li>Calcul automatique des pénalités</li>
                    </ul>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3>DOCUMENTS PROFESSIONNELS</h3>
                    <ul>
                        <li>Bordereaux de versement</li>
                        <li>Validation à double signature</li>
                        <li>Historique complet des opérations</li>
                        <li>Export vers Excel/PDF</li>
                    </ul>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>PORTAL SYNDIC</h3>
                    <ul>
                        <li>Gestion des droits différenciés</li>
                        <li>Espace copropriétaire sécurisé</li>
                        <li>Alertes et notifications</li>
                        <li>Communication centralisée</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

   <!-- Fonctionnalités -->
    <section id="features" class="section section-light">
        <div class="container">
            <h2 class="section-title">POURQUOI CHOISIR MAROCSYNDIC ?</h2>
            <div class="card-grid">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>GAIN DE TEMPS</h3>
                    <p>Automatisation des tâches répétitives et réduction du temps de gestion jusqu'à 70%</p>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>SÉCURITÉ</h3>
                    <p>Données chiffrées et sauvegardées quotidiennement avec accès sécurisé</p>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>ACCESSIBILITÉ</h3>
                    <p>Disponible sur tous les appareils, synchronisation en temps réel</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Appel à l'action -->
    <section class="cta-simplify">
        <div class="container">
            <h2>Prêt à simplifier votre gestion ?</h2>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à mon espace</a>
        </div>
    </section>

    <!-- Pied de page -->
    <footer>
        <div class="footer-content">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p style="margin-top: 1rem; font-size: 0.9rem;">
                <i class="fas fa-envelope"></i> saraouaday@gmail.com |
                <i class="fas fa-phone"></i> +212 6 12 34 56 78
            </p>
        </div>
    </footer>

    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Scroll shadow
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });
    </script>
</body>
</html>

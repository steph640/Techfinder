<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFinder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .hero-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 60px 0;
            border-bottom: 1px solid #dee2e6;
        }
        footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 1.5rem 0;
            margin-top: auto;
        }
        /* Effet visuel pour le lien actif */
        .nav-link.active {
            font-weight: bold;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
        }
        .nav-link i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-tools me-2"></i>
                TechFinder
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            <i class="bi bi-house-door"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('web/utilisateurs*') ? 'active' : '' }}" href="/web/utilisateurs">
                            <i class="bi bi-people"></i> Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('web/competences*') ? 'active' : '' }}" href="/web/competences">
                            <i class="bi bi-award"></i> Compétences
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('web/interventions*') ? 'active' : '' }}" href="/web/interventions">
                            <i class="bi bi-calendar-check"></i> Interventions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('web/usercompetences*') ? 'active' : '' }}" href="/web/usercompetences">
                            <i class="bi bi-person-gear"></i> UserCompetences
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#connexion">
                            <i class="bi bi-box-arrow-in-right"></i> Connexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @if(request()->is('/'))
    <header class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <h1 class="display-5 fw-bold text-dark">Trouvez l'expert qu'il vous faut</h1>
                <p class="lead mb-4">La plateforme de mise en relation entre clients et techniciens qualifiés.</p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <button type="button" class="btn btn-primary btn-lg px-4 gap-3">
                        Trouver un technicien
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4">
                        En savoir plus
                    </button>
                </div>
            </div>
        </div>
    </header>
    @endif

    @yield('main')

    <footer>
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 TechFinder - Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFinder - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
        .hero-section { background: #f8f9fa; padding: 60px 0; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">TechFinder</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Compétences</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Interventions</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Utilisateurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">UserCompetences</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">À propos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section border-bottom">
        <div class="container text-center">
            <h1 class="display-4 fw-bold text-primary">Bienvenue sur TechFinder</h1>
            <p class="lead text-muted">La solution intelligente pour connecter l'expertise technique et les besoins des clients.</p>
        </div>
    </header>

    <main class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="mb-4">À propos de TechFinder</h2>
                    <p class="fs-5 text-secondary">
                        <strong>TechFinder</strong> est une plateforme innovante conçue pour simplifier la mise en relation entre les clients et les techniciens qualifiés.
                        Grâce à un système basé sur les compétences spécifiques, nous permettons aux clients de trouver l'expert idéal pour chaque intervention.
                        Que ce soit pour du support informatique, de la maintenance réseau ou du développement spécifique, TechFinder analyse les profils pour garantir une adéquation parfaite entre le besoin et le savoir-faire.
                    </p>
                    <a href="#" class="btn btn-primary btn-lg mt-3">Trouver un technicien</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 TechFinder - Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

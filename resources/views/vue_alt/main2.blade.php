<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>TechFinder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Boutons de navbar */
        .nav-btn {
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 999px;
            padding: .5rem .9rem;
            margin: .15rem .25rem;
            color: rgba(255, 255, 255, .85) !important;
            background: transparent;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
            white-space: nowrap;
            font-weight: 500;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, .12);
            border-color: rgba(255, 255, 255, .25);
            color: #fff !important;
        }

        /* Élément actif comme un bouton sélectionné */
        .nav-btn.active {
            background: #0d6efd;
            /* Bootstrap primary */
            border-color: #0d6efd;
            color: #fff !important;
            box-shadow: 0 .5rem 1rem rgba(13, 110, 253, .25);
        }
    </style>
</head>

<body class="bg-light">

    <!-- NAVBAR (Boutons) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">TechFinder</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTechFinder"
                aria-controls="navbarTechFinder" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarTechFinder">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">Acceuil</a></li>
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">Users</a></li>
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">Compétences</a></li>
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">interventions</a></li>
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">utilisateurs</a></li>
                    <li class="nav-item"><a class="nav-link nav-btn" href="#">UserCompetences</a></li>
                    <li class="nav-item">
                        <!-- Page courante -->
                        <a class="nav-link nav-btn active" href="#">à-propos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold">TechFinder</h1>
                    <p class="text-muted mb-0">
                        Mettre en relation des <span class="fw-semibold">clients</span> et des <span
                            class="fw-semibold">techniciens</span> selon leurs compétences.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="p-3 bg-dark text-white rounded-3">
                        <div class="fw-semibold">Objectif</div>
                        <div class="small opacity-75">Trouver le bon pro, rapidement.</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="p-4 bg-white rounded-4 shadow-sm border">
                        <h2 class="h4 fw-bold mb-3">À propos de TechFinder</h2>
                        <p class="text-muted">
                            TechFinder est une plateforme pensée pour simplifier la recherche d’un technicien fiable.
                            Grâce à une organisation par compétences, le système aide à identifier les professionnels
                            les mieux adaptés aux besoins d’un client.
                        </p>
                        <p class="text-muted">
                            L’idée est simple : chaque utilisateur peut être associé à des compétences,
                            puis chaque intervention peut être orientée vers des techniciens dont le profil correspond.
                            Résultat : moins de temps perdu, plus de précision, et des mises en relation plus efficaces.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border">
                        <h3 class="h6 fw-bold mb-3">Fonctionnalités clés</h3>
                        <ul class="list-unstyled text-muted mb-0">
                            <li class="mb-2"><span class="fw-semibold text-dark">•</span> Gestion des utilisateurs</li>
                            <li class="mb-2"><span class="fw-semibold text-dark">•</span> Catalogue de compétences</li>
                            <li class="mb-2"><span class="fw-semibold text-dark">•</span> Lien techniciens ↔ compétences
                            </li>
                            <li class="mb-2"><span class="fw-semibold text-dark">•</span> Interventions et mise en
                                relation</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 TechFinder - Tous droits réservés.</p>
            <small class="text-muted">Conçu pour l'excellence technique.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

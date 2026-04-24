<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TechFinder</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* ===== Palette cohérente TechFinder (moderne + énergique) ===== */
    :root{
      --bg: #0b1220;           /* fond global sombre */
      --surface: rgba(255,255,255,.06);
      --surface-2: rgba(255,255,255,.09);
      --border: rgba(255,255,255,.14);

      --accent1:#7c3aed;      /* violet */
      --accent2:#22c55e;      /* vert */
      --accent3:#0ea5e9;      /* cyan */

      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.7);
      --shadow: 0 18px 60px rgba(0,0,0,.35);

      --card-radius: 18px;
    }

    body{
      background: radial-gradient(1200px 600px at 20% -10%, rgba(124,58,237,.35), transparent 55%),
                  radial-gradient(900px 520px at 95% 15%, rgba(14,165,233,.30), transparent 55%),
                  radial-gradient(900px 520px at 60% 110%, rgba(34,197,94,.18), transparent 55%),
                  var(--bg);
      color: var(--text);
    }

    /* ===== Navbar ===== */
    .navbar-techfinder{
      background: linear-gradient(90deg, rgba(124,58,237,.95), rgba(14,165,233,.95)) !important;
      box-shadow: 0 10px 35px rgba(0,0,0,.25);
      backdrop-filter: blur(8px);
    }

    .nav-btn{
      border-radius: 999px;
      padding: .5rem .95rem;
      margin: .15rem .25rem;
      color: rgba(255,255,255,.92) !important;
      border: 1px solid rgba(255,255,255,.22);
      background: rgba(255,255,255,.08);
      box-shadow: 0 .25rem .6rem rgba(0,0,0,.15);
      transition: transform .12s ease, background-color .15s ease, border-color .15s ease, box-shadow .15s ease;
      white-space: nowrap;
      font-weight: 650;
    }

    .nav-btn:hover{
      transform: translateY(-1px);
      border-color: rgba(255,255,255,.35);
      background: rgba(255,255,255,.14);
      box-shadow: 0 .35rem 1rem rgba(0,0,0,.22);
    }

    .nav-btn.active{
      border-color: rgba(255,255,255,.35);
      background: linear-gradient(90deg, var(--accent1), var(--accent2)) !important;
      box-shadow: 0 .5rem 1.2rem rgba(34,197,94,.25);
    }

    /* ===== Header ===== */
    .tech-header{
      border-bottom: 1px solid var(--border);
      background: linear-gradient(180deg, rgba(255,255,255,.04), transparent);
    }

    .badge-accent{
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      padding: .45rem .75rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(255,255,255,.07);
      color: var(--muted);
      font-weight: 650;
    }

    .badge-accent .dot{
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      box-shadow: 0 0 0 4px rgba(124,58,237,.15);
    }

    .title-gradient{
      background: linear-gradient(90deg, rgba(255,255,255,.98), rgba(255,255,255,.78), rgba(255,255,255,.98));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .glass{
      border: 1px solid var(--border);
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.035));
      border-radius: var(--card-radius);
      box-shadow: var(--shadow);
    }

    /* ===== Cartes / Sections ===== */
    .text-muted-tech{ color: var(--muted) !important; }

    .card-tech{
      border: 1px solid var(--border);
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
      border-radius: var(--card-radius);
      box-shadow: 0 14px 40px rgba(0,0,0,.28);
    }

    .card-tech .card-title-tech{
      letter-spacing: .2px;
      font-weight: 800;
      background: linear-gradient(90deg, var(--accent3), rgba(255,255,255,.95));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .feature-list li{
      color: var(--muted);
      margin-bottom: .6rem;
      display: flex;
      gap: .6rem;
      align-items: flex-start;
    }

    .check{
      width: 22px;
      height: 22px;
      border-radius: 7px;
      background: linear-gradient(135deg, rgba(124,58,237,.95), rgba(34,197,94,.95));
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      margin-top: .05rem;
      box-shadow: 0 10px 25px rgba(124,58,237,.25);
    }

    /* ===== Footer ===== */
    footer{
      border-top: 1px solid var(--border);
      background: rgba(0,0,0,.12);
    }
  </style>
</head>

<body>

  <!-- NAVBAR (boutons + couleurs) -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-techfinder">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        TechFinder
      </a>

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
            <a class="nav-link nav-btn active" href="#">à-propos</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HEADER -->
  <header class="tech-header py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <div class="badge-accent mb-3">
            <span class="dot"></span>
            Plateforme de mise en relation par compétences
          </div>

          <h1 class="display-4 fw-bold title-gradient mb-2">TechFinder</h1>
          <p class="text-muted-tech mb-0 lead">
            TechFinder permet de connecter des <span class="fw-bold" style="color: rgba(255,255,255,.95);">clients</span> et des
            <span class="fw-bold" style="color: rgba(255,255,255,.95);">techniciens</span> selon les compétences nécessaires à chaque intervention.
          </p>
        </div>

        <div class="col-lg-4">
          <div class="glass p-4">
            <div class="fw-bold mb-2" style="color: rgba(255,255,255,.95);">Pourquoi TechFinder ?</div>
            <div class="text-muted-tech">
              Parce qu’une bonne mission dépend du bon profil : moins de temps perdu, plus de précision et une coordination plus efficace.
            </div>

            <div class="mt-3 d-flex gap-2 flex-wrap">
              <span class="badge rounded-pill border text-white-50" style="background: rgba(255,255,255,.05);">
                ✅ Pertinence
              </span>
              <span class="badge rounded-pill border text-white-50" style="background: rgba(255,255,255,.05);">
                ⚡ Rapidité
              </span>
              <span class="badge rounded-pill border text-white-50" style="background: rgba(255,255,255,.05);">
                🤝 Mise en relation
              </span>
            </div>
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
          <section class="card-tech p-4 p-md-5">
            <h2 class="card-title-tech h3 mb-3">À propos du projet</h2>

            <p class="text-muted-tech mb-3">
              TechFinder est conçu pour simplifier la recherche d’un technicien fiable. Le principe repose sur une organisation
              claire des <span class="fw-bold" style="color: rgba(255,255,255,.95);">compétences</span> : chaque profil de technicien
              est associé à des compétences spécifiques, et chaque demande client peut être orientée vers les meilleurs correspondants.
            </p>

            <p class="text-muted-tech mb-0">
              L’objectif est d’améliorer l’expérience utilisateur : trouver le bon professionnel plus vite, réduire les erreurs
              de mise en relation et rendre le suivi des interventions plus fluide.
            </p>
          </section>
        </div>

        <div class="col-lg-4">
          <aside class="card-tech p-4">
            <h3 class="card-title-tech h5 mb-3">Fonctionnalités clés</h3>
            <ul class="feature-list list-unstyled mb-0">
              <li>
                <span class="check">✓</span>
                Gestion des utilisateurs (clients & techniciens)
              </li>
              <li>
                <span class="check">✓</span>
                Catalogue et association de compétences
              </li>
              <li>
                <span class="check">✓</span>
                Mise en relation techniciens ↔ compétences
              </li>
              <li>
                <span class="check">✓</span>
                Gestion des interventions et orientation vers le bon profil
              </li>
            </ul>

            <div class="mt-4 p-3 rounded-4" style="background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.12);">
              <div class="fw-bold mb-1" style="color: rgba(255,255,255,.95);">Conseil</div>
              <div class="text-muted-tech small">
                Sur chaque page, il suffit de mettre la classe <span class="fw-bold" style="color: rgba(255,255,255,.95);">active</span> sur le lien correspondant.
              </div>
            </div>
          </aside>
        </div>

      </div>

      <!-- Bloc optionnel (toujours dans main) -->
      <div class="row g-4 mt-1">
        <div class="col-12">
          <div class="glass p-4 p-md-5">
            <div class="row g-4 align-items-center">
              <div class="col-md-7">
                <h3 class="card-title-tech mb-2">Une logique “compétences d’abord”</h3>
                <p class="text-muted-tech mb-0">
                  TechFinder vise à rendre chaque match plus pertinent grâce à une correspondance structurée : vous demandez,
                  le système propose, et vous choisissez le technicien le plus adapté.
                </p>
              </div>
              <div class="col-md-5">
                <div class="d-grid gap-2">
                  <a class="btn btn-light btn-lg" href="#" style="border-radius: 14px; font-weight: 800;">
                    Découvrir les fonctionnalités
                  </a>
                  <a class="btn btn-outline-light btn-lg" href="#" style="border-radius: 14px; font-weight: 800;">
                    Voir la section à-propos
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <!-- FOOTER -->
  <footer class="py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div class="fw-bold" style="color: rgba(255,255,255,.85);">&copy;2026 TechFinder</div>
      <div class="text-muted-tech small text-center text-md-end">
        Plateforme de mise en relation clients & techniciens par compétences.
        Tous droits réservés.
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

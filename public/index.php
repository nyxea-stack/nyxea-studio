<?php
declare(strict_types=1);
session_start();

$appName = 'Nyxéa 3D Studio';
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> - L'Impression 3D Nouvelle Génération</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
    <link href="static/css/style.css" rel="stylesheet">
    <style>
      .hero-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 50%),
                    radial-gradient(circle at bottom left, rgba(139, 92, 246, 0.15), transparent 50%);
      }
      .feature-icon {
        font-size: 2.5rem;
        background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }
      .footer {
        background: rgba(15, 23, 42, 0.95);
        border-top: 1px solid var(--glass-border);
      }
    </style>
  </head>
  <body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
      <div class="container">
        <!-- Logo Textuel Nyxéa -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gradient"><path d="m21 16-9 5-9-5V8l9-5 9 5Z"/><path d="m3.27 6.96 8.73 4.85 8.73-4.85"/><path d="M12 21V11.81"/></svg>
          <?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="#services">Nos Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#matieres">Matériaux</a></li>
            <?php if ($isLoggedIn): ?>
              <li class="nav-item ms-lg-3">
                <a class="btn btn-outline-primary rounded-pill px-4" href="/profile.php">Mon Compte</a>
              </li>
            <?php else: ?>
              <li class="nav-item ms-lg-3">
                <a class="nav-link" href="/login.php">Se connecter</a>
              </li>
              <li class="nav-item ms-lg-2">
                <a class="btn btn-primary rounded-pill px-4" href="/register.php">Créer un compte</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center pt-5 mt-5">
      <div class="container">
        <h1 class="display-3 fw-bold mb-4">Donnez vie à vos idées avec <br><span class="text-gradient">Nyxéa Studio</span></h1>
        <p class="lead text-muted mb-5 mx-auto" style="max-width: 600px;">
          Plateforme de production 3D professionnelle. Obtenez une estimation instantanée
          basée sur le volume de votre modèle et lancez la production en un clic.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="<?= $isLoggedIn ? '/submit_project.php' : '/register.php' ?>" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">Lancer une impression 3D</a>
          <a href="#services" class="btn btn-outline-primary btn-lg rounded-pill px-5">Découvrir</a>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="services" class="py-5">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Une technologie à la pointe</h2>
          <p class="text-muted">Conçu pour les professionnels et les créateurs exigeants.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
              <div class="feature-icon mb-3">⚡</div>
              <h4>Devis Instantané</h4>
              <p class="text-muted">Uploadez votre fichier STL ou OBJ. Notre algorithme calcule immédiatement le coût et le temps de production avec précision.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
              <div class="feature-icon mb-3">🔍</div>
              <h4>Suivi temps réel</h4>
              <p class="text-muted">Un tableau de bord intuitif pour suivre l'avancement de vos pièces, de l'attente à la sortie d'imprimante.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
              <div class="feature-icon mb-3">💎</div>
              <h4>Qualité Industrielle</h4>
              <p class="text-muted">Nous utilisons des matériaux de haute qualité (PLA+, PETG renforcé, ABS) pour garantir la solidité de vos prototypes.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to action -->
    <section class="py-5 bg-panel my-5">
      <div class="container text-center">
        <h3 class="fw-bold mb-4">Prêt à prototyper l'avenir ?</h3>
        <a href="<?= $isLoggedIn ? '/submit_project.php' : '/register.php' ?>" class="btn btn-primary btn-lg rounded-pill px-5">Tester le moteur 3D maintenant</a>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-5 mt-auto">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-4 mb-md-0">
            <h5 class="fw-bold text-gradient mb-3">Nyxéa Studio</h5>
            <p class="text-muted small">
              L'excellence de la fabrication additive à votre portée. Plateforme conçue pour l'innovation et la rapidité.
            </p>
          </div>
          <div class="col-md-2 offset-md-2 mb-4 mb-md-0">
            <h6 class="fw-bold mb-3">Liens Utiles</h6>
            <ul class="list-unstyled text-muted small">
              <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-white">Comment ça marche</a></li>
              <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-white">Nos Matériaux</a></li>
              <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-white">Tarifs</a></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h6 class="fw-bold mb-3">Légal</h6>
            <ul class="list-unstyled text-muted small">
              <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-white">Conditions Générales (CGV)</a></li>
              <li class="mb-2"><a href="#" class="text-muted text-decoration-none hover-white">Politique de Confidentialité</a></li>
            </ul>
            <p class="text-muted small mt-4">&copy; <?= date('Y') ?> Nyxéa Studio. Projet d'Examen.</p>
          </div>
        </div>
      </div>
    </footer>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

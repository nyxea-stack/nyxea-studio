<?php
declare(strict_types=1);

session_start();

// Nom de l’application (modifiable plus tard si tu veux changer de branding)
$appName = 'Nyxéa 3D Studio';
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="/index.php"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <?php if ($isLoggedIn): ?>
              <li class="nav-item">
                <a class="nav-link" href="/logout.php">Se déconnecter</a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="nav-link" href="/login.php">Connexion</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/register.php">Créer un compte</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <div class="container-fluid py-5">
          <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="col-md-8 fs-5">
            Nouvelle base propre pour la plateforme d’impression 3D.
            On va construire ici l’authentification, la gestion de projets, les uploads de fichiers 3D et, plus tard, l’IA.
          </p>
          <?php if ($isLoggedIn): ?>
            <p class="text-success mb-3">
              Vous êtes connecté·e.
            </p>
            <a href="/submit_project.php" class="btn btn-primary btn-lg">Soumettre un projet 3D</a>

          <?php else: ?>
            <p class="text-muted mb-0">
              Pour commencer, créez un compte ou connectez-vous.
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

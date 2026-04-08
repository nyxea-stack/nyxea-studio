<?php
declare(strict_types=1);

session_start();

use App\Model\Project;
use App\Model\Material;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Model/Project.php';
require __DIR__ . '/../src/Model/Material.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$projects = Project::findByUserId((int) $_SESSION['user_id']);

function getStatusBadge(string $status): string
{
    return match ($status) {
        'draft' => '<span class="badge bg-secondary">Brouillon</span>',
        'pending' => '<span class="badge bg-warning text-dark">En attente</span>',
        'in_progress' => '<span class="badge bg-primary">En impression</span>',
        'done' => '<span class="badge bg-success">Terminé</span>',
        'cancelled' => '<span class="badge bg-danger">Annulé</span>',
        default => '<span class="badge bg-secondary">Inconnu</span>',
    };
}

$appName = 'Nyxéa 3D Studio';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> - Mon Tableau de Bord</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
    <link href="static/css/style.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="/index.php"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/dashboard.php">Mon Tableau de bord</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/profile.php">Mon Compte</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/logout.php">Se déconnecter</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mes Projets 3D</h1>
        <a href="/submit_project.php" class="btn btn-primary shadow-sm">
          + Nouveau Projet
        </a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if (empty($projects)): ?>
            <div class="p-5 text-center text-muted">
              <p class="mb-0">Vous n'avez pas encore soumis de projet.</p>
              <a href="/submit_project.php" class="btn btn-outline-primary mt-3">Lancer ma première impression</a>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Nom du Projet</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Estimations</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($projects as $project): ?>
                    <tr>
                      <td class="fw-bold">
                        <?= htmlspecialchars($project->title, ENT_QUOTES, 'UTF-8') ?>
                      </td>
                      <td>
                        <span class="text-muted small text-uppercase">
                          <?= htmlspecialchars($project->sourceType, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                      </td>
                      <td>
                        <?= getStatusBadge($project->status) ?>
                      </td>
                      <td>
                        <?php if ($project->estimatedCost !== null): ?>
                          <span class="fw-bold text-success"><?= number_format($project->estimatedCost, 2, ',', ' ') ?> €</span>
                        <?php else: ?>
                          <span class="text-muted small">En calcul</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="/project_details.php?id=<?= $project->id ?>" class="btn btn-sm btn-outline-secondary">Détails</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

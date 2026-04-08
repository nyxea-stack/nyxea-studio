<?php
declare(strict_types=1);

session_start();

use App\Model\Project;
use App\Model\Material;
use App\Model\File;
use App\Database;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Model/Project.php';
require __DIR__ . '/../src/Model/File.php';
require __DIR__ . '/../src/Model/Material.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$projectId = (int) ($_GET['id'] ?? 0);
if ($projectId <= 0) {
    header('Location: /index.php');
    exit;
}

$pdo = Database::getConnection();
$stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id');
$stmt->execute(['id' => $projectId]);
$projectData = $stmt->fetch();

if (!$projectData || (int)$projectData['user_id'] !== (int)$_SESSION['user_id']) {
    echo "Projet introuvable ou accès refusé.";
    exit;
}

$material = Material::findById((int) $projectData['material_id']);
$files = File::findByProjectId($projectId);
$file = $files[0] ?? null;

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
    <title><?= htmlspecialchars($projectData['title'], ENT_QUOTES, 'UTF-8') ?> - Détails</title>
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
            <li class="nav-item"><a class="nav-link" href="/dashboard.php">Mon Tableau de bord</a></li>
            <li class="nav-item"><a class="nav-link" href="/profile.php">Mon Compte</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Se déconnecter</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails de mon projet : <?= htmlspecialchars($projectData['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <a href="/dashboard.php" class="btn btn-outline-secondary">Retour au tableau de bord</a>
      </div>

      <div class="row">
        <div class="col-md-8">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Informations</div>
            <div class="card-body">
              <p><strong>Description :</strong><br> <?= nl2br(htmlspecialchars($projectData['description'] ?? 'Aucune description fournie.', ENT_QUOTES, 'UTF-8')) ?></p>
              <hr>
              <div class="row">
                <div class="col-sm-6">
                  <p class="mb-1 text-muted">Statut actuel</p>
                  <h5><?= getStatusBadge($projectData['status']) ?></h5>
                </div>
                <div class="col-sm-6">
                  <p class="mb-1 text-muted">Matériau</p>
                  <p class="fw-bold mb-0"><?= $material ? htmlspecialchars($material->name . ' (' . $material->color . ')', ENT_QUOTES, 'UTF-8') : 'Inconnu' ?></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Fichier 3D associé</div>
            <div class="card-body">
              <?php if ($file): ?>
                <?php if (strtolower($file->format) === 'stl'): ?>
                    <div id="stl-viewer" style="width: 100%; height: 400px; border-radius: 1rem; overflow: hidden; margin-bottom: 1rem; border: 1px solid var(--glass-border);"></div>
                    <script type="module">
                        import { initStlViewer } from './static/js/stl_viewer.js';
                        initStlViewer('stl-viewer', '/<?= htmlspecialchars($file->path, ENT_QUOTES, 'UTF-8') ?>');
                    </script>
                <?php endif; ?>
                <div class="d-flex align-items-center">
                  <div class="bg-light p-3 rounded me-3 text-center" style="width: 60px;">
                    <strong class="text-secondary"><?= $file->format ?></strong>
                  </div>
                  <div>
                    <h6 class="mb-0"><?= htmlspecialchars($file->originalName, ENT_QUOTES, 'UTF-8') ?></h6>
                    <small class="text-muted"><?= number_format($file->sizeBytes / 1024 / 1024, 2) ?> Mo</small>
                  </div>
                </div>
              <?php else: ?>
                <p class="text-muted mb-0">Aucun fichier trouvé.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm mb-4 border-primary">
            <div class="card-header bg-primary text-white fw-bold">Estimations & Devis</div>
            <div class="card-body bg-light">
              <div class="d-flex justify-content-between mb-2">
                <span>Coût estimé :</span>
                <?php if ($projectData['estimated_cost']): ?>
                    <strong><?= number_format((float)$projectData['estimated_cost'], 2, ',', ' ') ?> €</strong>
                <?php else: ?>
                    <span class="text-muted">En calcul</span>
                <?php endif; ?>
              </div>
              <div class="d-flex justify-content-between">
                <span>Temps estimé :</span>
                <?php if ($projectData['estimated_time_min']): ?>
                    <strong><?= $projectData['estimated_time_min'] ?> min</strong>
                <?php else: ?>
                    <span class="text-muted">En calcul</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

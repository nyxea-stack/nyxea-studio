<?php
declare(strict_types=1);

session_start();

use App\Database;
use App\Model\Material;
use App\Model\File;

require __DIR__ . '/../../src/Database.php';
require __DIR__ . '/../../src/Model/Project.php';
require __DIR__ . '/../../src/Model/File.php';
require __DIR__ . '/../../src/Model/Material.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

// Vérifier si l'utilisateur est admin
$pdo = Database::getConnection();
$stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
$stmt->execute(['id' => $_SESSION['user_id']]);
$userRole = $stmt->fetchColumn();

if ($userRole !== 'admin') {
    // Si pas admin, on le renvoie discrètement sur son espace client principal
    header('Location: /dashboard.php');
    exit;
}

$projectId = (int) ($_GET['id'] ?? 0);
if ($projectId <= 0) {
    header('Location: /admin/index.php');
    exit;
}

// Récupération globale du projet et infos utilisateur
$stmt = $pdo->prepare('
    SELECT p.*, u.email, u.name as user_name 
    FROM projects p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = :id
');
$stmt->execute(['id' => $projectId]);
$projectData = $stmt->fetch();

if (!$projectData) {
    echo "Projet introuvable.";
    exit;
}

$material = Material::findById((int) $projectData['material_id']);
$files = File::findByProjectId($projectId);
$file = $files[0] ?? null;

// Gestion de la mise à jour du statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_status'])) {
    $newStatus = in_array($_POST['new_status'], ['draft', 'pending', 'in_progress', 'done', 'cancelled']) 
        ? $_POST['new_status'] 
        : $projectData['status'];
    
    $updateStmt = $pdo->prepare('UPDATE projects SET status = :status WHERE id = :id');
    $updateStmt->execute(['status' => $newStatus, 'id' => $projectId]);
    
    $projectData['status'] = $newStatus;
    $successMessage = "Statut du projet mis à jour avec succès.";
}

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

$appName = 'Nyxéa Studio - Console Admin';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Administration : <?= htmlspecialchars($projectData['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../static/css/bootstrap.min.css" rel="stylesheet">
    <link href="../static/css/style.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <!-- Navbar spécifique Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/admin/index.php">⚙️ Nyxéa Admin Control</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="/admin/index.php">Tous les projets</a></li>
            <li class="nav-item"><a class="nav-link" href="/admin/users.php">Utilisateurs</a></li>
            <li class="nav-item"><a class="nav-link" href="/dashboard.php">Vue Espace Utilisateur</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Se déconnecter</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion du Projet #<?= $projectId ?></h1>
        <a href="/admin/index.php" class="btn btn-outline-danger">Retour à la liste</a>
      </div>

      <?php if (isset($successMessage)): ?>
        <div class="alert alert-success fw-bold"><?= $successMessage ?></div>
      <?php endif; ?>

      <div class="row">
        <!-- Informations Client & Projet -->
        <div class="col-md-8">
          
          <div class="card shadow-sm mb-4 border-danger">
            <div class="card-header bg-danger text-white fw-bold">Détails du projet (Utilisateur : <?= htmlspecialchars($projectData['user_name'] ?? $projectData['email'], ENT_QUOTES, 'UTF-8') ?>)</div>
            <div class="card-body">
              <h4 class="mb-3"><?= htmlspecialchars($projectData['title'], ENT_QUOTES, 'UTF-8') ?></h4>
              <p><strong>Description :</strong><br> <?= nl2br(htmlspecialchars($projectData['description'] ?? 'Aucune description fournie.', ENT_QUOTES, 'UTF-8')) ?></p>
              <hr>
              <div class="row">
                <div class="col-sm-6">
                  <p class="mb-1 text-muted">Statut actuel</p>
                  <h5><?= getStatusBadge($projectData['status']) ?></h5>
                </div>
                <div class="col-sm-6">
                  <p class="mb-1 text-muted">Matériau Demandé</p>
                  <p class="fw-bold mb-0"><?= $material ? htmlspecialchars($material->name . ' (' . $material->color . ')', ENT_QUOTES, 'UTF-8') : 'Inconnu' ?></p>
                </div>
              </div>
            </div>
          </div>

          <!-- Section Fichier pour Production -->
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Fichier de production</div>
            <div class="card-body">
              <?php if ($file): ?>
                <?php if (strtolower($file->format) === 'stl'): ?>
                    <div id="stl-viewer" style="width: 100%; height: 400px; border-radius: 1rem; overflow: hidden; margin-bottom: 1rem; border: 1px solid var(--glass-border);"></div>
                    <script type="module">
                        import { initStlViewer } from '../static/js/stl_viewer.js';
                        initStlViewer('stl-viewer', '/<?= htmlspecialchars($file->path, ENT_QUOTES, 'UTF-8') ?>', '#f43f5e'); // Rose color for admin
                    </script>
                <?php endif; ?>
                <div class="d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <div class="bg-light p-3 rounded me-3 text-center" style="width: 60px;">
                      <strong class="text-secondary"><?= $file->format ?></strong>
                    </div>
                    <div>
                      <h6 class="mb-0"><?= htmlspecialchars($file->originalName, ENT_QUOTES, 'UTF-8') ?></h6>
                      <small class="text-muted">Chemin interne: <?= htmlspecialchars($file->path, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                  </div>
                  <a href="/<?= htmlspecialchars($file->path, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary" download>Télécharger pour Slicer</a>
                </div>
              <?php else: ?>
                <p class="text-muted mb-0">Aucun fichier fourni.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Section Workflow Administratif -->
        <div class="col-md-4">
          <!-- Modification du Statut -->
          <div class="card shadow-sm mb-4 border-dark">
            <div class="card-header bg-dark text-white fw-bold">⚙️ Phase de Production</div>
            <div class="card-body bg-light">
              <form method="post">
                <div class="mb-3">
                  <label for="new_status" class="form-label text-muted">Action sur la commande</label>
                  <select name="new_status" id="new_status" class="form-select border-dark">
                    <option value="pending" <?= $projectData['status'] === 'pending' ? 'selected' : '' ?>>🟡 Nouvelle Demande (En attente)</option>
                    <option value="in_progress" <?= $projectData['status'] === 'in_progress' ? 'selected' : '' ?>>🔵 En Impression (En cours)</option>
                    <option value="done" <?= $projectData['status'] === 'done' ? 'selected' : '' ?>>🟢 Prêt à être livré (Terminé)</option>
                    <option value="cancelled" <?= $projectData['status'] === 'cancelled' ? 'selected' : '' ?>>🔴 Annuler la commande</option>
                  </select>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">APPLIQUER</button>
              </form>
            </div>
          </div>

          <!-- Rappel Estimations -->
          <div class="card shadow-sm mb-4 border-info">
            <div class="card-header bg-info text-white fw-bold">Données d'Estimation Moteur</div>
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Coût Facturé :</span>
                <?php if ($projectData['estimated_cost']): ?>
                    <strong class="text-success"><?= number_format((float)$projectData['estimated_cost'], 2, ',', ' ') ?> €</strong>
                <?php else: ?>
                    <span>N/A</span>
                <?php endif; ?>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Temps Machine :</span>
                <?php if ($projectData['estimated_time_min']): ?>
                    <strong><?= $projectData['estimated_time_min'] ?> min</strong>
                <?php else: ?>
                    <span>N/A</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
    <script src="../static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

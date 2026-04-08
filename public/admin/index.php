<?php
declare(strict_types=1);

session_start();

use App\Database;

require __DIR__ . '/../../src/Database.php';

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
    // Si pas admin, on le renvoie discrètement sur son espace client
    header('Location: /dashboard.php');
    exit;
}

// Récupérer tous les projets avec les infos de l'utilisateur
$query = "
    SELECT p.*, u.email, u.name as user_name 
    FROM projects p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
";
$stmt = $pdo->query($query);
$projects = $stmt->fetchAll();

function getStatusBadge(string $status): string
{
    return match ($status) {
        'draft' => '<span class="badge bg-secondary">Brouillon</span>',
        'pending' => '<span class="badge bg-warning text-dark">Nouvelle Demande</span>',
        'in_progress' => '<span class="badge bg-primary">En production</span>',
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
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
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
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/admin/index.php">Tous les projets</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/admin/users.php">Utilisateurs</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/dashboard.php">Vue Espace Utilisateur</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/logout.php">Se déconnecter</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid py-5 px-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion Globale des Projets</h1>
      </div>

      <div class="card shadow-sm border-danger">
        <div class="card-body p-0">
          <?php if (empty($projects)): ?>
            <div class="p-5 text-center text-muted">
              <p class="mb-0">Aucun projet soumis pour le moment.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Nom du Projet</th>
                    <th>Statut</th>
                    <th>Estimations</th>
                    <th>Date d'ajout</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($projects as $project): ?>
                    <tr>
                      <td class="text-muted">#<?= $project['id'] ?></td>
                      <td>
                        <strong><?= htmlspecialchars($project['user_name'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8') ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($project['email'], ENT_QUOTES, 'UTF-8') ?></small>
                      </td>
                      <td class="fw-bold">
                        <?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>
                      </td>
                      <td>
                        <?= getStatusBadge($project['status']) ?>
                      </td>
                      <td>
                        <?php if ($project['estimated_cost']): ?>
                          <span class="text-success"><?= number_format((float)$project['estimated_cost'], 2, ',', ' ') ?> €</span><br>
                          <small class="text-muted"><?= $project['estimated_time_min'] ?> min</small>
                        <?php else: ?>
                          <span class="text-muted small">N/A</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <small class="text-muted">
                            <?= date('d/m/Y H:i', strtotime($project['created_at'])) ?>
                        </small>
                      </td>
                      <td>
                        <a href="/admin/project.php?id=<?= $project['id'] ?>" class="btn btn-sm btn-danger">Gérer</a>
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
    <script src="../static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

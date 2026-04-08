<?php
declare(strict_types=1);

session_start();

use App\Database;

require __DIR__ . '/../../src/Database.php';
require __DIR__ . '/../../src/Model/User.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

// Vérification stricte du rôle (Sécurité)
$pdo = Database::getConnection();
$stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
$stmt->execute(['id' => $_SESSION['user_id']]);
$userRole = $stmt->fetchColumn();

if ($userRole !== 'admin') {
    header('Location: /dashboard.php');
    exit;
}

// Gestion des changements de rôles
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['target_user_id'], $_POST['new_role'])) {
    $targetUserId = (int) $_POST['target_user_id'];
    $newRole = $_POST['new_role'] === 'admin' ? 'admin' : 'client';
    
    // Protection basique : on évite que l'admin se rétrograde lui-même par erreur
    if ($targetUserId === (int)$_SESSION['user_id'] && $newRole !== 'admin') {
        $errorMessage = "Vous ne pouvez pas retirer vos propres droits d'administration.";
    } else {
        $updateStmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $updateStmt->execute(['role' => $newRole, 'id' => $targetUserId]);
        $successMessage = "Le rôle de l'utilisateur a été mis à jour.";
    }
}

// Récupération de tous les utilisateurs
$stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();

$appName = 'Nyxéa Studio - Console Admin';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Gestion des Utilisateurs - Admin</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="/admin/users.php">Utilisateurs</a></li>
            <li class="nav-item"><a class="nav-link" href="/dashboard.php">Vue Client</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Se déconnecter</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Accès Utilisateurs</h1>
      </div>

      <?php if (isset($successMessage)): ?>
        <div class="alert alert-success fw-bold"><?= $successMessage ?></div>
      <?php endif; ?>
      <?php if (isset($errorMessage)): ?>
        <div class="alert alert-danger fw-bold"><?= $errorMessage ?></div>
      <?php endif; ?>

      <div class="card shadow-sm border-danger">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Adresse E-mail</th>
                  <th>Date d'inscription</th>
                  <th>Rôle Actuel</th>
                  <th>Actions sur le rôle</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $u): ?>
                  <tr>
                    <td class="text-muted">#<?= $u['id'] ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><small class="text-muted"><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></small></td>
                    <td>
                      <?php if ($u['role'] === 'admin'): ?>
                        <span class="badge bg-danger">Administrateur</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Utilisateur Standard</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                        <select name="new_role" class="form-select form-select-sm" style="width: auto;">
                          <option value="client" <?= $u['role'] === 'client' ? 'selected' : '' ?>>Utilisateur</option>
                          <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-dark">Appliquer</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <script src="../static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

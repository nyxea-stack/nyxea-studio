<?php
declare(strict_types=1);
session_start();

use App\Database;

require __DIR__ . '/../src/Database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$pdo = Database::getConnection();
$userId = (int) $_SESSION['user_id'];

// Initial fetch
$stmt = $pdo->prepare('SELECT name, email, role FROM users WHERE id = :id');
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email)) {
        $errors[] = "Le nom et l'email sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Le format de l'adresse email est invalide.";
    } else {
        // Enforce password changes if requested
        $updatePasswordStr = "";
        $params = ['name' => $name, 'email' => $email, 'id' => $userId];

        if (!empty($currentPassword) || !empty($newPassword)) {
            // Verify current password
            $pwdStmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id');
            $pwdStmt->execute(['id' => $userId]);
            $hash = $pwdStmt->fetchColumn();

            if (!password_verify($currentPassword, $hash)) {
                $errors[] = "Le mot de passe actuel est incorrect.";
            } elseif (strlen($newPassword) < 8) {
                $errors[] = "Le nouveau mot de passe doit faire au moins 8 caractères.";
            } elseif ($newPassword !== $confirmPassword) {
                $errors[] = "Les nouveaux mots de passe ne correspondent pas.";
            } else {
                $updatePasswordStr = ", password_hash = :password_hash";
                $params['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
            }
        }

        if (empty($errors)) {
            try {
                $updateStmt = $pdo->prepare("UPDATE users SET name = :name, email = :email" . $updatePasswordStr . " WHERE id = :id");
                $updateStmt->execute($params);
                $successMessage = "Vos informations ont été mises à jour avec succès.";
                
                // Refresh local session states
                // If they changed their name, we can refresh the local view var
                $user['name'] = $name;
                $user['email'] = $email;
                $_SESSION['user_name'] = $name;
            } catch (\PDOException $e) {
                if ($e->errorInfo[1] === 1062) {
                    $errors[] = "Cette adresse email est déjà utilisée par un autre compte.";
                } else {
                    $errors[] = "Une erreur est survenue lors de la mise à jour.";
                }
            }
        }
    }
}

$appName = 'Nyxéa 3D Studio';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon Compte - <?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
    <link href="static/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-gradient" href="/index.php"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard.php">Mon Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/profile.php">Mon Compte</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-danger btn-sm rounded-pill px-3" href="/logout.php">Se déconnecter</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Header -->
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary)) !important;">
                        <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div>
                        <h2 class="h4 mb-0 fw-bold">Paramètres du compte</h2>
                        <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?> mt-1">
                            <?= $user['role'] === 'admin' ? 'Administrateur' : 'Utilisateur Standard' ?>
                        </span>
                    </div>
                </div>

                <div class="card shadow-lg border-0 mb-5">
                    <div class="card-body p-4 p-md-5">
                        <?php if ($successMessage): ?>
                            <div class="alert alert-success border-0 shadow-sm rounded-3">
                                <strong>✅ Parfait !</strong> <?= $successMessage ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="profile.php">
                            <h5 class="fw-bold mb-3 text-muted">Informations Personnelles</h5>
                            <div class="mb-3">
                                <label for="name" class="form-label text-muted small text-uppercase fw-bold tracking-wide">Nom Complet</label>
                                <input type="text" class="form-control form-control-lg form-glass" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label text-muted small text-uppercase fw-bold tracking-wide">Adresse E-mail</label>
                                <input type="email" class="form-control form-control-lg form-glass" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <hr class="my-4 border-secondary opacity-25">

                            <h5 class="fw-bold mb-3 text-muted">Sécurité (Optionnel)</h5>
                            <p class="small text-muted mb-4">Laissez ces champs vides si vous ne souhaitez pas modifier votre mot de passe.</p>

                            <div class="mb-3">
                                <label for="current_password" class="form-label text-muted small text-uppercase fw-bold tracking-wide">Mot de passe actuel</label>
                                <input type="password" class="form-control form-control-lg form-glass" id="current_password" name="current_password" placeholder="••••••••">
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label text-muted small text-uppercase fw-bold tracking-wide">Nouveau mot de passe</label>
                                <input type="password" class="form-control form-control-lg form-glass" id="new_password" name="new_password" placeholder="8 caractères minimum">
                            </div>

                            <div class="mb-4">
                                <label for="confirm_password" class="form-label text-muted small text-uppercase fw-bold tracking-wide">Confirmer le mot de passe</label>
                                <input type="password" class="form-control form-control-lg form-glass" id="confirm_password" name="confirm_password" placeholder="••••••••">
                            </div>

                            <div class="d-flex gap-3 mt-5">
                                <a href="/dashboard.php" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Annuler</a>
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-lg flex-grow-1">Sauvegarder les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
declare(strict_types=1);

session_start();

use App\Model\User;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Model/User.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    } else {
        $user = User::findByEmail($email);
        if ($user === null || !password_verify($password, $user->passwordHash)) {
            $errors[] = 'Identifiants incorrects.';
        } else {
            $_SESSION['user_id'] = $user->id;
            header('Location: /index.php');
            exit;
        }
    }
}

$appName = 'Nyxéa 3D Studio';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> - Connexion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
    <link href="static/css/style.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h1 class="h3 mb-3 fw-normal text-center">Connexion</h1>

              <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                      <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <form method="post" novalidate>
                <div class="mb-3">
                  <label for="email" class="form-label">Adresse e-mail</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Mot de passe</label>
                  <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button class="w-100 btn btn-primary" type="submit">Se connecter</button>
              </form>

              <p class="mt-3 mb-0 text-center">
                Pas encore de compte ?
                <a href="/register.php">Créer un compte</a>
              </p>
              <p class="mt-2 mb-0 text-center">
                <a href="/index.php">Retour à l’accueil</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>


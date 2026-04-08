<?php
declare(strict_types=1);

session_start();

use App\Model\Project;
use App\Model\File;
use App\Model\Material;

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Model/Project.php';
require __DIR__ . '/../src/Model/File.php';
require __DIR__ . '/../src/Model/Material.php';
require __DIR__ . '/../src/Service/EstimationEngine.php';

use App\Service\EstimationEngine;

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$errors = [];
$success = false;

$materials = Material::findAllActive();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $materialId = (int) ($_POST['material_id'] ?? 0);
    $file = $_FILES['project_file'] ?? null;

    if (empty($title)) {
        $errors[] = 'Le titre est obligatoire.';
    }

    if ($materialId <= 0) {
        $errors[] = 'Veuillez choisir un matériau.';
    }

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erreur lors de l’upload du fichier.';
    } else {
        $allowedExtensions = ['stl', 'obj', '3mf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = 'Format de fichier non supporté (STL, OBJ, 3MF uniquement).';
        }
    }

    if (empty($errors)) {
        // 1. Créer le projet
        $project = new Project(
            null,
            (int) $_SESSION['user_id'],
            $materialId,
            $title,
            $description,
            'upload',
            'pending'
        );
        $project->save();

        // 2. Gérer le fichier
        $uploadDir = __DIR__ . '/../storage/uploads/projects/';
        $fileName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            $fileRecord = new File(
                null,
                $project->id,
                'uploads/projects/' . $fileName,
                $file['name'],
                strtoupper($ext),
                'model',
                (int) $file['size']
            );
            $fileRecord->save();

            // Estimation
            $selectedMaterial = Material::findById($materialId);
            if ($selectedMaterial) {
                $engine = new EstimationEngine();
                $estimate = $engine->estimate($fileRecord, $selectedMaterial);
                $project->estimatedCost = $estimate['cost'];
                $project->estimatedTimeMin = $estimate['timeMin'];
                $project->save(); // Met à jour le projet en base de données
            }

            $success = true;
        } else {
            $errors[] = 'Impossible de déplacer le fichier vers le stockage.';
        }
    }
}

$appName = 'Nyxéa 3D Studio';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> - Soumettre un Projet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="static/css/bootstrap.min.css" rel="stylesheet">
    <link href="static/css/style.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand text-gradient fw-bold" href="/index.php"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="/dashboard.php">Mon Tableau de bord</a></li>
            <li class="nav-item"><a class="nav-link" href="/profile.php">Mon Compte</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Se déconnecter</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card shadow-sm">
            <div class="card-body">
              <h1 class="h3 mb-4 fw-normal">Soumettre un nouveau projet 3D</h1>

              <?php if ($success): ?>
                <div class="alert alert-success">
                  Votre projet a été soumis avec succès ! 
                  <a href="/index.php" class="alert-link">Retour à l'accueil</a>.
                </div>
              <?php endif; ?>

              <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                      <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="title" class="form-label">Nom du projet</label>
                  <input type="text" class="form-control" id="title" name="title" required placeholder="Ex: Figurine Chat">
                </div>
                
                <div class="mb-3">
                  <label for="description" class="form-label">Description (optionnel)</label>
                  <textarea class="form-control" id="description" name="description" rows="3" placeholder="Précisez vos besoins..."></textarea>
                </div>

                <div class="mb-3">
                  <label for="material_id" class="form-label">Matériau</label>
                  <select class="form-select" id="material_id" name="material_id" required>
                    <option value="" selected disabled>Choisir un matériau...</option>
                    <?php foreach ($materials as $material): ?>
                      <option value="<?= $material->id ?>">
                        <?= htmlspecialchars($material->name, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($material->color ?? 'Standard', ENT_QUOTES, 'UTF-8') ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="project_file" class="form-label">Fichier 3D (STL, OBJ, 3MF)</label>
                  <input type="file" class="form-control" id="project_file" name="project_file" accept=".stl,.obj,.3mf" required>
                  <div class="form-text">Taille maximale : 20 Mo.</div>
                </div>

                <hr class="my-4">
                <button class="btn btn-primary btn-lg w-100" type="submit">Soumettre le projet</button>
              </form>

              <p class="mt-3 text-center">
                <a href="/index.php">Annuler et revenir à l’accueil</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="static/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

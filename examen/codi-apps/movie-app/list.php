<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$appName = $_ENV['APP_NAME'] ?? 'Movie List';

$pdo = getPdo();
$stmt = $pdo->query('SELECT id, title, description, poster FROM movies ORDER BY id DESC');
$movies = $stmt->fetchAll();

// Fallbacks locals per a demos si la columna poster és buida
$defaultPosters = [
    'Inception' => 'uploads/inception.jpg',
    'Interstellar' => 'uploads/interstellar.jpg',
    'The Dark Knight' => 'uploads/dark-knight.jpg',
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title><?= htmlspecialchars($appName) ?></title>
  <link href="public/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h1 class="mb-0">🎬 <?= htmlspecialchars($appName) ?></h1>
    <a href="new.php" class="btn btn-primary">Afegir pel·lícula</a>
  </div>

  <?php if ($movies): ?>
    <div class="row">
      <?php foreach ($movies as $index => $movie): ?>
      <div class="col-md-4">
        <?php
          $poster = $movie['poster'] ?? '';
          if (empty($poster)) {
              $poster = $defaultPosters[$movie['title']] ?? 'public/img/no-poster.svg';
          }
        ?>
        <div class="card mb-4 h-100">
          <img src="<?= htmlspecialchars($poster) ?>" class="card-img-top" alt="<?= htmlspecialchars($movie['title']) ?>" />
          <div class="card-body position-relative">
            <h5 class="card-title mb-2"><?= htmlspecialchars($movie['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($movie['description']) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="text-primary">Veure fitxa</span>
              <a href="delete.php?id=<?= $movie['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </div>
            <a href="movie.php?id=<?= $movie['id'] ?>" class="stretched-link" aria-label="Obrir fitxa de <?= htmlspecialchars($movie['title']) ?>"></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">No movies added yet.</p>
  <?php endif; ?>
</div>
<script src="public/js/bootstrap.bundle.min.js"></script>
</body>
</html>

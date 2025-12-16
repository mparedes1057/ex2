<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$appName = $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?: 'Movie List';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$pdo = getPdo();
$stmt = $pdo->prepare('SELECT id, title, description, poster, created_at FROM movies WHERE id = :id');
$stmt->execute([':id' => $id]);
$movie = $stmt->fetch();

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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($appName) ?> - Fitxa</title>
  <link href="public/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
  <a href="list.php" class="btn btn-link mb-3">&larr; Tornar</a>

  <?php if (!$movie): ?>
    <div class="alert alert-warning">No s'ha trobat la pel·lícula sol·licitada.</div>
  <?php else: ?>
    <?php
      $poster = $movie['poster'] ?? '';
      if (empty($poster)) {
          $poster = $defaultPosters[$movie['title']] ?? 'public/img/no-poster.svg';
      }
    ?>
    <div class="card shadow-sm">
      <div class="row g-0">
        <div class="col-md-5">
          <img src="<?= htmlspecialchars($poster) ?>" class="img-fluid rounded-start w-100" alt="<?= htmlspecialchars($movie['title']) ?>">
        </div>
        <div class="col-md-7">
          <div class="card-body">
            <h3 class="card-title"><?= htmlspecialchars($movie['title']) ?></h3>
            <p class="card-text"><?= nl2br(htmlspecialchars($movie['description'])) ?></p>
            <?php if (!empty($movie['created_at'])): ?>
              <p class="card-text"><small class="text-muted">Afegida: <?= htmlspecialchars($movie['created_at']) ?></small></p>
            <?php endif; ?>
            <a href="delete.php?id=<?= $movie['id'] ?>" class="btn btn-danger">Delete</a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
<script src="public/js/bootstrap.bundle.min.js"></script>
</body>
</html>

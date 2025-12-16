<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$appName = $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?: 'Movie List';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($appName) ?> - Nova pel·lícula</title>
  <link href="public/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
  <a href="list.php" class="btn btn-link mb-3">&larr; Tornar</a>
  <h1 class="mb-4">Afegir pel·lícula</h1>
  <form action="add.php" method="POST" enctype="multipart/form-data" class="mb-5">
    <input type="text" name="title" placeholder="Movie Title" class="form-control mb-3" required />
    <textarea name="description" placeholder="Description" class="form-control mb-3" rows="3" required></textarea>
    <label for="poster" class="form-label">Poster Image (optional)</label>
    <input type="file" name="poster" id="poster" class="form-control mb-4" />
    <button type="submit" class="btn btn-primary">Desar</button>
    <a href="list.php" class="btn btn-secondary ms-2">Cancel·lar</a>
  </form>
</div>
<script src="public/js/bootstrap.bundle.min.js"></script>
</body>
</html>

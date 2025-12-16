<?php
$recipes = [];
if (file_exists('recipes.json')) {
    $recipes = json_decode(file_get_contents('recipes.json'), true);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Recipe Book</title>
  <link href="public/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h1 class="mb-4">🍳 My Recipe Book with Images</h1>
  <form action="add.php" method="POST" enctype="multipart/form-data" class="mb-5">
    <div class="mb-3">
      <input type="text" name="title" class="form-control" placeholder="Recipe Title" required>
    </div>
    <div class="mb-3">
      <textarea name="description" class="form-control" placeholder="Recipe Description" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label for="image" class="form-label">Recipe Image (optional)</label>
      <input type="file" name="image" id="image" class="form-control">
    </div>
    <button class="btn btn-success" type="submit">Add Recipe</button>
  </form>

  <?php if ($recipes): ?>
    <div class="row">
    <?php foreach ($recipes as $index => $recipe): ?>
      <div class="col-md-4">
        <div class="card mb-4">
          <?php if (!empty($recipe['image'])): ?>
            <img src="<?= htmlspecialchars($recipe['image']) ?>" class="card-img-top" alt="Recipe Image">
          <?php else: ?>
            <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="No Image">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($recipe['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($recipe['description']) ?></p>
            <a href="delete.php?index=<?= $index ?>" class="btn btn-danger btn-sm">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">No recipes yet. Add your first one!</p>
  <?php endif; ?>
</div>
<script src="public/js/bootstrap.bundle.min.js"></script>
</body>
</html>
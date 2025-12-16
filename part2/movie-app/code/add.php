<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$uploadDir = 'uploads/';
$posterPath = '';

if (isset($_POST['title'], $_POST['description'])) {
    if (!empty($_FILES['poster']['name'])) {
        $filename = basename($_FILES['poster']['name']);
        $targetFile = $uploadDir . time() . '_' . $filename;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $targetFile)) {
            $posterPath = $targetFile;
        }
    }

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $pdo = getPdo();
    $stmt = $pdo->prepare('INSERT INTO movies (title, description, poster) VALUES (:title, :description, :poster)');
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':poster' => $posterPath,
    ]);
}

header('Location: index.php');
exit;

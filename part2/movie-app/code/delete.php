<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $pdo = getPdo();
    $stmt = $pdo->prepare('SELECT poster FROM movies WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $movie = $stmt->fetch();

    if ($movie) {
        if (!empty($movie['poster']) && file_exists($movie['poster'])) {
            @unlink($movie['poster']);
        }

        $deleteStmt = $pdo->prepare('DELETE FROM movies WHERE id = :id');
        $deleteStmt->execute([':id' => $id]);
    }
}

header('Location: index.php');
exit;

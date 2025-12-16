<?php
$uploadDir = 'uploads/';
$imagePath = '';

if (isset($_POST['title'], $_POST['description'])) {
    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . time() . '_' . $filename;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    $recipes = [];
    if (file_exists('recipes.json')) {
        $recipes = json_decode(file_get_contents('recipes.json'), true);
    }
    $recipes[] = [
        'title' => trim($_POST['title']),
        'description' => trim($_POST['description']),
        'image' => $imagePath
    ];
    file_put_contents('recipes.json', json_encode($recipes, JSON_PRETTY_PRINT));
}

header('Location: index.php');
exit;
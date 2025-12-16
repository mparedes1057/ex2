<?php
if (isset($_GET['index'])) {
    $recipes = [];
    if (file_exists('recipes.json')) {
        $recipes = json_decode(file_get_contents('recipes.json'), true);
    }
    $index = intval($_GET['index']);
    if (isset($recipes[$index])) {
        if (!empty($recipes[$index]['image']) && file_exists($recipes[$index]['image'])) {
            unlink($recipes[$index]['image']);
        }
        array_splice($recipes, $index, 1);
        file_put_contents('recipes.json', json_encode($recipes, JSON_PRETTY_PRINT));
    }
}
header('Location: index.php');
exit;
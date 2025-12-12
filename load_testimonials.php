<?php
header("Content-Type: application/json");

// Fichier JSON
$file = "data/testimonials.json";

// Si vide → renvoie une liste vide
if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$data = json_decode(file_get_contents($file), true);

// Si erreur
if (!is_array($data)) {
    echo json_encode([]);
    exit;
}

echo json_encode($data);
?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    if (empty($name) || empty($message)) {
        die("<h2 style='color:red;'>Erreur : tous les champs sont obligatoires.</h2>");
    }

    $entry = [
        "name" => $name,
        "message" => $message,
        "date" => date("d/m/Y H:i")
    ];

    $file = "data/testimonials.json";

    if (!file_exists("data")) {
        mkdir("data", 0777, true);
    }

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = json_decode(file_get_contents($file), true);

    $data[] = $entry;

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    echo "
        <div style='text-align:center; margin-top:40px; font-family:Arial;'>
            <h2 style='color:green;'>✔ Témoignage envoyé avec succès !</h2>
            <p>Merci beaucoup pour votre message. Il sera affiché après actualisation.</p>
            <a href='testimonials.html' 
               style='background:#f05454; padding:12px 20px; color:white; text-decoration:none; border-radius:5px;'>
               Retour aux témoignages
            </a>
        </div>
    ";
}
?>

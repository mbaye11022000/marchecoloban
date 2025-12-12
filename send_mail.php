<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    if (empty($name) || empty($email) || empty($message)) {
        die("<h2 style='color:red;'>Veuillez remplir tous les champs obligatoires.</h2>");
    }

    $to = "mbayedwm11@gmail.com"; // 🔴 MET TON EMAIL ICI

    $subject = "📩 Nouveau message depuis Marché Coloban";
    $body = "Nom : $name\nEmail : $email\nTéléphone : $phone\n\nMessage :\n$message";
    $headers = "From: $email";

    $sent = mail($to, $subject, $body, $headers);

    echo "
        <div style='text-align:center; margin-top:40px; font-family:Arial;'>
            ".($sent 
                ? "<h2 style='color:green;'>✔ Votre message a bien été reçu !</h2>"
                : "<h2 style='color:red;'>❌ Erreur : message non envoyé.</h2>"
            )."
            <a href='contact.html' 
               style='background:#f05454; padding:12px 20px; color:white; text-decoration:none; border-radius:5px;'>
               Retour
            </a>
        </div>
    ";
}
?>

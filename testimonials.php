<?php
// Chemin du fichier JSON
$file = "data/testimonials.json";

// Lire les témoignages existants
$testimonials = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Vérifier si un message de succès ou d'erreur doit être affiché
$success = isset($_GET['success']) ? true : false;
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Témoignages - Marché Coloban</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }

        header {
            background: #f05454;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        nav { background: #333; }
        nav ul { list-style: none; display: flex; justify-content: center; margin: 0; padding: 0; }
        nav ul li { margin: 0 15px; }
        nav ul li a { color: white; text-decoration: none; font-weight: bold; }
        nav ul li a:hover { color: #f05454; }

        .container { width: 90%; max-width: 1200px; margin: 0 auto; }

        .intro { text-align: center; padding: 40px 0; }
        .intro h2 { color: #f05454; }

        /* Témoignages */
        .testimonials { margin-top: 20px; display: grid; gap: 20px; }
        .testimonial { background-color: #fff; padding: 20px; border-left: 5px solid #f05454; box-shadow: 0 0 10px rgba(0,0,0,0.05); border-radius: 10px; }
        .testimonial h3 { margin: 0 0 10px; color: #f05454; }
        .testimonial p { font-style: italic; }

        /* Formulaire */
        .submit-testimonial { margin-top: 50px; padding: 30px; background: #f7f7f7; border-radius: 10px; }
        .submit-testimonial h2 { color: #f05454; }
        form { display: flex; flex-direction: column; gap: 15px; }
        input, textarea { padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #f05454; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #d94343; }

        .message { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        footer { background: #333; color: white; text-align: center; padding: 20px 0; margin-top: 40px; }
    </style>
</head>
<body>

<header>
    <h1>Avis des utilisateurs</h1>
    <p>Découvrez ce que disent les acheteurs et vendeurs du marché</p>
</header>

<nav>
    <ul>
        <li><a href="index.html">Accueil</a></li>
        <li><a href="about.html">À propos</a></li>
        <li><a href="features.html">Fonctionnalités</a></li>
        <li><a href="gallery.html">Galerie</a></li>
        <li><a href="testimonials.php">Témoignages</a></li>
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>

<main class="container">

    <section class="intro">
        <h2>Ce que disent nos utilisateurs</h2>
        <p>La confiance et la satisfaction des utilisateurs sont au cœur de Marché Coloban.</p>
    </section>

    <!-- Afficher un message de succès ou d'erreur -->
    <?php if ($success): ?>
        <div class="message success">Merci ! Votre témoignage a été envoyé.</div>
    <?php elseif ($error): ?>
        <div class="message error">Erreur : <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <section class="testimonials">
        <?php if (!empty($testimonials)): ?>
            <?php foreach (array_reverse($testimonials) as $t): // Afficher le plus récent en premier ?>
                <div class="testimonial">
                    <h3><?php echo htmlspecialchars($t['name']); ?></h3>
                    <p>"<?php echo htmlspecialchars($t['message']); ?>"</p>
                    <small><?php echo $t['date']; ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun témoignage pour le moment. Soyez le premier à partager votre avis !</p>
        <?php endif; ?>
    </section>

    <section class="submit-testimonial">
        <h2>Laissez votre témoignage</h2>
        <form action="save_testimonial.php" method="post">
            <label for="name">Votre nom</label>
            <input type="text" id="name" name="name" required>

            <label for="message">Votre témoignage</label>
            <textarea id="message" name="message" rows="4" required></textarea>

            <button type="submit">Envoyer</button>
        </form>
    </section>

</main>

<footer>
    <p>&copy; 2025 Marché Coloban. Tous droits réservés.</p>
    <p>
        <a href="privacy.html" style="color:white; text-decoration:underline;">Politique de confidentialité</a>
    </p>

    <div class="social-icons">
        <a href="https://facebook.com/TON_LIEN" target="_blank" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>

        <a href="https://tiktok.com/@TON_LIEN" target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
        </a>

        <a href="https://youtube.com/@TON_LIEN" target="_blank" aria-label="YouTube">
            <i class="fab fa-youtube"></i>
        </a>
    </div>
</footer>

</body>
</html>

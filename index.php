<?php
// Démarrer la session pour utiliser les données de session
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil: Location de voitures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <?php
            include('includes/includes_header.php');
    ?>
</header>

<div class="hero_container">
    <!-- Bannière principale -->
    <div class="hero-banner">
            <h1>Bienvenue sur L<img src="/location_voitures/images/roue.jpg" alt="Roue" class="logo-wheel">CAR</h1>
            <h2>Réservez la voiture parfaite pour votre voyage en toute simplicité.</h2>    
    </div>
    <div class="image-codepromo">
        <img src="/location_voitures/images/conduite.jpg" alt="conduite" class="Code-prom">
    </div>
</div>



<!-- Message de connexion/déconnexion -->
<div class="status-connexion">
    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Vous êtes connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['prenom']) . " " . htmlspecialchars($_SESSION['nom']); ?></strong></p>
    <?php else: ?>
        <p>Vous n'êtes pas connecté</p>
    <?php endif; ?>
</div>
<!-- Barre de réservation -->
<div class="section-container">
<div class="reservation-bar">
    <form action="process/process_filtrage.php" method="POST">
        <!-- Lieu de prise en charge -->
        <div class="location">
            <label for="location">Lieu de prise en charge</label>
            <input type="text" id="location" name="location" placeholder="Calais, Pas-de-Calais, France" required>
        </div>

        <!-- Date de début -->
        <div class="date">
            <label for="date_debut">Date de début</label>
            <input type="date" id="date_debut" name="date_debut" required>
        </div>

        <!-- Heure de début -->
        <div class="time">
            <label for="heure_debut">Heure de début</label>
            <input type="time" id="heure_debut" name="heure_debut" required>
        </div>

        <!-- Date de fin -->
        <div class="date">
            <label for="date_fin">Date de fin</label>
            <input type="date" id="date_fin" name="date_fin" required>
        </div>

        <!-- Heure de fin -->
        <div class="time">
            <label for="heure_fin">Heure de fin</label>
            <input type="time" id="heure_fin" name="heure_fin" required>
        </div>
        <!-- Bouton de recherche -->
        <div class="submit">
            <button type="submit" name="rechercher">Rechercher</button>
        </div>
    </form>
</div>



</div>

<!-- Section des avis des clients -->
<div class="testimonial-section">
    <img src="/location_voitures/images/famille.jpg" alt="famille" class="testimonial-image">

    <div class="carousel">
        <!-- Avis -->
        <div class="slides">
            <div class="slide active">
                <blockquote>
                    <p1>"Excellent accueil, proposition d'autres modèles moyennant supplément mais qui donne le choix. Véhicule de qualité et propre. Ravi d'avoir loué chez eux."</p1>
                    <footer>— Enola, Calais</footer>
                </blockquote>
            </div>
            <div class="slide">
                <blockquote>
                    <p1>"Super expérience de location ! Simplicité du processus et de la facturation. Nombreuses agences. Personnel très accueillant et aidant. À recommander !"</p1>
                    <footer>— Marie-Andrée, Madrid</footer>
                </blockquote>
            </div>
            <div class="slide">
                <blockquote>
                    <p1>"Accueil et personnel parfait. Nous avons eu une voiture de gamme supérieure à celle réservée, elle était propre et en très bon état. Je recommande à 100 % !"</p1>
                    <footer>— Guillaume, Munich</footer>
                </blockquote>
            </div>
        </div>

        <!-- Flèches -->
        <div class="controls">
            <span class="prev" onclick="prevSlide()">&#10094;</span>
            <span class="next" onclick="nextSlide()">&#10095;</span>
        </div>
    </div>
</div>



<footer>
    <?php include('includes/includes_footer.php'); ?>
</footer>


<script src="slide.js"></script>
</body>
</html>
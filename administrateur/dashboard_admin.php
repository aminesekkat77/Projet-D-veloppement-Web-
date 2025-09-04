<?php
// Démarrer la session si elle n'est pas encore active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure le fichier de connexion à la base de données
include('../DB/db_connection.php');

// Vérifier si l'utilisateur est connecté et a le rôle d'administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrateur') {
    header("Location: ../login.php");
    exit();
}

// Récupérer des statistiques sur les annonces
try {
    $stat_valides = $conn->query("SELECT COUNT(*) AS count FROM annonces WHERE statut = 'validée'")->fetch_assoc()['count'] ?? 0;
    $stat_refusees = $conn->query("SELECT COUNT(*) AS count FROM annonces WHERE statut = 'refusée'")->fetch_assoc()['count'] ?? 0;
    $stat_total = $conn->query("SELECT COUNT(*) AS count FROM annonces")->fetch_assoc()['count'] ?? 0;
    $stat_clients = $conn->query("SELECT COUNT(*) AS count FROM utilisateurs WHERE role = 'client'")->fetch_assoc()['count'] ?? 0;
    // Récupérer les annonces en attente
    $sql_annonces = "SELECT * FROM annonces WHERE statut = 'en attente'";
    $result_annonces = $conn->query($sql_annonces);
} catch (Exception $e) {
    $stat_valides = $stat_refusees = $stat_total = 0;
    $result_annonces = null;
    error_log("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Administrateur</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="../styles_css/dashboard_admin.css">
</head>
<body>
<header>
    <?php include('../includes/includes_header.php'); ?>
</header>


<main>
    <div class="header-container">
        <h1 class="align-left-middle">Tableau de bord </h1>
    </div>

    <!-- Section des statistiques -->
    <section class="stats-container">
         <div class="stats-header">
            <i class="fa-solid fa-chart-bar" style="color: #ffffff;"></i>
            <h2>Statistiques des annonces</h2>
        </div>
        <div class="stats">
            
            
            <div class="ann_total">
                <i class="fa-solid fa-bullhorn" style="color: #ffffff;"></i>
                <p><strong>Total d'annonces :</strong> <?php echo htmlspecialchars($stat_total); ?></p>
            </div>
            <div class="ann_valides">
                <i class="fa-solid fa-check" style="color: #ffffff;"></i>
                <p><strong>Annonces validées :</strong> <?php echo htmlspecialchars($stat_valides); ?></p>
            </div>
            <div class="ann_refusees">
                <i class="fa-solid fa-times" style="color: #ffffff;"></i>
                <p><strong>Annonces refusées :</strong> <?php echo htmlspecialchars($stat_refusees); ?></p>
            </div>
            <div class="clients_total">
                <i class="fa-solid fa-users" style="color: #ffffff;"></i>
                <p><strong>Total de clients :</strong> <?php echo htmlspecialchars($stat_clients); ?></p>
            </div>
        </div>
        
    </section>

    <!-- Section des annonces en attente -->
    <section class="annonces-pending-container">
        <div class="stats-header">
            <i class="fa-solid fa-clock" style="color: #ffffff;"></i>
            <h2>Annonces en attente</h2>
        </div>
        <?php if ($result_annonces && $result_annonces->num_rows > 0): ?>
            <div class="annonces-pending">
                <?php while ($annonce = $result_annonces->fetch_assoc()): ?>
                    <div class="annonce-card">
                        <h3><?= htmlspecialchars($annonce['marque']) . " " . htmlspecialchars($annonce['modele']) ?></h3>
                        <p><strong>Description :</strong> <?= htmlspecialchars($annonce['description']) ?></p>
                        <p><strong>Prix par jour :</strong> <?= htmlspecialchars($annonce['prix_par_jour']) ?> €</p>
                        <p><strong>Lieu :</strong> <?= htmlspecialchars($annonce['location']) ?></p>
                        <p><strong>Date début :</strong> <?= htmlspecialchars($annonce['date_debut']) ?> à <?= htmlspecialchars($annonce['heure_debut']) ?></p>
                        <p><strong>Date fin :</strong> <?= htmlspecialchars($annonce['date_fin']) ?> à <?= htmlspecialchars($annonce['heure_fin']) ?></p>
                        <form action="gestion_annonces.php" method="GET" style="text-align: center;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($annonce['id']) ?>">
                            <button type="submit">Gérer</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>Aucune annonce en attente.</p>
        <?php endif; ?>
    </section>

    <!-- Section des avis -->
    <section class="avis-container">
    <div class="stats-header">
        <i class="fa-solid fa-star" style="color: #ffffff;"></i>
        <h2>Avis</h2>
    </div>
    <?php
    // Récupérer les avis des utilisateurs
    $sql_avis = "SELECT annonce_id, note, commentaire, DATE_FORMAT(date_avis, '%Y-%m-%d') AS date FROM avis";
    $result_avis = $conn->query($sql_avis);

    if ($result_avis && $result_avis->num_rows > 0) {
        while ($avis = $result_avis->fetch_assoc()) {
            $annonce_id = htmlspecialchars($avis['annonce_id']);
            $note = htmlspecialchars($avis['note']);
            $commentaire = htmlspecialchars($avis['commentaire']);
            $date = htmlspecialchars($avis['date']);

            echo "<div class='avis'>";
            echo "<p><strong>Annonce ID :</strong> {$annonce_id}</p>";
            echo "<p><strong>Note :</strong> {$note}/5</p>";
            echo "<p><strong>Commentaire :</strong> {$commentaire}</p>";
            echo "<p><strong>Date :</strong> {$date}</p>";
            echo "</div>";
        }
    } else {
        echo "<p>Aucun avis trouvé.</p>";
    }
    ?>
</section>




</main>

</body>
</html>

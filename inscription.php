<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription: Location de Voitures</title>
    <link rel="stylesheet" href="styles_css/inscription.css"> <!-- Lien vers ta feuille de style -->
</head>
<body>
    <?php include("includes/includes_header.php"); ?> 

    <!-- Affichage des messages d'erreur -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message" style="color: red; text-align: center; margin: 10px;">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Conteneur principal du formulaire d'inscription -->
    <div class="register-container">
        <h2>Inscription</h2>
        <form action="process/process_inscription.php" method="POST"> 
            <!-- Champ pour le nom -->
            <div class="form-group-inscription">
                <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required>
            </div>
            <!-- Champ pour le prénom -->
            <div class="form-group-inscription">
                <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom" required>
            </div>
            <!-- Champ pour l'email -->
            <div class="form-group-inscription">
                <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
            </div>
            <!-- Champ pour la date de naissance -->
            <div class="form-group-inscription">
                <input type="text" id="date-naissance" name="date_naissance" placeholder="Date de Naissance" 
                       onfocus="(this.type='date')" onblur="if(this.value==''){this.type='text'}" required>
            </div>
            <!-- Champ pour le numéro de téléphone -->
            <div class="form-group-inscription">
                <input type="tel" id="telephone" name="numero_telephone" placeholder="Entrez votre numéro de téléphone" pattern="[0-9]{10}" required>
            </div>
            <!-- Champ pour l'adresse de domicile -->
            <div class="form-group-inscription">
                <input type="text" id="adresse" name="adresse_domicile" placeholder="Entrez votre adresse de domicile" required>
            </div>
            <!-- Champ pour le sexe -->
            <div class="form-group-inscription">
                <select id="sexe" name="sexe" required>
                    <option value="homme">Homme</option>
                    <option value="femme">Femme</option>
                </select>
            </div>
            <!-- Champ pour le mot de passe -->
            <div class="form-group-inscription">
                <input type="password" id="password" name="mot_de_passe" placeholder="Entrez un mot de passe" 
                       pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$" 
                       title="Le mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre." required>
            </div>
            <!-- Champ pour confirmer le mot de passe -->
            <div class="form-group-inscription">
                <input type="password" id="confirm-password" name="confirmer_mot_de_passe" placeholder="Confirmez le mot de passe" required>
            </div>
            <!-- Bouton de soumission -->
            <div class="form-group-inscription">
                <button type="submit" class="btn-submit">S'inscrire</button> 
            </div>
        </form>
    </div>
</body>
</html>

<?php
session_start(); // Démarrer la session en TOUT début de script
require_once 'connexion.php'; // Inclure votre fichier de connexion

$login_error = '';
$signup_error = '';
$signup_success = false; // Pour gérer l'affichage du message de succès

// --- Traitement de la connexion ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email_login'] ?? '');
    $password = trim($_POST['password_login'] ?? '');

    if (empty($email) || empty($password)) {
        $login_error = "L'email et le mot de passe sont requis.";
    } else {
        // Préparer la requête pour trouver l'utilisateur par email
        $sql = "SELECT id_user, nom, prenom, email, mot_de_passe, role FROM utilisateur WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            // Vérifier si l'utilisateur existe et si le mot de passe est correct
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // Mot de passe correct, démarrer la session
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_nom'] = htmlspecialchars($user['nom']); // Sécurité XSS
                $_SESSION['user_prenom'] = htmlspecialchars($user['prenom']); // Sécurité XSS
                $_SESSION['logged_in'] = true;

                // Rediriger vers la page d'accueil
                header("Location: accueil.php"); // Assurez-vous que accueil.php existe
                exit; // Arrêter le script après la redirection
            } else {
                // Identifiants incorrects
                $login_error = "!Email ou mot de passe incorrect.";
            }
        } else {
            error_log("Login Prepare Statement Error: " . mysqli_error($conn));
            $login_error = "Une erreur technique s'est produite lors de la connexion.";
        }
    }
}

// --- Suite du Traitement de l'inscription Patient ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    // Récupérer et nettoyer les données du formulaire
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $sexe = $_POST['gender'] ?? ''; // 'homme' ou 'femme'
    $telephone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['mail'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $terms = isset($_POST['terms']); // Vérifie si la case est cochée

    // --- Validation basique ---
    if (empty($nom) || empty($prenom) || empty($sexe) || empty($telephone) || empty($email) || empty($password)) {
        $signup_error = "!Tous les champs obligatoires doivent être remplis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = "!Format d'email invalide.";
    } elseif (strlen($password) < 6) { // Exemple: longueur minimale du mot de passe
        $signup_error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif (!$terms) {
        $signup_error = "!Vous devez accepter les CGU et la politique de confidentialité.";
    } else {
        // --- Vérifier si l'email existe déjà ---
        $sql_check = "SELECT id_user FROM utilisateur WHERE email = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);

        if ($stmt_check) {
            mysqli_stmt_bind_param($stmt_check, "s", $email);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);

            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                $signup_error = "!Cette adresse email est déjà utilisée.";
                mysqli_stmt_close($stmt_check);
            } else {
                mysqli_stmt_close($stmt_check);

                // --- Insertion dans la base de données (Transaction) ---
                mysqli_begin_transaction($conn);
                $insert_success = false;
                $last_user_id = null;

                // 1. Insérer dans la table utilisateur
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'patient';
                $sql_user = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, telephone) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt_user = mysqli_prepare($conn, $sql_user);
                if ($stmt_user) {
                    mysqli_stmt_bind_param($stmt_user, "ssssss", $nom, $prenom, $email, $hashed_password, $role, $telephone);
                    if (mysqli_stmt_execute($stmt_user)) {
                        $last_user_id = mysqli_insert_id($conn);
                        mysqli_stmt_close($stmt_user);

                        // 2. Insérer dans la table patient
                        $sexe_db = ($sexe === 'homme') ? 'Homme' : 'Femme';
                        $sql_patient = "INSERT INTO patient (id_user, sexe) VALUES (?, ?)";
                        $stmt_patient = mysqli_prepare($conn, $sql_patient);
                        if ($stmt_patient) {
                            mysqli_stmt_bind_param($stmt_patient, "is", $last_user_id, $sexe_db);
                            if (mysqli_stmt_execute($stmt_patient)) {
                                $insert_success = true;
                                mysqli_stmt_close($stmt_patient);
                            } else { error_log("Signup Patient Insert Error: " . mysqli_stmt_error($stmt_patient)); mysqli_stmt_close($stmt_patient); }
                        } else { error_log("Signup Patient Prepare Error: " . mysqli_error($conn)); }
                    } else { error_log("Signup User Insert Error: " . mysqli_stmt_error($stmt_user)); mysqli_stmt_close($stmt_user); }
                } else { error_log("Signup User Prepare Error: " . mysqli_error($conn)); }

                // Valider ou annuler la transaction
                if ($insert_success && $last_user_id) {
                    mysqli_commit($conn);
                    $signup_success = true;
                    // Connecter l'utilisateur directement
                    $_SESSION['user_id'] = $last_user_id;
                    $_SESSION['user_role'] = $role;
                    $_SESSION['user_nom'] = htmlspecialchars($nom);
                    $_SESSION['user_prenom'] = htmlspecialchars($prenom);
                    $_SESSION['logged_in'] = true;
                    // Redirection gérée par JS après affichage message (voir plus bas)
                } else {
                    mysqli_rollback($conn);
                    $db_errno = mysqli_errno($conn);
                    error_log("Signup Transaction Error: [$db_errno] " . mysqli_error($conn));
                    if ($db_errno == 1062) { $signup_error = "Erreur: L'email est déjà utilisé."; }
                    else { $signup_error = "Une erreur technique est survenue lors de l'inscription."; }
                }
            }
        } else {
            error_log("Signup Check Prepare Statement Error: " . mysqli_error($conn));
            $signup_error = "Une erreur technique s'est produite lors de la vérification.";
        }
    }
}

// --- Traitement de l'inscription Patient ---
// (Le code d'inscription sera ajouté plus bas, avant la balise <!DOCTYPE html>)
// ... (voir bloc de code suivant)

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocTaza - Connexion/Inscription</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4FC3F7;
            --primary-light: #80DEEA;
            --primary-dark: #00897B;
            --secondary: #4FC3F7;
            --accent: #80DEEA;
            --text-dark: #2D3436;
            --text-light: #636E72;
            --white: #FFFFFF;
            --gray-light: #F5F6FA;
            --gradient-primary: linear-gradient(135deg, #4FC3F7 0%, #80DEEA 100%);
            --gradient-secondary: linear-gradient(135deg, #4FC3F7 0%, #80DEEA 100%);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--gray-light);
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 80px; /* Espace pour la nav fixe */
        }

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.1rem;
            margin-top: 6px;
        }

        .logo img {
            width: 100px;
            height: auto;
        }

        .logo div {
            font-size: 0.7rem;
            font-weight: 700;
            color: black;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-family: cursive;
            font-style: bold;
            margin-top: -5px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin-left: auto;
            margin-right: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.9rem;
            position: relative;
            padding: 0.3rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Responsive Navigation */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 0.5rem;
                position: relative;
            }

            .nav-links {
                margin: 0.5rem 0;
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
        }

        @media (max-width: 576px) {
            .nav-links {
                gap: 0.8rem;
            }

            .nav-links a {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 400px) {
            .nav-links {
                font-size: 0.8rem;
            }

            .logo img {
                width: 70px;
            }
        }

        /* !!! SUPPRIMER CE BLOC CONFLICTUEL !!! */
        /* body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        } */

        section {
            position: relative;
            width: 90%; /* Ajusté */
            max-width: 800px; /* Limite la largeur max */
            min-height: 480px; /* Hauteur minimale augmentée pour le formulaire d'inscription */
            background: white;
            box-shadow: 0px 0px 14px rgba(0, 0, 0, 0.25);
            border-radius: 25px;
            display: flex;
            overflow: hidden;
            margin:auto;
            
        }

        .left-section {
            width: 60%;
            padding: 20px;
            box-sizing: border-box;
            transition: transform 1s cubic-bezier(0.68, -0.55, 0.27, 1.55); /* Transition plus fluide */
            position: absolute;
            left: 0;
            top: 0; /* Assurer l'alignement */
            height: 100%; /* Prendre toute la hauteur */
            display: flex; /* Pour centrer le contenu verticalement si nécessaire */
            flex-direction: column;
            justify-content: center; /* Centrer le formulaire verticalement */
        }

        .right-section {
            width: 40%; /* Ajusté */
            background: var(--primary);
            border-bottom-right-radius: 25px;
            border-top-right-radius: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            transition: transform 1s cubic-bezier(0.68, -0.55, 0.27, 1.55); /* Transition plus fluide */
            position: absolute;
            right: 0;
            top: 0; /* Assurer l'alignement */
            height: 100%; /* Prendre toute la hauteur */
            padding: 20px; /* Ajouter du padding */
        }

        .left-change {
            transform: translateX(66.66%); /* 40% / 60% */
            border-radius: 0 25px 25px 0;
        }

        .right-change {
            transform: translateX(-150%); /* 60% / 40% */
            border-radius: 25px 0 0 25px;
        }

        .title {
            font-size: 20px; /* Ajusté */
            text-align: center;
            margin-bottom: 20px;
            margin-top: 30px;
            font-weight: bold;
        }

        .form-group {
            width: 90%;
            margin: auto;
            margin-bottom: 10px;
            position: relative;
        }

        .form-group input, .form-group select {
            width: 100%;
            height: 38px; /* Légèrement plus haut */
            border: none;
            background: rgb(230, 230, 230);
            border-radius: 8px;
            font-size: 14px;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .form-group input:focus, .form-group select:focus {
             outline: 2px solid var(--primary-light); /* Indicateur de focus */
        }

        .form-group input::placeholder, select {
            color: #888888;
        }

        .forgot-password {
            text-align: center;
            margin-top: 15px;
        }

        .forgot-password a {
            color: black;
            font-size: 13px; /* Ajusté */
            text-decoration: none;
        }
         .forgot-password a:hover {
             text-decoration: underline;
             color: var(--primary);
        }

        .login-button {
            width: 150px; /* Plus large */
            height: 35px; /* Ajusté */
            background: var(--gradient-primary);
            border-radius: 18px; /* Ajusté */
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgb(255, 255, 255);
            font-size: 14px; /* Ajusté */
            font-weight: 600;
            margin: 25px auto;
            cursor: pointer;
            border: none; /* Enlever la bordure */
            padding: 0; /* Reset padding */
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
         .login-button:hover {
             transform: translateY(-2px);
             box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .right-section h1 {
            font-size: 24px;
            margin-bottom: 15px;
            font-family: cursive;
            margin-top: -30px;
        }

        .right-section p {
            font-size: 14px;
            margin-bottom: 20px;
            font-family: cursive;
        }

        .signup-button {
            width: 130px; /* Ajusté */
            height: 35px; /* Ajusté */
            border: 2px solid var(--white);
            border-radius: 18px; /* Ajusté */
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
            background: var(--primary);

        }

        /* Hover effect from original design */
        .signup-button:hover {
            transform: translateY(2px);
            box-shadow: none;
        }

        @media (max-width: 768px) {
            section {
                flex-direction: column;
                height: auto;
                width: 80%;
                min-height: 0; /* Reset min-height */
            }

            .left-section, .right-section {
                width: 100%;
                padding: 15px;
                position: relative;
                transform: none !important;
                height: auto; /* Hauteur auto */
                border-radius: 0; /* Reset border-radius */
            }

            .right-section {
                border-radius: 0 0 25px 25px;
                min-height: 180px; /* Hauteur min pour le texte */
                height: auto;
            }

            .title {
                font-size: 22px;
            }

            .form-group input, .form-group select {
                height: 35px;
                font-size: 14px;
            }

            .login-button {
                width: 130px;
                height: 32px;
                font-size: 16px;
            }

            .signup-button {
                width: 100px;
                height: 26px;
                font-size: 14px;
                margin-bottom: 8px;
            }

            .right-section h1 {
                font-size: 22px;
                margin-top: 0px;
            }

            .right-section p {
                font-size: 15px;
                margin-top: 8px;
            }
        }

        /* Styles pour les messages d'erreur PHP */
        .error-message-php {
            display: block; /* Pour apparaître en dessous */
            color: #D8000C; /* Rouge */
            font-size: 0.8em; /* Plus petit */
            margin-top: -8px; /* Petit espace au-dessus */
            margin-left: 25px;/* Léger décalage*/
            min-height: 1.2em; /* Réserve un peu d'espace même si vide */
            font-weight: normal; /* Assurer que ce n'est pas en gras */
            border: none; /* Assurer qu'il n'y a pas de bordure */
            background: none; 
            text-align:left;
        }
        .pro-button {
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-align: center;
            margin: 10px auto;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            width: 90%; /* Correspondre aux form-group */
            font-size: 14px;
        }

        .pro-button:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .form-divider {
            text-align: center;
            margin: 10px 0;
            color: var(--text-light);
            position: relative;
            width: 90%; /* Correspondre aux form-group */
            margin-left: auto; margin-right: auto;
            font-size: 12px;
        }

        .form-divider::before,
        .form-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 45%;
            height: 1px;
            background: #ddd; /* Gardé */
        }

        .form-divider::before {
            left: 0; /* Gardé */
        }

        .form-divider::after {
            right: 0;
        }

        .phone-group {
            display: flex;
            width: 90%; /* Correspondre aux form-group */
            margin: 0 auto 10px; /* Ajuster marges */
            gap: 10px;
        }

        .country-code {
            width: 80px !important;
            flex-shrink: 0;
        }

        .terms-group {
            width: 90%;
            margin: 10px auto 15px; /* Ajuster marges */
            font-size: 13px;
        }

        .terms-group label {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            cursor: pointer;
        }

        .terms-group input[type="checkbox"] {
            margin-top: 2px; /* Ajuster alignement */
            transform: scale(0.9); /* Légèrement plus petit */
        }

        .terms-group a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-group a:hover {
            text-decoration: underline;
        }

        .success-message {
            text-align: center;
            padding: 2rem;
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .success-message i {
            font-size: 3rem;
            color: #2ECC71;
            margin-bottom: 1rem;
        }

        .success-message h3 {
            color: #2ECC71;
            margin-bottom: 0.5rem;
        }

        .success-message p {
            color: var(--text-light);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-row {
            display: flex;
            gap: 10px;
            width: 90%;
            margin: 0 auto 10px;
        }

        .form-row .form-group {
            flex: 1;
            margin: 0;
        }

        .form-group {
            margin-bottom: 10px; /* Rétablir marge originale */
        }

        .form-group input,
        .form-group select {
            height: 38px; /* Rétablir hauteur originale */
            font-size: 13px;
        }

        .phone-group {
            display: flex;
            gap: 10px;
            width: 90%;
            margin: 0 auto 10px; /* Rétablir marge originale */
        }

        .country-code {
            width: 80px !important;
            flex-shrink: 0;
        }

        .terms-group {
            margin: 10px auto 15px; /* Rétablir marge originale */
        }

        .terms-group span {
            font-size: 12px; /* Rétablir taille originale */
        }

        .login-button {
            /* Utiliser les styles généraux .login-button définis plus haut */
            /* margin: 12px auto; */
            height: 32px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 8px;
            }
        }

        /* --- Nettoyage des styles spécifiques #signup-form --- */
        /* Beaucoup de ces règles sont redondantes ou conflictuelles */
        /* Conserver seulement les ajustements nécessaires si le style général ne suffit pas */

        #signup-form .title {
            font-size: 18px; /* Garder si différent du .title général */
        }
        #signup-form .pro-button {
            padding: 6px 12px;
            margin: 8px auto;
            font-size: 13px;
            border-radius: 5px;
        }

        /* Utiliser les styles généraux pour .form-group, .form-row, .phone-group, .terms-group */

        /* Ajustement spécifique pour le bouton S'inscrire si nécessaire */
        #signup-form .login-button {
            /* Hérite de .login-button, ajuster si besoin */
             margin: 15px auto 15px; /* Marge standard + ajout marge basse */
        }

        /* --- Fin Nettoyage --- */

        /* Garder les styles originaux pour le formulaire de connexion */
        /* Ces règles semblent redondantes si les styles généraux sont corrects */
        /* #login-form .title,
        #login-form .form-group,
        #login-form .login-button {
            margin-bottom: 20px;
            font-size: initial;
        } */
        #login-form .title{
            font-size: 18px; /* Garder si différent du .title général */
        }
        /* #signup-form .title est déjà défini plus haut */

        #login-form .login-button {
            /* Hérite de .login-button, ajuster si besoin */
             margin: 25px auto; /* Marge standard */
             height: 35px; /* Hauteur standard */
             font-size: 14px; /* Taille standard */
        }

        .radio-group {
            display: flex;
            justify-content: center;
            gap: 20px; /* Plus d'espace */
            margin: 10px auto 12px; /* Ajuster marges */
            width: 90%;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            font-size: 14px; /* Taille standard */
            color: var(--text-dark); /* Utiliser variable */
            /* padding: 5px; */ /* Supprimer si non nécessaire */
        }

        .radio-label input[type="radio"] {
            margin: 0;
            cursor: pointer;
        }

        /* --- Encore des styles redondants pour #signup-form, à supprimer si possible --- */
        /* #signup-form .pro-button { ... } */
        /* #signup-form .form-group { ... } */
        /* #signup-form .form-group input { ... } */
        /* #signup-form .terms-group { ... } */
        /* #signup-form .terms-group span { ... } */
        /* #signup-form .login-button { ... } */

        .toggle-password {
            position: absolute;
            right: 12px; /* Un peu plus d'espace */
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9b9a9a;
            font-size: 16px;
        }

        .toggle-password:hover {
            color: var(--primary); /* Utiliser variable */
        }

        /* --- Styles finaux pour #signup-form, vérifier s'ils sont nécessaires --- */
        /* Ces règles semblent être une tentative de rétablir les styles généraux */
        /* Si les styles généraux sont corrects, ces règles peuvent être supprimées */
        /* #signup-form .form-group input,
        #signup-form .form-group select {
            height: 38px;
            font-size: 14px;
            padding: 0 12px;
        }

        #signup-form .radio-group {
            font-size: 14px;
        }

        #signup-form .terms-group {
            margin: 12px auto;
        }

        #signup-form .terms-group span {
            font-size: 12px;
        }

        #signup-form .login-button {
            height: 35px;
            font-size: 13px;
            padding: 0 15px;
        }
        */
                       <div class="terms-group">
                           <label>
                               <input type="checkbox" name="terms" required <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>> <!-- Maintien de la coche -->
                               <span>J'accepte les <a href="cgu.html" target="_blank">CGU</a> ainsi que la <a href="privacy.html" target="_blank">politique de confidentialité</a></span>
                           </label>
                           <span class="field-error"><?php echo $errors['terms'] ?? ''; ?></span>
                       </div>
       


    </style>
</head>
<body>
    <nav>
        <div class="logo">
            <img src="logo.png" alt="DocTaza">
            <div>TAZA</div>
        </div>
        <ul class="nav-links">
            <li><a href="accueil.php">Accueil</a></li> <!-- Lien vers .php -->
            <li><a href="#docteurs">Docteurs</a></li>
            <li><a href="#specialites">Spécialités</a></li>
            <li><a href="contact.php">Contact</a></li> <!-- Lien vers .php -->
        </ul>
    </nav>

    <section>
        <div class="left-section" id="left-section">

            <!-- Formulaire de Connexion -->
            <form method="post" id="login-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="title">Se connecter à DocTaza</div>
                <?php if (!empty($login_error)): ?>
                    <div class="error-message-php"> <!-- Utilisation de la classe CSS -->
                        <?php echo htmlspecialchars($login_error); ?>
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <input type="email" name="email_login" placeholder="Email" required class="<?php echo isset($errors['email_login']) ? 'input-error' : ''; ?>" value="<?php echo isset($_POST['email_login']) && !empty($login_error) ? htmlspecialchars($_POST['email_login']) : ''; ?>">
                    <span class="field-error"><?php echo $errors['email_login'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <input type="password" name="password_login" placeholder="Mot de passe" required class="<?php echo isset($errors['password_login']) ? 'input-error' : ''; ?>">
                    <span class="field-error"><?php echo $errors['password_login'] ?? ''; ?></span>
                    <i class="fas fa-eye toggle-password"></i>
                </div>
                <div class="forgot-password">
                    <a href="password_reset.php">Mot de passe oublié ?</a> <!-- Lien vers page de reset -->
                </div>
                <div><button class="login-button" type="submit" name="login">SE CONNECTER</button></div>
            </form>

            <!-- Formulaire d'Inscription Patient -->
            <form method="post" id="signup-form" style="display: none;" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

                <div class="title">Créer votre compte Patient</div>
                <div class="pro-button" id="pro-toggle">
                    Vous êtes professionnel de santé ?
                </div>
                <div class="form-divider">OU</div>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="femme" required <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'femme') ? 'checked' : ''; ?>>
                        Femme <!-- Valeur 'femme' pour JS/POST, sera converti en 'Femme' pour DB -->
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="homme" required <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'homme') ? 'checked' : ''; ?>>
                        Homme <!-- Valeur 'homme' pour JS/POST, sera converti en 'Homme' pour DB -->
                    </label>
                    <span class="field-error"><?php echo $errors['gender'] ?? ''; ?></span>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="nom" placeholder="Nom" required class="<?php echo isset($errors['nom']) ? 'input-error' : ''; ?>" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                        <span class="field-error"><?php echo $errors['nom'] ?? ''; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="text" name="prenom" placeholder="Prénom" required class="<?php echo isset($errors['prenom']) ? 'input-error' : ''; ?>" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                        <span class="field-error"><?php echo $errors['prenom'] ?? ''; ?></span>
                    </div>
                </div>
                <div class="form-group phone-group">
                    <select class="country-code" name="country_code" disabled> <!-- Désactivé car fixe pour l'instant -->
                        <option value="+212">+212</option>
                    </select>
                    <div style="flex-grow: 1;"> <!-- Wrapper pour que l'erreur soit sous le champ tel -->
                        <input type="tel" name="phone" placeholder="Numéro de mobile (ex: 6xxxxxxxx)" required pattern="[67][0-9]{8}" title="Format: 612345678 ou 712345678" class="<?php echo isset($errors['phone']) ? 'input-error' : ''; ?>" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        <span class="field-error"><?php echo $errors['phone'] ?? ''; ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <input type="email" name="mail" placeholder="Adresse email" required class="<?php echo isset($errors['mail']) ? 'input-error' : ''; ?>" value="<?php echo isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : ''; ?>">
                    <span class="field-error"><?php echo $errors['mail'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Mot de passe (min. 6 caractères)" required class="<?php echo isset($errors['password']) ? 'input-error' : ''; ?>"> <!-- Ne pas remettre la valeur du mot de passe -->
                    <span class="field-error"><?php echo $errors['password'] ?? ''; ?></span>
                    <i class="fas fa-eye toggle-password"></i>
                </div>
                <div class="terms-group">
                    <label>
                        <input type="checkbox" name="terms" required> <!-- La classe error n'est pas pertinente pour le placeholder ici -->
                        <span>J'accepte les <a href="cgu.html" target="_blank">CGU</a> ainsi que la <a href="privacy.html" target="_blank">politique de confidentialité</a></span>
                    </label>
                    <span class="field-error"><?php echo $errors['terms'] ?? ''; ?></span>
                </div>
                <?php if (!empty($signup_error)): ?>
                    <div class="error-message-php"> <!-- Utilisation de la classe CSS -->
                        <?php echo htmlspecialchars($signup_error); ?>
                    </div>
                <?php endif; ?>
                <div><button class="login-button" type="submit" name="signup">S'INSCRIRE</button></div>
            </form>

            <!-- Message de succès (géré par JS ci-dessous) -->
            <div id="success-message" class="success-message" style="display: none;">
                <i class="fas fa-check-circle"></i>
                <h3>Inscription réussie !</h3>
                <p>Votre compte a été créé avec succès.</p>
            </div>
        </div>
        <div class="right-section" id="right-section">
            <!-- Texte initial (sera modifié par JS) -->
            <h1>Bienvenue !</h1>
            <p>Pas encore de compte ?<br>Inscrivez-vous pour prendre rendez-vous.</p>
            <div class="signup-button" id="signup-button">S'inscrire</div>
        </div>
    </section>

    <script>
        const signupButton = document.getElementById('signup-button');
        const leftSection = document.getElementById('left-section');
        const rightSection = document.getElementById('right-section');
        const loginForm = document.getElementById('login-form');
        const signupForm = document.getElementById('signup-form');
        const successMessage = document.getElementById('success-message');
        const rightSectionH1 = rightSection.querySelector('h1');
        const rightSectionP = rightSection.querySelector('p');
        const proToggleButton = document.getElementById('pro-toggle');

        let isLoginView = true; // Commence en vue connexion par défaut

        function switchToSignupView() {
            // Animation pour écran large
            if (window.innerWidth > 768) {
                leftSection.classList.add('left-change');
                rightSection.classList.add('right-change');
            }

            // Cacher/afficher les formulaires
            loginForm.style.display = 'none';
            signupForm.style.display = 'block'; // Ou 'flex' si besoin
            successMessage.style.display = 'none'; // Cacher message succès au cas où

            // Mettre à jour le bouton et le texte de droite
            signupButton.textContent = 'Se connecter';
            rightSectionH1.textContent = 'Déjà inscrit ?';
            rightSectionP.innerHTML = 'Connectez-vous à votre compte<br>pour accéder à vos rendez-vous.'; // Utiliser innerHTML pour <br>
            isLoginView = false;
        }

        function switchToLoginView() {
             // Animation pour écran large
             if (window.innerWidth > 768) {
                leftSection.classList.remove('left-change');
                rightSection.classList.remove('right-change');
             }

            // Cacher/afficher les formulaires
            loginForm.style.display = 'block'; // Ou 'flex' si besoin
            signupForm.style.display = 'none';
            successMessage.style.display = 'none'; // Cacher message succès au cas où

            // Mettre à jour le bouton et le texte de droite
            signupButton.textContent = 'S\'inscrire';
            rightSectionH1.textContent = 'Bienvenue !';
            rightSectionP.innerHTML = 'Pas encore de compte ?<br>Inscrivez-vous pour prendre rendez-vous.';
            isLoginView = true;
        }

        signupButton.addEventListener('click', function() {
            if (isLoginView) {
                switchToSignupView();
            } else {
                switchToLoginView();
            }
        });

        proToggleButton.addEventListener('click', function() {
            // Rediriger vers la page d'inscription spécifique aux médecins
            window.location.href = 'inscription_medecin.php'; // Assurez-vous que ce fichier existe
        });

        // --- Initialisation de la vue et gestion du succès/erreur PHP ---
        <?php if ($signup_success): ?>
            // Si l'inscription PHP a réussi
            switchToSignupView(); // Assure que la section gauche est visible
            signupForm.style.display = 'none'; // Cache le formulaire d'inscription
            successMessage.style.display = 'block'; // Affiche le message de succès HTML/JS
            // Redirection vers l'accueil après un délai
            setTimeout(() => { window.location.href = 'accueil.php'; }, 3000); // 3 secondes
        <?php elseif (!empty($signup_error)): ?>
            // Si erreur d'inscription PHP
            switchToSignupView(); // Affiche le formulaire d'inscription (avec l'erreur PHP affichée)
        <?php elseif (!empty($login_error)): ?>
            // Si erreur de connexion PHP
            switchToLoginView(); // Affiche le formulaire de connexion (avec l'erreur PHP affichée)
        <?php else: ?>
            // Cas par défaut (premier chargement sans erreur/succès)
            switchToLoginView(); // Affiche la vue de connexion
        <?php endif; ?>

        // Gestion de l'affichage du mot de passe
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            // Correction: l'icône est après l'input dans le HTML modifié
            toggle.addEventListener('click', function() { // Ajouter l'event listener ici
             const input = this.closest('.form-group').querySelector('input[type="password"], input[type="text"]');
             if (input) {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
             }
        });
        });
    </script>
   

</body>
</html>

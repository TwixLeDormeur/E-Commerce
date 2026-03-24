<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Conditions Générales d'Utilisation</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .terms-container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 32px 28px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        }
        h1 {
            text-align: center;
            color: #1B4332;
            margin-bottom: 24px;
        }
        h2 {
            color: #1B4332;
            margin-top: 24px;
        }
        p, li {
            color: #333;
            font-size: 1.08rem;
            margin-bottom: 12px;
        }
        ul {
            margin-left: 20px;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="terms-container">
    <h1>Conditions Générales d'Utilisation</h1>
    <p>
        Les présentes conditions générales d'utilisation (CGU) régissent l'accès et l'utilisation du site Boutique Simple.
    </p>
    <h2>1. Objet</h2>
    <p>
        Le site permet aux utilisateurs de consulter et d’acheter des accessoires pour téléphone.
    </p>
    <h2>2. Inscription</h2>
    <p>
        L’inscription est nécessaire pour passer commande. Vous vous engagez à fournir des informations exactes et à les mettre à jour.
    </p>
    <h2>3. Commandes et Paiement</h2>
    <ul>
        <li>Les commandes sont payables en ligne via les moyens proposés.</li>
        <li>Une fois la commande validée, vous recevrez une confirmation par email.</li>
    </ul>
    <h2>4. Responsabilités</h2>
    <ul>
        <li>Vous êtes responsable de la confidentialité de vos identifiants.</li>
        <li>Le site ne saurait être tenu responsable en cas d’utilisation frauduleuse de votre compte.</li>
    </ul>
    <h2>5. Propriété intellectuelle</h2>
    <p>
        Tous les contenus du site (textes, images, logos) sont protégés et ne peuvent être utilisés sans autorisation.
    </p>
    <h2>6. Données personnelles</h2>
    <p>
        Vos données sont traitées conformément à notre <a href="privacy.php">politique de confidentialité</a>.
    </p>
    <h2>7. Modification des CGU</h2>
    <p>
        Les CGU peuvent être modifiées à tout moment. Les utilisateurs seront informés des changements majeurs.
    </p>
    <h2>8. Contact</h2>
    <p>
        Pour toute question, contactez-nous via le formulaire de <a href="contact.php">contact</a>.
    </p>
</div>
<?php include 'footer.php';
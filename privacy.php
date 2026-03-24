<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Politique de confidentialité</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .privacy-container {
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
<div class="privacy-container">
    <h1>Politique de confidentialité</h1>
    <p>
        Cette politique de confidentialité explique comment nous collectons, utilisons et protégeons vos informations personnelles lorsque vous utilisez notre site Boutique Simple.
    </p>
    <h2>1. Collecte des informations</h2>
    <p>
        Nous collectons les informations suivantes lors de votre inscription ou de l’utilisation de nos services :
    </p>
    <ul>
        <li>Nom d’utilisateur</li>
        <li>Adresse e-mail</li>
        <li>Adresse de livraison (lors d’une commande)</li>
        <li>Photo de profil (facultatif)</li>
        <li>Informations techniques (adresse IP, navigateur, etc.)</li>
    </ul>
    <h2>2. Utilisation des informations</h2>
    <p>
        Vos informations sont utilisées pour :
    </p>
    <ul>
        <li>Gérer votre compte et vos commandes</li>
        <li>Vous contacter en cas de besoin</li>
        <li>Améliorer nos services</li>
        <li>Respecter nos obligations légales</li>
    </ul>
    <h2>3. Partage des données</h2>
    <p>
        Vos données ne sont jamais vendues. Elles peuvent être partagées uniquement avec :
    </p>
    <ul>
        <li>Nos prestataires techniques (hébergement, paiement sécurisé, etc.)</li>
        <li>Les autorités compétentes en cas d’obligation légale</li>
    </ul>
    <h2>4. Sécurité</h2>
    <p>
        Nous mettons en œuvre des mesures de sécurité pour protéger vos données personnelles contre tout accès non autorisé.
    </p>
    <h2>5. Vos droits</h2>
    <p>
        Vous pouvez à tout moment accéder, corriger ou supprimer vos données personnelles en nous contactant via le formulaire de contact.
    </p>
    <h2>6. Contact</h2>
    <p>
        Pour toute question concernant la confidentialité, contactez-nous via le formulaire de <a href="contact.php">contact</a>.
    </p>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
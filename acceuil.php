<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = "Visiteur";
}

// Déconnexion
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Simple - Accueil</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <link rel="stylesheet" href="style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body {
            background: #f4f4f9;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 60px;
        }
        .hero-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            text-align: center;
            padding: 40px 10px 30px 10px;
            background: linear-gradient(135deg, #930707, #d00e2e 80%);
            width: 100%;
        }
        .hero-content {
            max-width: 600px;
            color: white;
            animation: titre 1.5s;
        }
        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            letter-spacing: 2px;
            color: #fff;
        }
        @keyframes titre {
            0% { transform: scale(0.5); opacity: 0.2; }
            100% { transform: scale(1); opacity: 1; }
        }
        .hero-content p {
            font-size: 1.25rem;
            margin-bottom: 22px;
        }
        .btn {
            display: inline-block;
            background: white;
            color: #d80e37;
            padding: 12px 32px;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 30px;
            transition: 0.3s;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.18);
        }
        .btn:hover {
            background: #d60c59;
            color: #fff;
            transform: scale(1.06);
            animation: vibre 1.2s linear infinite;
        }
        @keyframes vibre {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            padding: 20px 0 0 0;
        }
        .presentation {
            background: #fff;
            padding: 32px 24px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.10);
            width: 92%;
            max-width: 800px;
            text-align: center;
            margin-bottom: 40px;
        }
        .presentation h2 {
            color: #e80f21;
            margin-bottom: 16px;
        }
        .presentation ul {
            list-style-type: none;
            padding: 0;
            margin-bottom: 18px;
        }
        .presentation ul li {
            background: #dfffda;
            padding: 10px;
            margin: 10px 0;
            border-radius: 10px;
            font-size: 1.08rem;
        }
        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 1rem;
            width: 100%;
            margin-top: 30px;
        }
        @media (max-width: 700px) {
            .hero-content h1 { font-size: 2.1rem; }
            .presentation { padding: 18px 5px; }
            .container { padding: 10px 0 0 0; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <section class="hero-section">
        <div class="hero-content">
            <h1>Boutique Simple</h1>
            <p>Découvrez nos outils utiles pour téléphone</p>
            <a href="index.php" class="btn">Voir la boutique</a>
        </div>
    </section>
    <main class="container">
        <section class="presentation">
            <h2>Pourquoi avoir besoin des outils pour téléphone ?</h2>
            <p>Votre téléphone sans protection a une durabilité faible et sa batterie se vide rapidement. Nous proposons des outils utiles pour prolonger la vie de votre appareil au quotidien.</p>
            <h3>Les contenus de la boutique :</h3>
            <ul>
                <li>Protège vitre</li>
                <li>Batterie externe</li>
                <li>Câble USB-C</li>
                <li>Coque téléphone</li>
            </ul>
            <a href="index.php" class="btn">Voir la boutique</a>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>
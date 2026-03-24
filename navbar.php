<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['logout'])) {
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
    <title>Navbar</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            margin-top: 64px;
            background: #181818;
        }
        .navbar {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(90deg, #000 80%, #1B4332 100%);
            padding: 8px 24px;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }
        .navbar-logo {
            height: 48px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .navbar-left {
            display: flex;
            align-items: center;
        }
        .navbar-left a {
            color: #fff;
            text-decoration: none;
            margin-left: 14px;
            font-size: 26px;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            font-weight: bold;
            letter-spacing: 1px;
            transition: color 0.2s;
        }
        .navbar-left a:hover {
            color: #28a745;
        }
        .navbar-right {
            display: flex;
            align-items: center;
        }
        .navbar-right a {
            color: #fff;
            text-decoration: none;
            padding: 10px 22px;
            font-family: Arial, sans-serif;
            font-size: 17px;
            border-radius: 22px;
            margin-left: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .navbar-right a:hover, .navbar-right a.active-link {
            background: #28a745;
            color: #fff;
        }
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 10px;
            margin-left: 10px;
        }
        .hamburger span {
            width: 28px;
            height: 3px;
            background: #fff;
            margin: 3px 0;
            border-radius: 2px;
            transition: 0.4s;
        }
        @media screen and (max-width: 900px) {
            .navbar-left a {
                font-size: 20px;
            }
            .navbar-logo {
                height: 38px;
            }
            .navbar-right a {
                font-size: 15px;
                padding: 8px 12px;
            }
        }
        @media screen and (max-width: 700px) {
            .hamburger {
                display: flex;
            }
            .navbar-right {
                display: none;
                position: absolute;
                top: 64px;
                left: 0;
                width: 100%;
                background: #111;
                flex-direction: column;
                align-items: center;
                padding: 18px 0 12px 0;
                box-shadow: 0 4px 12px rgba(0,0,0,0.18);
            }
            .navbar-right.active {
                display: flex;
            }
            .navbar-right a {
                width: 100%;
                text-align: center;
                margin: 0;
                padding: 16px 0;
                border-radius: 0;
            }
            .navbar-right a:hover, .navbar-right a.active-link {
                background: #28a745;
                color: #fff;
            }
            .hamburger.active span:nth-child(1) {
                transform: rotate(-45deg) translate(-6px, 7px);
            }
            .hamburger.active span:nth-child(2) {
                opacity: 0;
            }
            .hamburger.active span:nth-child(3) {
                transform: rotate(45deg) translate(-6px, -7px);
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-left">
            <img src="images/Cube.jpg" alt="Logo" class="navbar-logo">
            <a href="acceuil.php">Boutique Simple</a>
        </div>
        <div class="hamburger" onclick="toggleMenu()" aria-label="Menu" tabindex="0">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="navbar-right">
            <?php
            $current = basename($_SERVER['PHP_SELF']);
            if (empty($_SESSION['username'])): ?>
                <a href="index.php" class="<?= $current == 'index.php' ? 'active-link' : '' ?>">Produits du site</a>
                <a href="acceuil.php" class="<?= $current == 'acceuil.php' ? 'active-link' : '' ?>">Accueil</a>
                <a href="connexion.php" class="<?= $current == 'connexion.php' ? 'active-link' : '' ?>">Se connecter</a>
                <a href="inscription.php" class="<?= $current == 'inscription.php' ? 'active-link' : '' ?>">S'inscrire</a>
            <?php else: ?>
                <a href="contact.php" class="<?= $current == 'contact.php' ? 'active-link' : '' ?>">Contact</a>
                <a href="index.php" class="<?= $current == 'index.php' ? 'active-link' : '' ?>">Produits</a>
                <a href="compte.php" class="<?= $current == 'compte.php' ? 'active-link' : '' ?>">Mon compte</a>
                <a href="?logout=true">Déconnexion</a>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function toggleMenu() {
            const hamburger = document.querySelector('.hamburger');
            const navbarRight = document.querySelector('.navbar-right');
            hamburger.classList.toggle('active');
            navbarRight.classList.toggle('active');
        }
        // Accessibilité : fermer le menu avec la touche Echap
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                document.querySelector('.navbar-right').classList.remove('active');
                document.querySelector('.hamburger').classList.remove('active');
            }
        });
    </script>
</body>
</html>
<?php
// Initialisation des variables pour gérer les erreurs
$errorMessage = '';
$inscription_reussie = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et nettoyage des données du formulaire
    $username = htmlspecialchars(trim($_POST['username'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm-password'] ?? '');

    // Vérification de la correspondance des mots de passe
    if ($password !== $confirmPassword) {
        $errorMessage = "Les mots de passe ne correspondent pas.";
    }
    // Vérification de la validité de l'email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Adresse email invalide.";
    }
    // Vérification de la longueur du mot de passe
    elseif (strlen($password) < 6) {
        $errorMessage = "Le mot de passe doit contenir au moins 6 caractères.";
    }
    // Vérification du format du nom d'utilisateur
    elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $errorMessage = "Le nom d'utilisateur doit faire entre 3 et 20 caractères et ne contenir que des lettres, chiffres ou _";
    }
    else {
        include 'bdd.php'; // Inclure la connexion à la base de données

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Vérification si l'email existe déjà
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $errorMessage = "Cet email est déjà utilisé.";
            } else {
                // Gestion de la photo de profil
                $profile_picture_path = null;
                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
                    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (in_array($_FILES['profile_picture']['type'], $allowed_types)) {
                        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
                        $file_name = uniqid('profile_') . '.' . $ext;
                        $upload_dir = 'uploads/';
                        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                        $profile_picture_path = $upload_dir . $file_name;
                        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture_path);
                    } else {
                        $errorMessage = "Format de photo non supporté (jpg, png, gif, webp uniquement).";
                    }
                }

                if (!$errorMessage) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password, profile_picture) VALUES (:username, :email, :password, :profile_picture)");
                    $stmt->bindParam(':username', $username);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':password', $hashedPassword);
                    $stmt->bindParam(':profile_picture', $profile_picture_path);

                    if ($stmt->execute()) {
                        $inscription_reussie = true;
                    } else {
                        $errorMessage = "Une erreur est survenue. Veuillez réessayer.";
                    }
                }
            }
        } catch (PDOException $e) {
            $errorMessage = "Erreur : " . htmlspecialchars($e->getMessage());
        }
        $conn = null;
    }
}

if ($inscription_reussie) {
    header("Location: connexion.php?register=success");
    exit();
}
?>
<!DOCTYPE HTML>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .signup-container {
            max-width: 420px;
            margin: 60px auto 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 32px 28px 24px 28px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        }
        h2 {
            text-align: center;
            color: #1B4332;
            margin-bottom: 24px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="email"], input[type="password"], input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 16px;
        }
        input[type="submit"] {
            width: 100%;
            background: #1B4332;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background: #28a745;
        }
        .error {
            color: #c0392b;
            text-align: center;
            margin-bottom: 18px;
            font-weight: bold;
        }
        @media (max-width: 500px) {
            .signup-container {
                padding: 18px 6px 12px 6px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="signup-container">
        <h2>Inscription</h2>
        <?php if ($errorMessage): ?>
            <p class="error"><?php echo $errorMessage; ?></p>
        <?php endif; ?>
        <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required pattern="^[a-zA-Z0-9_]{3,20}$" title="3-20 caractères, lettres, chiffres ou _">

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required minlength="6">

            <label for="confirm-password">Confirmer le mot de passe :</label>
            <input type="password" id="confirm-password" name="confirm-password" required minlength="6">

            <label for="profile_picture">Photo de profil :</label>
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

            <input type="submit" value="S'inscrire">
        </form>
        <p id="error-msg" class="error"></p>
    </div>
    <script>
        // Validation du formulaire côté client
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm-password").value;
            var errorMsg = document.getElementById("error-msg");
            if (password !== confirmPassword) {
                errorMsg.textContent = "Les mots de passe ne correspondent pas.";
                return false;
            }
            if (password.length < 6) {
                errorMsg.textContent = "Le mot de passe doit contenir au moins 6 caractères.";
                return false;
            }
            return true;
        }
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>
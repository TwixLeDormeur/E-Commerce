<?php
session_start();
include 'bdd.php';

if (!isset($_SESSION['username'])) {
    header("Location: connexion.php");
    exit();
}

$username = $_SESSION['username'];
$message = "";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT id, username, email, profile_picture FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "Utilisateur introuvable.";
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $newUsername = htmlspecialchars(trim($_POST['username']));
        $newEmail = htmlspecialchars(trim($_POST['email']));
        $newPassword = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
        $newProfilePicture = $user['profile_picture']; // Conserver la photo actuelle

        // Gestion du téléchargement de l'image
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
            $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
            $fileName = $_FILES['profile_picture']['name'];
            $fileSize = $_FILES['profile_picture']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5 Mo

            if (in_array($fileExtension, $allowedExtensions) && $fileSize <= $maxFileSize) {
                $uploadDir = "uploads/";
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newProfilePicture = $uploadDir . uniqid('profile_', true) . '.' . $fileExtension;
                if (move_uploaded_file($fileTmpPath, $newProfilePicture)) {
                    $message .= "<p style='color: green;'>Image uploadée avec succès.</p>";
                } else {
                    $message .= "<p style='color: red;'>Erreur lors du téléchargement de l'image.</p>";
                }
            } else {
                $message .= "<p style='color: red;'>L'image n'est pas valide. Taille trop grande ou format incorrect.</p>";
            }
        }

        // Vérification du format du nom d'utilisateur
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $newUsername)) {
            $message .= "<p style='color: red;'>Le nom d'utilisateur doit faire entre 3 et 20 caractères et ne contenir que des lettres, chiffres ou _</p>";
        }
        // Vérification de la validité de l'email
        elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $message .= "<p style='color: red;'>Adresse email invalide.</p>";
        } else {
            // Vérifier si l'email est déjà utilisé par un autre utilisateur
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
            $stmt->bindParam(':email', $newEmail);
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $message .= "<p style='color: red;'>Cet email est déjà utilisé par un autre compte.</p>";
            } else {
                // Mise à jour des informations dans la base de données
                $sql = "UPDATE users SET username = :username, email = :email, profile_picture = :profile_picture"
                     . ($newPassword ? ", password = :password" : "")
                     . " WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':username', $newUsername);
                $stmt->bindParam(':email', $newEmail);
                $stmt->bindParam(':profile_picture', $newProfilePicture);
                if ($newPassword) {
                    $stmt->bindParam(':password', $newPassword);
                }
                $stmt->bindParam(':id', $user['id']);
                $stmt->execute();

                // Mise à jour de la session
                $_SESSION['username'] = $newUsername;
                $_SESSION['email'] = $newEmail;

                $message .= "<p style='color: green;'>Informations mises à jour avec succès.</p>";

                // Rafraîchir les infos utilisateur pour affichage
                $stmt = $conn->prepare("SELECT id, username, email, profile_picture FROM users WHERE id = :id");
                $stmt->bindParam(':id', $user['id']);
                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
    }
} catch (PDOException $e) {
    $message .= "<p style='color: red;'>Erreur PDO : " . htmlspecialchars($e->getMessage()) . "</p>";
}

$conn = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
    <link rel="stylesheet" href="styles1.css">
</head>
<body class="profile-body">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="profile-container">
        <h2>Mon profil</h2>
        <?php if (!empty($message)) echo $message; ?>
        <form action="compte.php" method="POST" enctype="multipart/form-data" autocomplete="off">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required pattern="^[a-zA-Z0-9_]{3,20}$" title="3-20 caractères, lettres, chiffres ou _">

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>

            <label for="password">Nouveau Mot de Passe :</label>
            <input type="password" id="password" name="password" placeholder="Laisser vide pour ne pas changer">

            <label for="profile_picture">Photo de Profil :</label>
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

            <input type="submit" value="Mettre à jour">
        </form>

        <?php if ($user['profile_picture']): ?>
            <h3>Votre photo de profil actuelle :</h3>
            <img src="<?= htmlspecialchars($user['profile_picture']); ?>" alt="Photo de profil">
        <?php endif; ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
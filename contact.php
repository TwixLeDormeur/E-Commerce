<?php
session_start();

$name = $email = $message = "";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $message = htmlspecialchars(trim($_POST["message"] ?? ""));

    // Validation simple
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {
        // Envoi du mail (à personnaliser selon ton hébergeur)
        $to = "ton.email@domaine.com"; // Remplace par ton adresse
        $subject = "Nouveau message de contact";
        $body = "Nom: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email";

        if (mail($to, $subject, $body, $headers)) {
            $success = "Votre message a bien été envoyé !";
            $name = $email = $message = "";
        } else {
            $error = "Erreur lors de l'envoi. Merci de réessayer plus tard.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-container { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 12px; padding: 32px 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.10);}
        .contact-container h2 { text-align: center; color: #1B4332; margin-bottom: 24px;}
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #333;}
        input[type="text"], input[type="email"], textarea {
            width: 100%; padding: 10px 12px; margin-bottom: 18px; border: 1px solid #bbb; border-radius: 6px; font-size: 16px;
        }
        textarea { min-height: 100px; }
        input[type="submit"] {
            width: 100%; background: #1B4332; color: #fff; border: none; padding: 12px; border-radius: 6px; font-size: 17px; font-weight: bold; cursor: pointer; transition: background 0.2s;
        }
        input[type="submit"]:hover { background: #28a745; }
        .success { color: #28a745; text-align: center; margin-bottom: 18px; font-weight: bold;}
        .error { color: #c0392b; text-align: center; margin-bottom: 18px; font-weight: bold;}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="contact-container">
    <h2>Contact</h2>
    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php elseif ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="post" action="contact.php" autocomplete="off">
        <label for="name">Nom :</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

        <label for="message">Message :</label>
        <textarea id="message" name="message" required><?= htmlspecialchars($message) ?></textarea>

        <input type="submit" value="Envoyer">
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
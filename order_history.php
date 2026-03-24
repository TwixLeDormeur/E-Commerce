<?php
session_start();
include 'bdd.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    echo "Utilisateur non connecté.";
    exit;
}

// Récupérer le nom d'utilisateur depuis la session
$username = $_SESSION['username'];

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer l'ID utilisateur basé sur le nom d'utilisateur
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && isset($user['id'])) {
        $user_id = $user['id'];
        // Utilisez $user_id pour la suite de votre code
        // Exemple :
        // echo "ID utilisateur : " . $user_id;
    } else {
        echo "Utilisateur introuvable.";
        exit;
    }
} catch (PDOException $e) {
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    exit;
}
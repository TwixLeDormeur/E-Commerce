<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

include 'bdd.php';

$products = [];
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, name, price FROM products");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $prod) {
        $products[$prod['id']] = $prod;
    }
} catch (PDOException $e) {
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf_token)) {
        echo "<p style='color: red; text-align: center;'>Token CSRF invalide. Veuillez réessayer.</p>";
        exit;
    }

    $adresse = trim($_POST['adresse'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';

    // Validation des champs
    if (empty($adresse)) {
        echo "<p style='color: red; text-align: center;'>Veuillez entrer une adresse de livraison.</p>";
        exit;
    }

    if (!in_array($payment_method, ['credit_card', 'paypal'])) {
        echo "<p style='color: red; text-align: center;'>Méthode de paiement invalide.</p>";
        exit;
    }

    // Calcul du total et détail des articles
    $cart_items = $_SESSION['cart'];
    $order_items = [];
    $total = 0;
    foreach ($cart_items as $id) {
        if (isset($products[$id])) {
            $order_items[] = [
                'id' => $id,
                'name' => $products[$id]['name'],
                'price' => $products[$id]['price']
            ];
            $total += $products[$id]['price'];
        }
    }

    // Générer un ID de commande unique
    $order_id = uniqid('order_');

    // Sauvegarder la commande dans un fichier (simulation d'une base de données)
    $order_data = [
        'order_id' => $order_id,
        'adresse' => $adresse,
        'payment_method' => $payment_method,
        'items' => $order_items,
        'total' => $total,
        'date' => date('Y-m-d H:i:s')
    ];

    // Invalidation du CSRF token pour éviter double soumission
    unset($_SESSION['csrf_token']);

    file_put_contents("orders.txt", json_encode($order_data) . "\n", FILE_APPEND);

    // Vider le panier après la commande
    unset($_SESSION['cart']);

    // Affichage de confirmation
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Commande confirmée</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="styles1.css">
    </head>
    <body class="confirmation-body">
        <div class="confirmation">
            <h1>Merci pour votre commande !</h1>
            <p>Votre commande a été enregistrée avec succès.</p>
            <div class="order-id">Numéro de commande : <strong><?= htmlspecialchars($order_id) ?></strong></div>
            <p><a href="index.php" class="btn">Retour à l'accueil</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
} else {
    header("Location: checkout.php");
    exit;
}
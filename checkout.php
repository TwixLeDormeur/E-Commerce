<?php
session_start();
include 'bdd.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, name, price FROM products");
    $products = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $prod) {
        $products[$prod['id']] = $prod;
    }
} catch (PDOException $e) {
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    exit;
}

// Génération du token CSRF et stockage en session pour vérification côté process_order.php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalisation de l'Achat</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles1.css">
</head>
<body class="checkout-body">
</head>
<body>

<h1 id="checkout-title">Finalisation de l'Achat</h1>

<?php if (!empty($cart_items)): ?>
    <div class="order-summary">
        <h2 style="color:#fff; font-size:22px; margin-bottom:10px;">Résumé de votre commande</h2>
        <ul>
            <?php
            $total = 0;
            foreach ($cart_items as $id => $qty) {
                if (!isset($products[$id])) {
                    continue;
                }

                $prod = $products[$id];
                $line_total = $prod['price'] * $qty;
                $total += $line_total;
                echo '<li><span>' . htmlspecialchars($prod['name']) . ' x ' . (int)$qty . '</span><span>€' . number_format($line_total, 2, ',', ' ') . '</span></li>';
            }
            ?>
        </ul>
        <div class="total">Total : €<?php echo number_format($total, 2, ',', ' '); ?></div>
    </div>

    <form method="post" action="process_order.php" autocomplete="off" class="checkout-form">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

        <label for="adresse">Adresse de livraison :</label>
        <input type="text" id="adresse" name="adresse" placeholder="Entrez votre adresse complète" required>

        <label for="payment">Méthode de paiement :</label>
        <select id="payment" name="payment_method" required>
            <option value="">-- Choisissez --</option>
            <option value="credit_card">Carte de Crédit</option>
            <option value="paypal">PayPal</option>
        </select>

        <button type="submit">Finaliser l'Achat</button>
    </form>
<?php else: ?>
    <p>Votre panier est vide.</p>
<?php endif; ?>

</body>
</html>
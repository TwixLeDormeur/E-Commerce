<?php
session_start();

include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les produits depuis la base de données
    $stmt = $pdo->query("SELECT id, name, image, video, price FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;

if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

if (isset($_POST['update_quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: cart.php");
    exit;
}

if (isset($_POST['remove_item'])) {
    $item_id = (int)$_POST['item_id'];
    unset($_SESSION['cart'][$item_id]);
    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles1.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <h1 class="panier">Mon Panier 🛒</h1>

    <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th>Images</th>
                    <th>Nom de Produits</th>
                    <th>Prix</th>
                    <th>Actions</th>

                </tr>
            </thead>
        <tbody>
            <?php foreach ($cart_items as $item_id => $quantity): ?>
                <?php
                $productMatches = array_values(array_filter($products, function($prod) use ($item_id) {
                    return $prod['id'] == $item_id;
                }));
                if (count($productMatches) === 0) {
                    continue;
                }
                $product = $productMatches[0];
                $total += $product['price'] * $quantity;
                ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="100"></td>
                    <td><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $quantity; ?>)</td>
                    <td>€<?php echo htmlspecialchars($product['price'] * $quantity); ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?php echo $item_id; ?>">
                            <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1" style="width: 60px;">
                            <button type="submit" name="update_quantity">Mettre à jour</button>
                        </form>
                            <form method="post" style="display:inline;">
                            <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                            <button type="submit" name="remove_item">Supprimer</button>
                        </form>  
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Total: €<?php echo $total; ?></p>
    <form method="post">
        <button type="submit" name="clear_cart">Vider le Panier</button>
    </form>
    <form method="get" action="checkout.php">
        <button type="submit">Finaliser le Panier</button>
    </form>

    <?php else: ?>
        <p style="text-align: center;" class="vide">Oh non ton panier est vide 😓</p>
    <?php endif; ?>

    <a href="index.php" class="rac">Retourner au catalogue</a>
    <?php include 'footer.php'; ?>

</body>
</html>
<?php
session_start();

// Liste des produits (à adapter selon ta base de données si besoin)
$products = [
    ["id" => 1, "name" => "Protège vitre", "image" => "images/image.jpg", "price" => 25],
    ["id" => 2, "name" => "Câble USB-C", "image" => "images/USBC.jpg", "price" => 35],
    ["id" => 3, "name" => "Chargeur", "image" => "images/Chargeur.jpg", "price" => 20],
    ["id" => 4, "name" => "Coque téléphone", "image" => "images/Coque.jpg", "price" => 15],
    ["id" => 5, "name" => "Batterie externe", "image" => "images/Batterie.jpg", "price" => 14],
];

// Initialisation du panier
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['cart_quantities'])) $_SESSION['cart_quantities'] = [];

// Ajout au panier
if (isset($_POST['add_to_cart'])) {
    $id = intval($_POST['product_id']);
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
        $_SESSION['cart_quantities'][$id] = 1;
    } else {
        $_SESSION['cart_quantities'][$id]++;
    }
    header("Location: Catalogue.php");
    exit;
}

// Vider le panier
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_quantities'] = [];
    header("Location: Catalogue.php");
    exit;
}

// Supprimer un produit du panier
if (isset($_POST['remove_item'])) {
    $id = intval($_POST['remove_item']);
    if (($key = array_search($id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        unset($_SESSION['cart_quantities'][$id]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: Catalogue.php");
    exit;
}

// Modifier la quantité d'un produit
if (isset($_POST['update_quantity']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $qty = max(1, intval($qty));
        $_SESSION['cart_quantities'][$id] = $qty;
    }
    header("Location: Catalogue.php");
    exit;
}

// Préparation des données du panier
$cart_items = $_SESSION['cart'];
$cart_quantities = $_SESSION['cart_quantities'];
$total = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .catalogue-container {
            max-width: 1100px;
            margin: 40px auto 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 32px 28px 24px 28px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        }
        .catalogue-title {
            text-align: center;
            color: #1B4332;
            margin-bottom: 24px;
            font-size: 2.2rem;
        }
        .products-list {
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
            justify-content: center;
            margin-bottom: 40px;
        }
        .product-card {
            background: #f8f8f8;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            padding: 18px 16px;
            width: 210px;
            text-align: center;
            transition: box-shadow 0.2s;
        }
        .product-card:hover {
            box-shadow: 0 6px 18px rgba(27,67,50,0.13);
        }
        .product-card img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .product-card h3 {
            font-size: 1.15rem;
            color: #1B4332;
            margin-bottom: 8px;
        }
        .product-card .price {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .product-card form button {
            background: #1B4332;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .product-card form button:hover {
            background: #28a745;
        }
        .cart-section {
            margin-top: 40px;
            background: #f4f4f4;
            border-radius: 10px;
            padding: 24px 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .cart-section h2 {
            color: #1B4332;
            margin-bottom: 18px;
        }
        .cart-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px 0;
        }
        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }
        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 5px;
            margin-right: 12px;
        }
        .cart-details {
            flex-grow: 1;
        }
        .cart-name {
            font-weight: bold;
            color: #1B4332;
        }
        .cart-price {
            color: #28a745;
        }
        .cart-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .cart-actions button, .cart-actions input[type="submit"] {
            background: #d00e2e;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 16px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .cart-actions button:hover, .cart-actions input[type="submit"]:hover {
            background: #930707;
        }
        .cart-total {
            text-align: right;
            font-size: 1.2rem;
            font-weight: bold;
            color: #1B4332;
            margin-top: 18px;
        }
        .checkout-btn {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 22px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 18px;
            float: right;
        }
        .checkout-btn:hover {
            background: #1B4332;
        }
        .empty-cart {
            text-align: center;
            color: #d00e2e;
            font-weight: bold;
            margin: 18px 0;
        }
        @media (max-width: 900px) {
            .products-list { flex-direction: column; align-items: center; }
            .product-card { width: 90%; }
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="catalogue-container">
    <div class="catalogue-title">Catalogue des produits</div>
    <div class="products-list">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <div class="price">€<?= number_format($product['price'], 2, ',', ' ') ?></div>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" name="add_to_cart">Ajouter au panier</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-section">
        <h2>Mon Panier 🛒</h2>
        <?php if (!empty($cart_items)): ?>
            <form method="post">
                <ul class="cart-list">
                    <?php foreach ($cart_items as $item_id): ?>
                        <?php
                        $product = array_filter($products, fn($prod) => $prod['id'] == $item_id);
                        $product = array_values($product)[0];
                        $qty = $cart_quantities[$item_id] ?? 1;
                        $line_total = $product['price'] * $qty;
                        $total += $line_total;
                        ?>
                        <li class="cart-item">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <div class="cart-details">
                                <span class="cart-name"><?= htmlspecialchars($product['name']) ?></span><br>
                                <span class="cart-price">€<?= number_format($product['price'], 2, ',', ' ') ?> x </span>
                                <input type="number" name="quantities[<?= $item_id ?>]" value="<?= $qty ?>" min="1" style="width:50px;">
                                <span>= €<?= number_format($line_total, 2, ',', ' ') ?></span>
                            </div>
                            <!-- Bouton supprimer en dehors du formulaire principal -->
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="cart-total">Total : €<?= number_format($total, 2, ',', ' ') ?></div>
                <div class="cart-actions">
                    <button type="submit" name="update_quantity" class="update-btn">Mettre à jour les quantités</button>
                    <button type="submit" name="clear_cart">Vider le panier</button>
                </div>
            </form>
            <?php foreach ($cart_items as $item_id): ?>
                <form method="post" style="display:inline;">
                    <button type="submit" name="remove_item" value="<?= $item_id ?>" title="Supprimer">Supprimer <?= htmlspecialchars($products[$item_id-1]['name']) ?></button>
                </form>
            <?php endforeach; ?>
            <form action="checkout.php" method="post">
                <input type="hidden" name="total" value="<?= $total ?>">
                <button type="submit" class="checkout-btn">Procéder au paiement</button>
            </form>
        <?php else: ?>
            <div class="empty-cart">Votre panier est vide.</div>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
<?php
session_start();

include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $priceQuery = $pdo->query("SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products");
    $priceResult = $priceQuery->fetch(PDO::FETCH_ASSOC);
    $minPrice = $priceResult['min_price'] ?? 0;
    $maxPrice = $priceResult['max_price'] ?? 35.00;

    $filters = [];
    $sql = "SELECT id, name, image, video, price, type FROM products WHERE 1=1";
    $params = [];

    $filterConditions = [];
    if (isset($_GET['filter_php'])) {
        $filterConditions[] = "type = 'PHP'";
    }
    if (isset($_GET['filter_css'])) {
        $filterConditions[] = "type = 'CSS'";
    }
    if (isset($_GET['filter_js'])) {
        $filterConditions[] = "type = 'JS'";
    }
    if (isset($_GET['filter_mysql'])) {
        $filterConditions[] = "type = 'MySQL'";
    }


    if(!empty($filterConditions)) {
        $sql .= " AND (" . implode(" OR ", $filterConditions) . ")";
    }
    
    if (isset($_GET['price_min']) && isset($_GET['price_max'])) {
        $min_price = filter_input(INPUT_GET, 'price_min', FILTER_VALIDATE_FLOAT);
        $max_price = filter_input(INPUT_GET, 'price_max', FILTER_VALIDATE_FLOAT);
        if ($min_price !== false && $max_price !== false) {
            $sql .= " AND price BETWEEN ? AND ?";
            $params[] = $min_price;
            $params[] = $max_price;
        }
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    exit;
}


if (isset($_POST['add_to_cart'])) {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($product_id !== false) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        header("Location: cart.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue de Produits</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles1.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="catalogue-container">
    <h1 class="header">Catalogue de Produits</h1>
    <form method="get" class="filter-form" style="text-align:center;margin:20px 0;">
        <label><input type="checkbox" name="filter_php" value="1" <?php echo isset($_GET['filter_php']) ? 'checked' : ''; ?>> PHP</label>
        <label><input type="checkbox" name="filter_css" value="1" <?php echo isset($_GET['filter_css']) ? 'checked' : ''; ?>> CSS</label>
        <label><input type="checkbox" name="filter_js" value="1" <?php echo isset($_GET['filter_js']) ? 'checked' : ''; ?>> JS</label>
        <label><input type="checkbox" name="filter_mysql" value="1" <?php echo isset($_GET['filter_mysql']) ? 'checked' : ''; ?>> MySQL</label>
        <br>
        <label>Prix min : <input type="number" name="price_min" step="0.01" value="<?php echo htmlspecialchars($_GET['price_min'] ?? $minPrice); ?>"></label>
        <label>Prix max : <input type="number" name="price_max" step="0.01" value="<?php echo htmlspecialchars($_GET['price_max'] ?? $maxPrice); ?>"></label>
        <button type="submit" style="margin-left:12px;">Filtrer</button>
    </form>
    <div class="product-list">
    <?php foreach ($products as $product): ?>
        <div class="product-item">
    <a href="product-detail.php?id=<?php echo htmlspecialchars($product['id']); ?>">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    </a>
    <p>Prix: €<?php echo htmlspecialchars($product['price']); ?></p>
    <form method="post">
        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
        <button type="submit" name="add_to_cart">Ajouter au Panier</button>
    </form>
</div>
    <?php endforeach; ?>
</div>

</div>

<a href="cart.php" class="checkout-button">Voir le Panier</a>

<?php include 'footer.php'; ?>



</body>
</html>
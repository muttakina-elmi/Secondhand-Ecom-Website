<?php
include('../db.php');
error_reporting(E_ALL);

session_start();


ini_set('display_errors', 1);


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT p.*, u.name AS seller_name, c.name AS category_name
                        FROM products p
                        JOIN users u ON p.user_id = u.id
                        JOIN categories c ON p.category_id = c.id
                        WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
    <link rel="stylesheet" href="elmi-style.css">
</head>
<body>
<div class="container">
    <?php if($product): ?>
        <h2><?php echo htmlspecialchars($product['title']); ?></h2>
        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="...">

        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <p><strong>Price:</strong> BDT <?php echo htmlspecialchars($product['price']); ?></p>
        <p><strong>Condition:</strong> <?php echo htmlspecialchars($product['condition']); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
        <p><strong>Seller:</strong> <?php echo htmlspecialchars($product['seller_name']); ?></p>

        <!-- Add to Cart button (redirects to add_to_cart.php) -->
        <a href="../akhi/add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn">Add to Cart</a>
        <a href="../akhi/cart.php" class="btn secondary">View Cart</a>
    <?php else: ?>
        <p>Product not found.</p>
    <?php endif; ?>

    <br><br>
    <a href="products.php" class="btn back">← Back to Products</a>
</div>
</body>
</html>

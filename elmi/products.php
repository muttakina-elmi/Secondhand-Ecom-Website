<?php
include('../db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$result = $conn->query("SELECT p.*, u.name AS seller_name, c.name AS category_name 
                        FROM products p
                        JOIN users u ON p.user_id = u.id
                        JOIN categories c ON p.category_id = c.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="elmi-style.css">
  
</head>
<body>

<h1>Available Products</h1>

<div class="product-grid">
<?php if($result && $result->num_rows > 0): ?>
    <?php while($product = $result->fetch_assoc()): ?>
        <div class="card">
            <!-- Adjusted path for images folder -->
           <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="...">
            <h3><?php echo htmlspecialchars($product['title']); ?></h3>
            <p>Price: BDT <?php echo htmlspecialchars($product['price']); ?></p>
            <p>Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
            <a href="product_detail.php?id=<?php echo $product['id']; ?>">View Details</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No products found.</p>
<?php endif; ?>
</div>

</body>
</html>

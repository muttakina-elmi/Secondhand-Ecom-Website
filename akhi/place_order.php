<?php
include('../db.php');
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_id = $_SESSION['user_id'];
$total = 0;


$items = $conn->query("SELECT cart.product_id, cart.quantity, products.price 
                       FROM cart 
                       JOIN products ON cart.product_id=products.id 
                       WHERE cart.user_id=$user_id");

while ($row = $items->fetch_assoc()) {
    $total += $row['price'] * $row['quantity'];
}


$conn->query("INSERT INTO orders (user_id, total_price, status) VALUES ($user_id, $total, 'pending')");
$order_id = $conn->insert_id;


$items = $conn->query("SELECT cart.product_id, cart.quantity, products.price 
                       FROM cart 
                       JOIN products ON cart.product_id=products.id 
                       WHERE cart.user_id=$user_id");

while ($row = $items->fetch_assoc()) {
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) 
                  VALUES ($order_id, {$row['product_id']}, {$row['quantity']}, {$row['price']})");
}


$conn->query("DELETE FROM cart WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Placed</title>
    <link rel="stylesheet" href="akhi-style.css">
</head>
<body>
    <div class="container">
        <h2>Order Placed Successfully!</h2>
        <p>Your Order ID is: <strong><?php echo $order_id; ?></strong></p>

        <a href="../tushin/order_history.php" class="btn">Go to Order History</a>
        <a href="../index.php" class="btn secondary">Continue Shopping</a>
    </div>
</body>
</html>

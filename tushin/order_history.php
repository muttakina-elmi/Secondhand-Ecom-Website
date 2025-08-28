<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../db.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link rel="stylesheet" href="tushin-style.css">
</head>
<body>
    <header>
        <h1>Your Order History</h1>
    </header>

    <main>
        <section class="orders-container">
            <?php
        
        
         
            if ($result->num_rows > 0) {
                
while($order = $result->fetch_assoc()) {
    echo '<div class="order-card">';

    // Order header
    echo '<div class="order-header">';
    echo '<span>Order #' . $order['id'] . '</span>';
    echo '<span class="status ' . strtolower($order['status']) . '">' . $order['status'] . '</span>';
    echo '</div>';

  
    $order_id = $order['id'];
    $items_result = $conn->query("
        SELECT oi.quantity, oi.price, p.title 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = $order_id
    ");

    echo '<div class="order-details">';
    echo '<p><strong>Items:</strong></p>';
    echo '<ul>';
    while($item = $items_result->fetch_assoc()) {
        echo '<li>' . htmlspecialchars($item['title']) . ' x ' . $item['quantity'] . ' - Tk' . number_format($item['price'], 2) . '</li>';
    }
    echo '</ul>';

    // Total price
    echo '<p><strong>Total Price:</strong> Tk' . number_format($order['total_price'], 2) . '</p>';

    // Order date
    echo '<p><strong>Date:</strong> ' . date('Y-m-d', strtotime($order['created_at'])) . '</p>';
    echo '</div>'; 

    echo '</div>'; 
}

            } else {
               
                echo "<p style='text-align:center;'>No orders found.</p>";
            }
            ?>
        </section>
    </main>
</body>
</html>

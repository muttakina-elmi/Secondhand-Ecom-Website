<?php include('../db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="akhi-style.css">
</head>
<body>
    <h2>Checkout</h2>
    <div class="auth-container">
        <form method="post" action="place_order.php">
            <label>Phone:</label>
            <input type="text" name="phone" required>

            <label>Delivery Address:</label>
            <textarea name="address" required></textarea>

            <input type="submit" value="Place Order">
        </form>

        <br>
      
    </div>
</body>
</html>

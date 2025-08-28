<?php 
include('../db.php'); 
session_start();
?>
<!DOCTYPE html>
<html>
<head><title>My Cart</title>
 <link rel="stylesheet" href="akhi-style.css">
</head>
<body>
  <h2>Your Cart</h2>
  <form action="update_cart.php" method="post">
  <table border="1">
    <tr><th>Product</th><th>Quantity</th><th>Price</th><th>Remove</th></tr>
    <?php
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT cart.id, products.title, products.price, cart.quantity 
                            FROM cart 
                            JOIN products ON cart.product_id=products.id 
                            WHERE cart.user_id=$user_id");

    $total = 0;
    while ($row = $result->fetch_assoc()) {
        $line_total = $row['price'] * $row['quantity'];
        $total += $line_total;
        echo "<tr>
               <td>{$row['title']}</td>
                <td><input type='number' name='qty[{$row['id']}]' value='{$row['quantity']}' min='1'></td>
                <td>\${$line_total}</td>
                <td><a href='remove_from_cart.php?id={$row['id']}'>X</a></td>
              </tr>";
    }
    ?>
  </table>
  <p>Total: $<?php echo $total; ?></p>
  Changed quantity?<input type="submit" value="Update Cart">
  </form>
  <br><a href="checkout.php" class='checkout-btn'>Proceed to Checkout</a>
  <br> 
    <a href="../elmi/products.php" class="btn back">← Back to Products</a>

</body>
</html>

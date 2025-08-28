<?php
include('../db.php');

foreach ($_POST['qty'] as $id => $qty) {
    $conn->query("UPDATE cart SET quantity=$qty WHERE id=$id");
}
header("Location: cart.php");

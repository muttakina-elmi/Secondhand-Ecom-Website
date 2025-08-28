<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="raka-style.css">

</head>
<body>
<div class="profile-container">
    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
    <p>Manage your account below:</p>

    <div class="profile-actions">
        <a href="edit_profile.php" class="btn">Edit Information</a>
        <a href="../tushin/order_history.php" class="btn">View Orders</a>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>
</div>
</body>
</html>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "E-com");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
$user_id = $_SESSION['user_id'];


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id AND user_id = $user_id");
    header("Location: dashboard.php");
    exit();
}

$result = $conn->query("SELECT * FROM products WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="rifa-style.css">
</head>
<body>
<div class="profile-container">
    <h2>Seller Dashboard</h2>
    <div class="profile-actions">
        <a href="products.html" class="addbtn">➕ Add New Product</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Condition</th>
                <th>Category</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td data-label="ID"><?php echo $row['id']; ?></td>
                <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                <td data-label="Description"><?php echo htmlspecialchars($row['description']); ?></td>
                <td data-label="Price"><?php echo $row['price']; ?></td>
                <td data-label="Condition"><?php echo ucfirst($row['condition']); ?></td>
                <td data-label="Category"><?php echo $row['category_id']; ?></td>
                <td data-label="Image"><img src="../<?php echo $row['image_url']; ?>" alt="Product Image"></td>
                <td data-label="Actions">
                   
                  <a href="update.php?id=<?php echo $row['id']; ?>" class="btn">Update</a>
                  <a href="dashboard.php?delete=<?php echo $row['id']; ?>" class="btn logout" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
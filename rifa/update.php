<?php
$conn = new mysqli("localhost", "root", "", "E-com");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $condition = $_POST['condition'];
    $cat_id = $_POST['category_id'];
    $image = $_POST['image_url'];

    $sql = "UPDATE products 
            SET title='$title', description='$desc', price='$price', condition='$condition', category_id='$cat_id', image_url='$image'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Product updated successfully! <a href='dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
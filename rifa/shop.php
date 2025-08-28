<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();
$user_id = $_SESSION['user_id'];


$conn = new mysqli("localhost", "root", "", "E-com");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $condition = $_POST['condition'];
    $cat_id = $_POST['category_id'];
    $image = $_POST['image_url'];
   

    $sql = "INSERT INTO products (user_id,title,description,price,condition,category_id,image_url) 
            VALUES ('$user_id','$title','$desc','$price','$condition','$cat_id','$image')";

    if ($conn->query($sql) === TRUE) {
        echo "Product added successfully!";
    } else {
        echo " Error: " . $conn->error;
    }
}


?>
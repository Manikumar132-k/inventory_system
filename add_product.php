<?php
include 'db.php';

$product_name = $_POST['product_name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock_quantity = $_POST['stock_quantity'];

$sql = "INSERT INTO products (product_name, category, price, stock_quantity)
        VALUES ('$product_name', '$category', '$price', '$stock_quantity')";

if ($conn->query($sql) === TRUE) {
    echo "Product Added Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
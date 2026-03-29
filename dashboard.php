<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

/* ---------------- ADD PRODUCT ---------------- */
if(isset($_POST['add_product'])){

    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];

    $sql = "INSERT INTO products (product_name, category, price, stock_quantity)
            VALUES ('$product_name', '$category', '$price', '$stock_quantity')";

    $conn->query($sql);
}

/* ---------------- RECORD SALE ---------------- */
if(isset($_POST['record_sale'])){

    $product_id = $_POST['product_id'];
    $quantity_sold = $_POST['quantity_sold'];
    $sale_date = $_POST['sale_date'];

    // Check available stock
    $check_stock = $conn->query("SELECT stock_quantity FROM products WHERE product_id='$product_id'");
    $row = $check_stock->fetch_assoc();

    if($row['stock_quantity'] >= $quantity_sold){

        // Insert sale
        $conn->query("INSERT INTO sales (product_id, quantity_sold, sale_date)
                      VALUES ('$product_id', '$quantity_sold', '$sale_date')");

        // Update stock
        $conn->query("UPDATE products 
                      SET stock_quantity = stock_quantity - '$quantity_sold'
                      WHERE product_id = '$product_id'");

        echo "<p style='color:green;'>Sale Recorded Successfully!</p>";

    } else {
        echo "<p style='color:red;'>Not Enough Stock!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <a href="logout.php">Logout</a>

</head>
<body>

<h1>Relational Inventory Control & Stock Tracking System</h1>

<hr>

<!-- ================= ADD PRODUCT ================= -->
 <div class="section">
<h2>Add Product</h2>

<form method="POST">
    Name: <input type="text" name="product_name" required>
    Category: <input type="text" name="category" required>
    Price: <input type="number" step="0.01" name="price" required>
    Stock: <input type="number" name="stock_quantity" required>
    <input type="submit" name="add_product" value="Add Product">
</form>
</div>

<hr>

<!-- ================= VIEW PRODUCTS ================= -->
 <div class="section">
<h2>Product List</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['product_id']."</td>";
    echo "<td>".$row['product_name']."</td>";
    echo "<td>".$row['category']."</td>";
    echo "<td>".$row['price']."</td>";
    echo "<td>".$row['stock_quantity']."</td>";
    echo "</tr>";
}
?>

</table>
</div>

<hr>

<!-- ================= RECORD SALE ================= -->
 <div class="section">
<h2>Record Sale</h2>

<form method="POST">
    Product ID: <input type="number" name="product_id" required>
    Quantity: <input type="number" name="quantity_sold" required>
    Date: <input type="date" name="sale_date" required>
    <button type="submit" name="record_sale" onclick="return confirmSale()">Record Sale</button>
</form>
</div>

<hr>

<!-- ================= VIEW SALES ================= -->
 <div class="section">
<h2>Sales Report</h2>

<table border="1">
<tr>
<th>Sale ID</th>
<th>Product Name</th>
<th>Quantity Sold</th>
<th>Date</th>
</tr>

<?php
$sales = $conn->query("SELECT sales.sale_id, products.product_name,
                       sales.quantity_sold, sales.sale_date
                       FROM sales
                       JOIN products ON sales.product_id = products.product_id");

while($row = $sales->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['sale_id']."</td>";
    echo "<td>".$row['product_name']."</td>";
    echo "<td>".$row['quantity_sold']."</td>";
    echo "<td>".$row['sale_date']."</td>";
    echo "</tr>";
}
?>

</table>
</div>
<script>
    // ES6 Arrow Function
    const confirmSale = () => {
        return confirm("Are you sure you want to record this sale?");
    };

    // Show alert when product added
    const showMessage = (msg) => {
        if(msg) alert(msg);
    };

    // Highlight low stock
    document.querySelectorAll("td:last-child").forEach(td => {
        const stock = parseInt(td.innerText);
        if(stock < 5){
            td.classList.add("low-stock");
        }
    });
</script>

</body>
</html>

<?php
$conn->close();
?>
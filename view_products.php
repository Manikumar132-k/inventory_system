<?php
include 'db.php';

$result = $conn->query("SELECT * FROM products");

echo "<h2>Product List</h2>";

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["product_id"] . "</td>";
    echo "<td>" . $row["product_name"] . "</td>";
    echo "<td>" . $row["category"] . "</td>";
    echo "<td>" . $row["price"] . "</td>";
    echo "<td>" . $row["stock_quantity"] . "</td>";
    echo "</tr>";
}

echo "</table>";

$conn->close();
?>
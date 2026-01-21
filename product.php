<?php
// 1. Database connection details
$host = "localhost";
$user = "root";
$password = ""; // keep empty if you did not set one
$database = "product_demo";

// 2. Create connection
$conn = new mysqli($host, $user, $password, $database);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

// 5.Show all contacts
$sql = "SELECT * FROM contacts";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #333;
            color: white;
        }
    </style>
</head>

<body>

<h2>Product Inventory</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Supplier</th>
        <th>Created At</th>
    </tr>

    <?php
    // 5. Display data
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['product_id']."</td>";
            echo "<td>".$row['product_name']."</td>";
            echo "<td>".$row['category']."</td>";
            echo "<td>".$row['price']."</td>";
            echo "<td>".$row['quantity']."</td>";
            echo "<td>".$row['supplier']."</td>";
            echo "<td>".$row['created_at']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No products found</td></tr>";
    }

    // 6. Close connection
    $conn->close();
    ?>
</table>

</body>
</html>

<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Admin Dashboard</h2>

<div class="nav">
<a href="add_product.php">Add Product</a>
<a href="view_products.php">View Products</a>
<a href="orders.php">View Orders</a>
<a href="../logout.php">Logout</a>
</div>

<p>Welcome, Admin</p>
</div>
</body>
</html>
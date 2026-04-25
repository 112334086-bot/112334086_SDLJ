<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Home</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Welcome User</h2>

<div class="nav">
<a href="products.php">View Products</a>
<a href="order_history.php">My Orders</a>
<a href="cart.php">My Cart</a>
<a href="../logout.php">Logout</a>

</div>
</div>
</body>
</html>
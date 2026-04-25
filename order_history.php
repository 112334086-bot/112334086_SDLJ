<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$res = mysqli_query($conn,"
SELECT o.id AS order_id, o.total, o.order_date,
       p.name, p.image, oi.quantity, oi.price
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON oi.product_id = p.id
WHERE o.user_id=$uid
ORDER BY o.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>

<div class="container">
<h2>My Order History</h2>

<?php
if(mysqli_num_rows($res)==0){
    echo "<p>No orders yet.</p>";
}else{
    while($row=mysqli_fetch_assoc($res)){
?>
<div style="margin-bottom:20px;">
<img src="/sports_shop/images/products/<?php echo $row['image']; ?>" width="100"><br>
<b><?php echo $row['name']; ?></b><br>
Qty: <?php echo $row['quantity']; ?><br>
Price: ₹<?php echo $row['price']; ?><br>
Order Total: ₹<?php echo $row['total']; ?><br>
Date: <?php echo $row['order_date']; ?>
</div>
<hr>
<?php }} ?>

<a href="home.php">Back</a>
</div>
</body>
</html>
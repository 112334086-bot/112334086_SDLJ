
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$res = mysqli_query($conn,"SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
<title>Products</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

.container {
    width: 90%;
    margin: auto;
    text-align: center;
}

.products {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

/* Product Card */
.product-card {
    width: 220px;
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.product-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
}

.product-card h3 {
    margin: 10px 0;
}

.product-card p {
    margin: 5px 0;
}

/* Button */
.btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 12px;
    background: #28a745;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}

.btn:hover {
    background: #218838;
}

.back {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="container">
<h2>Sports Products</h2>

<div class="products">
<?php while($row=mysqli_fetch_assoc($res)){ ?>
    <div class="product-card">
        <img src="/sports_shop/images/products/<?php echo $row['image']; ?>">

        <h3><?php echo $row['name']; ?></h3>
        <p>Category: <?php echo $row['category']; ?></p>
        <p>Price: ₹<?php echo $row['price']; ?></p>

        <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn">Add to Cart</a>
        <a href="checkout.php?buy=<?php echo $row['id']; ?>" class="btn">Buy</a>
    </div>
<?php } ?>
</div>

<a href="home.php" class="back">⬅ Back</a>

</div>

</body>
</html>
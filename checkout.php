<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

/* total */
$res = mysqli_query($conn,"
SELECT SUM(p.price*c.quantity) AS total
FROM cart c JOIN products p ON c.product_id=p.id
WHERE c.user_id=$uid
");
$row = mysqli_fetch_assoc($res);
$total = (int)$row['total'];

if(isset($_POST['pay'])){
    $mode = $_POST['payment'];

    // Address fields
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];

    // 1️⃣ create order with address
    mysqli_query($conn,"
    INSERT INTO orders(user_id,total,order_date,name,phone,address,city,pincode)
    VALUES(
        $uid,
        $total,
        CURDATE(),
        '$name',
        '$phone',
        '$address',
        '$city',
        '$pincode'
    )
    ");
    
    $order_id = mysqli_insert_id($conn);

    // 2️⃣ move cart items → order_items
    $items = mysqli_query($conn,"
    SELECT c.product_id, c.quantity, p.price
    FROM cart c JOIN products p ON c.product_id=p.id
    WHERE c.user_id=$uid
    ");

    while($it = mysqli_fetch_assoc($items)){
        mysqli_query($conn,"
        INSERT INTO order_items(order_id,product_id,quantity,price)
        VALUES(
            $order_id,
            {$it['product_id']},
            {$it['quantity']},
            {$it['price']}
        )
        ");
    }

    // 3️⃣ clear cart
    mysqli_query($conn,"DELETE FROM cart WHERE user_id=$uid");

    header("Location: payment_success.php?mode=$mode&amt=$total");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Checkout</h2>

<p><b>Total Amount:</b> ₹<?php echo $total; ?></p>

<form method="post">

<h3>Delivery Address Details</h3>

<input type="text" name="name" placeholder="Full Name" required><br><br>

<input type="text" name="phone" placeholder="Phone Number" required><br><br>

<textarea name="address" placeholder="Full Address" required></textarea><br><br>

<input type="text" name="city" placeholder="City" required><br><br>

<input type="text" name="pincode" placeholder="Pincode" required><br><br>

<h3>Payment Method</h3>

<label>
<input type="radio" name="payment" value="COD" checked> Cash on Delivery
</label><br><br>

<label>
<input type="radio" name="payment" value="DummyCard"> Dummy Card Payment
</label><br><br>

<button name="pay">Place Order</button>
</form>

<a href="cart.php">Back to Cart</a>
</div>
</body>
</html>
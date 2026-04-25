<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

/* ADD TO CART */
if(isset($_GET['add'])){
    $pid = (int)$_GET['add'];
    $check = mysqli_query($conn,"SELECT * FROM cart WHERE user_id=$uid AND product_id=$pid");
    if(mysqli_num_rows($check)>0){
        mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE user_id=$uid AND product_id=$pid");
    }else{
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity) VALUES($uid,$pid,1)");
    }
}

/* UPDATE QUANTITY */
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $cid=>$q){
        $q = max(1,(int)$q);
        mysqli_query($conn,"UPDATE cart SET quantity=$q WHERE id=$cid AND user_id=$uid");
    }
}

/* DELETE ITEM */
if(isset($_GET['del'])){
    $cid = (int)$_GET['del'];
    mysqli_query($conn,"DELETE FROM cart WHERE id=$cid AND user_id=$uid");
}

$res = mysqli_query($conn,"
SELECT c.id, p.name, p.price, c.quantity
FROM cart c JOIN products p ON c.product_id=p.id
WHERE c.user_id=$uid
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>My Cart</h2>

<form method="post">
<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
<?php
$total=0;
while($row=mysqli_fetch_assoc($res)){
    $sub = $row['price']*$row['quantity'];
    $total += $sub;
?>
<tr>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<input type="number" name="qty[<?php echo $row['id']; ?>]" value="<?php echo $row['quantity']; ?>" min="1">
</td>
<td>₹<?php echo $sub; ?></td>
<td>
<a href="cart.php?del=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
<tr>
<th colspan="3">Total</th>
<th colspan="2">₹<?php echo $total; ?></th>
</tr>
</table>

<br>
<button name="update">Update Cart</button>
</form>

<br>
<a href="checkout.php">Proceed to Checkout</a>
<a href="home.php">Back</a>
</div>
</body>
</html>
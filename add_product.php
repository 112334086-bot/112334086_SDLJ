<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_POST['add'])){
    $n = $_POST['name'];
    $c = $_POST['category'];
    $p = $_POST['price'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../images/products/".$img);

    mysqli_query($conn,"
    INSERT INTO products(name,category,price,image)
    VALUES('$n','$c','$p','$img')
    ");

    $msg = "Product Added Successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Add Product</h2>

<form method="post" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Product Name" required>
<input type="text" name="category" placeholder="Category" required>
<input type="number" name="price" placeholder="Price" required>

<input type="file" name="image" required>

<button name="add">Add Product</button>
</form>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<a href="dashboard.php">Back</a>
</div>
</body>
</html>
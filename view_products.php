<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

/* DELETE PRODUCT */
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];

    // get image name
    $q = mysqli_query($conn,"SELECT image FROM products WHERE id=$id");
    $row = mysqli_fetch_assoc($q);
    $img = $row['image'];

    // delete image file
    if($img && file_exists("../images/products/".$img)){
        unlink("../images/products/".$img);
    }

    // delete product
    mysqli_query($conn,"DELETE FROM products WHERE id=$id");
}

$res = mysqli_query($conn,"SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Products</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>

<div class="container">
<h2>Products List</h2>

<table>
<tr>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td>
<img src="/sports_shop/images/products/<?php echo $row['image']; ?>" width="80">
</td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['category']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<a href="view_products.php?del=<?php echo $row['id']; ?>" 
   onclick="return confirm('Delete this product?')">
   Delete
</a>
</td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php">Back</a>
</div>

</body>
</html>
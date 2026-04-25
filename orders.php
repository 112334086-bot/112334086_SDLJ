<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM orders");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>

<div class="container">
    <h2>Orders List</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>User ID</th>
            <th>Total Amount</th>
            <th>Order Date</th>
        </tr>

        <?php
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['user_id']."</td>";
                echo "<td>₹".$row['total']."</td>";
                echo "<td>".$row['order_date']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Orders Found</td></tr>";
        }
        ?>
    </table>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
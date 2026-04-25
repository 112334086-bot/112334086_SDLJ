<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q) == 1){
        $_SESSION['admin'] = $u;
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Invalid Admin Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Admin Login</h2>

<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>
</div>
</body>
</html>
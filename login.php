<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($q)==1){
        $row = mysqli_fetch_assoc($q);
        $_SESSION['user_id'] = $row['id'];
        header("Location: home.php");
        exit;
    }else{
        $msg = "Invalid Login Details";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Login</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>User Login</h2>

<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<a href="register.php">New User? Register</a>
</div>
</body>
</html>
<?php
include("../config/db.php");

if(isset($_POST['register'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
    $msg = "Registration Successful. Please Login.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Register</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>User Registration</h2>

<form method="post">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<a href="login.php">Already have account? Login</a>
</div>
</body>
</html>
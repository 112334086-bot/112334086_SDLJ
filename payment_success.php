<?php
$mode = $_GET['mode'] ?? 'COD';
$amt  = $_GET['amt'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Success</title>
<link rel="stylesheet" href="/sports_shop/css/style.css">
</head>
<body>
<div class="container">
<h2>Order Placed Successfully 🎉</h2>
<p><b>Payment Mode:</b> <?php echo htmlspecialchars($mode); ?></p>
<p><b>Amount Paid:</b> ₹<?php echo (int)$amt; ?></p>

<a href="home.php">Go Home</a>
</div>
</body>
</html>
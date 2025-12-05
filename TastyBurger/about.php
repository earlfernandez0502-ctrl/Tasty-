<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head> this is my about.php 
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="content-box">
  <h1>About Tasty Burger</h1>
  <p><strong>Tasty Burger</strong> is a local burger snack store located in Ormoc City, Leyte. Founded by <strong>Clarence Sales</strong>, the store was built on the belief that great food should be both enjoyable and affordable.</p>

  <p>From humble beginnings, Clarence personally prepared every ingredient—from the patties to the sauces—to guarantee consistent taste and quality. Word quickly spread about the store’s delicious flavors and friendly service.</p>

  <p>Today, Tasty Burger continues to uphold the values it was built on: quality, simplicity, and dedication to the community. What started as a small stall has now grown into a well-loved local food spot.</p>

  <p style="margin-top:2rem; color:#ffca3a; text-align:center;">© 2025 Tasty Burger | All rights reserved.</p>
</div>

</body>
</html>

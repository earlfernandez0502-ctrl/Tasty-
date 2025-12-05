<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="contact-container">
  <h1>Contact Us</h1>
  <p>We would love to hear from you. Whether you have a question, feedback, or a suggestion, feel free to reach out using the contact details below:</p>

  <div style="margin-top:1.5rem; text-align:left;">
    <p><strong>Address:</strong> Barangay Linao, Ormoc City, Leyte</p>
    <p><strong>Phone:</strong> +63 912 345 6789</p>
    <p><strong>Email:</strong> <a href="mailto:tastyburger@gmail.com" style="color:#ffca3a;">tastyburger@gmail.com</a></p>
    <p><strong>Open Hours:</strong> Monday – Saturday, 10:00 AM – 9:00 PM</p>
  </div>

  <p style="margin-top:2rem; color:#ffca3a; text-align:center;">© 2025 Tasty Burger | All rights reserved.</p>
</div>

</body>
</html>
<?php
session_start();
include 'connection.php';
$errorMsg = '';

if(isset($_POST['admin_login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role='admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        if(password_verify($password, $row['password'])){
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'admin';
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $errorMsg = "Incorrect password!";
        }
    } else {
        $errorMsg = "Admin account not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
  <h2>ADMIN LOGIN</h2>
  <form method="POST" action="">
    <div class="input-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter admin username" required>
    </div>

    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter password" required>
    </div>

    <button type="submit" name="admin_login" class="btn">Login</button>
  </form>

  <?php if($errorMsg) echo "<p class='error'>$errorMsg</p>"; ?>
</div>

</body>
</html>

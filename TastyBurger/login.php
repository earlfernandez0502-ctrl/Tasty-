<?php
session_start();
include 'connection.php';

$errorMsg = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute query to get user by username
    $stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Password correct — set session and redirect
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $errorMsg = "Invalid username or password.";
        }
    } else {
        $errorMsg = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login | Tasty Burger</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="login-container">
  <h2>LOGIN</h2>
  <form method="POST" action="">
    <div class="input-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter your username" required />
    </div>
    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter your password" required />
    </div>
    <button type="submit" name="login" class="btn">Log In</button>
  </form>

  <?php if ($errorMsg) echo "<p class='error'>$errorMsg</p>"; ?>

  <div class="footer-text">
    Don't have an account? <a href="signup.php">Sign up</a>
  </div>
</div>

</body>
</html>

<?php
session_start();
include 'connection.php';
$errorMsg = '';
$successMsg = '';

if(isset($_POST['signup'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // default role for new signups

    // Check if username exists
    $check = $conn->prepare("SELECT * FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $errorMsg = "Username already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        if($stmt->execute()){
            $successMsg = "Account created successfully! Please log in.";
            // Do NOT auto-login. User must go to login.php
        } else {
            $errorMsg = "Error creating account. Try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="login-container">
  <h2>SIGN UP</h2>
  <form method="POST" action="">
    <div class="input-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Choose a username" required>
    </div>
    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Choose a password" required>
    </div>
    <button type="submit" name="signup" class="btn">Sign Up</button>
  </form>

  <?php if($errorMsg) echo "<p class='error'>$errorMsg</p>"; ?>
  <?php if($successMsg) echo "<p class='footer-text'>$successMsg</p>"; ?>
  <div class="footer-text">
    Already have an account? <a href="login.php">Log in</a>
  </div>
</div>
</body>
</html>

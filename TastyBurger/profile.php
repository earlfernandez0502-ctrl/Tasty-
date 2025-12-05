<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'connection.php';

$username = $_SESSION['username'];
$successMsg = '';
$errorMsg = '';

// Fetch current user details
$stmt = $conn->prepare("SELECT username, phone, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// --- Update Profile (username + phone) ---
if(isset($_POST['update_profile'])) {
    $newUsername = trim($_POST['username']);
    $newPhone = trim($_POST['phone']);

    $updateStmt = $conn->prepare("UPDATE users SET username = ?, phone = ? WHERE username = ?");
    $updateStmt->bind_param("sss", $newUsername, $newPhone, $username);

    if($updateStmt->execute()) {
        $_SESSION['username'] = $newUsername; // Update session
        $successMsg = "Profile updated successfully!";
        $user['username'] = $newUsername;
        $user['phone'] = $newPhone;
        $username = $newUsername;
    } else {
        $errorMsg = "Failed to update profile. Try again.";
    }
}

// --- Change Password ---
if(isset($_POST['change_password'])) {
    $currentPass = $_POST['current_password'];
    $newPass = $_POST['new_password'];
    $confirmPass = $_POST['confirm_password'];

    if(password_verify($currentPass, $user['password'])) {
        if($newPass === $confirmPass) {
            $hashedPassword = password_hash($newPass, PASSWORD_DEFAULT);
            $passStmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $passStmt->bind_param("ss", $hashedPassword, $username);

            if($passStmt->execute()) {
                $successMsg = "Password updated successfully!";
                $user['password'] = $hashedPassword;
            } else {
                $errorMsg = "Failed to update password.";
            }
        } else {
            $errorMsg = "New password and confirmation do not match.";
        }
    } else {
        $errorMsg = "Current password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
<style>
.profile-container {
    max-width: 500px;
    margin: 50px auto;
    background: rgba(0,0,0,0.6);
    padding: 2rem;
    border-radius: 12px;
    color: #fff;
}
.profile-container h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: #ffca3a;
}
.input-group { margin-bottom: 1rem; }
.input-group label { display: block; margin-bottom: 0.5rem; }
.input-group input { width: 100%; padding: 0.5rem; border-radius: 6px; border: none; }
.btn {
    width: 100%;
    padding: 0.7rem;
    background: #ffca3a;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 0.5rem;
}
.error { color: red; margin-top: 1rem; text-align: center; }
.success { color: #00ff00; margin-top: 1rem; text-align: center; }
h3 { color: #ffca3a; margin-top: 2rem; text-align: center; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="profile-container">
    <h2>My Profile</h2>

    <!-- Update Profile -->
    <form method="POST" action="">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
        </div>
        <button type="submit" name="update_profile" class="btn">Update Profile</button>
    </form>

    <!-- Change Password -->
    <h3>Change Password</h3>
    <form method="POST" action="">
        <div class="input-group">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
        </div>
        <div class="input-group">
            <label>New Password</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="input-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" name="change_password" class="btn">Change Password</button>
    </form>

    <?php if($errorMsg) echo "<p class='error'>$errorMsg</p>"; ?>
    <?php if($successMsg) echo "<p class='success'>$successMsg</p>"; ?>
</div>

</body>
</html>

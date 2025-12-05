<?php
session_start();
include 'connection.php';

// Only admin can access this page
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* ----------------------------------------------------
   DELETE USER (SAFE, PREPARED STATEMENT)
---------------------------------------------------- */
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);

    if ($id !== false && $id > 0) {

        // Do not allow deleting admin accounts
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_users.php");
    exit();
}

/* ----------------------------------------------------
   FETCH ALL USERS
---------------------------------------------------- */
$users = $conn->query("SELECT id, username, email, role FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: url('images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            color: #fff;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 2rem;
            background: rgba(0,0,0,0.65);
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            color: #ffca3a;
            margin-bottom: 2rem;
        }

        .user-card {
            background: rgba(255,255,255,0.12);
            padding: 1.2rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
            transition: 0.3s;
        }

        .user-card:hover {
            transform: scale(1.02);
            background: rgba(255,255,255,0.22);
        }

        .delete-btn {
            display: inline-block;
            margin-top: 0.8rem;
            padding: 0.5rem 1rem;
            background: #ff4d4d;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #e63939;
        }

        .back-btn {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.7rem 1.3rem;
            background: #ffca3a;
            color: #000;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #e6b800;
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="dashboard-container">

    <h2>Manage Users</h2>

    <?php if ($users->num_rows === 0): ?>
        <p style="text-align:center;">No users found.</p>
    <?php else: ?>

        <?php while ($row = $users->fetch_assoc()): ?>
            <div class="user-card">
                <strong>Username:</strong> <?= htmlspecialchars($row['username']) ?><br>
                <strong>Email:</strong> <?= htmlspecialchars($row['email']) ?><br>
                <strong>Role:</strong> <?= htmlspecialchars($row['role']) ?><br>

                <?php if ($row['role'] !== 'admin'): ?>
                    <a href="?delete=<?= $row['id'] ?>"
                       class="delete-btn"
                       onclick="return confirm('Are you sure you want to delete this user?');">
                       Delete User
                    </a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

    <?php endif; ?>

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>

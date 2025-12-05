<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// Actions: Complete/Delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM orders WHERE id=$id");
    header("Location: manage_orders.php");
    exit();
}

if(isset($_GET['complete'])){
    $id = intval($_GET['complete']);
    $conn->query("UPDATE orders SET status='Completed' WHERE id=$id");
    header("Location: manage_orders.php");
    exit();
}

$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Orders | Admin</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: "Poppins", sans-serif; background: url('images/bg.jpg') no-repeat center center fixed; background-size: cover; color:#fff; margin:0; }
.dashboard-container { max-width:1200px; margin:50px auto; padding:2rem; background: rgba(0,0,0,0.6); border-radius:12px; }
h2 { color:#ffca3a; text-align:center; margin-bottom:2rem; }
.order-card { background: rgba(255,255,255,0.1); padding:1rem 1.5rem; border-radius:12px; margin-bottom:1.5rem; transition:0.3s; }
.order-card:hover { transform: scale(1.02); background: rgba(255,255,255,0.2); }
.order-header { display:flex; justify-content:space-between; font-weight:bold; margin-bottom:0.5rem; color:#ffca3a; }
.order-items, .order-total { margin-bottom:0.5rem; }
.status { font-weight:bold; }
.status-pending { color:#ffca3a; }
.status-completed { color:#00ff00; }
.action-btn { display:inline-block; margin-right:0.5rem; padding:0.4rem 0.8rem; border-radius:6px; text-decoration:none; font-weight:bold; color:#fff; }
.complete-btn { background:#4caf50; }
.delete-btn { background:#ff4d4d; }
.back-btn { display:inline-block; margin-top:2rem; padding:0.6rem 1.2rem; background:#ffca3a; color:#000; font-weight:bold; border-radius:8px; text-decoration:none; transition:0.3s; }
.back-btn:hover { background:#e6b800; }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="dashboard-container">
    <h2>All User Orders</h2>

    <?php if($orders->num_rows === 0): ?>
        <p style="text-align:center;">No orders found.</p>
    <?php else: ?>
        <?php while($row = $orders->fetch_assoc()): ?>
            <div class="order-card">
                <div class="order-header">
                    <span>Order ID: <?= $row['id'] ?></span>
                    <span>Status: <span class="status <?= strtolower($row['status'])=='completed'?'status-completed':'status-pending' ?>"><?= htmlspecialchars($row['status']) ?></span></span>
                </div>
                <div><strong>User:</strong> <?= htmlspecialchars($row['username']) ?></div>
                <div class="order-items"><strong>Items:</strong> <?= htmlspecialchars($row['items']) ?></div>
                <div class="order-total">Total: ₱<?= $row['total'] ?></div>
                <div style="margin-top:0.5rem;">
                    <?php if(strtolower($row['status'])!=='completed'): ?>
                        <a href="?complete=<?= $row['id'] ?>" class="action-btn complete-btn">Complete</a>
                    <?php endif; ?>
                    <a href="?delete=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</body>
</html>

<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Queries with error checks
$dailySalesSql = "SELECT IFNULL(SUM(total), 0) as total FROM orders WHERE DATE(created_at) = CURDATE()";
$dailySalesResult = $conn->query($dailySalesSql);
if (!$dailySalesResult) {
    die("Error in daily sales query: " . $conn->error);
}
$dailySales = $dailySalesResult->fetch_assoc()['total'] ?? 0;

$weeklySalesSql = "SELECT IFNULL(SUM(total), 0) as total FROM orders WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
$weeklySalesResult = $conn->query($weeklySalesSql);
if (!$weeklySalesResult) {
    die("Error in weekly sales query: " . $conn->error);
}
$weeklySales = $weeklySalesResult->fetch_assoc()['total'] ?? 0;

$monthlySalesSql = "SELECT IFNULL(SUM(total), 0) as total FROM orders WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())";
$monthlySalesResult = $conn->query($monthlySalesSql);
if (!$monthlySalesResult) {
    die("Error in monthly sales query: " . $conn->error);
}
$monthlySales = $monthlySalesResult->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard | Tasty Burger</title>
<link rel="stylesheet" href="style.css" />
<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: url('images/bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}

.dashboard-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 2rem;
    background: rgba(0,0,0,0.7);
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
}

h1 {
    color: #ffca3a;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.8);
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.card {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.4);
    transition: transform 0.3s ease, background 0.3s ease;
    cursor: default;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 150px;
}

.card:hover {
    transform: scale(1.05);
    background: rgba(255,255,255,0.2);
}

.card h3 {
    margin: 0 0 1rem 0;
    color: #ffca3a;
    font-size: 1.5rem;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
}

.card p {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
    margin: 0;
}

.logout-btn {
    display: inline-block;
    margin-top: 3rem;
    padding: 0.8rem 1.5rem;
    background: #ff4d4d;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.3s ease;
}

.logout-btn:hover {
    background: #e60000;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="dashboard-container">
    <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>

    <div class="dashboard-grid">
        <div class="card">
            <h3>Daily Sales</h3>
            <p>₱<?= number_format($dailySales, 2) ?></p>
        </div>
        <div class="card">
            <h3>Weekly Sales</h3>
            <p>₱<?= number_format($weeklySales, 2) ?></p>
        </div>
        <div class="card">
            <h3>Monthly Sales</h3>
            <p>₱<?= number_format($monthlySales, 2) ?></p>
        </div>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>

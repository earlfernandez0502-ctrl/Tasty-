<?php
include 'connection.php';

$menu = $conn->query("SELECT * FROM menu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
    <style>
        body { font-family: Poppins; }
        .item {
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<h2>Our Menu</h2>

<?php while ($row = $menu->fetch_assoc()): ?>
    <div class="item">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <strong>₱<?= number_format($row['price'], 2) ?></strong><br>

        <?php if (!empty($row['image'])): ?>
            <img src="<?= $row['image'] ?>" width="120">
        <?php endif; ?>
    </div>
<?php endwhile; ?>

</body>
</html>

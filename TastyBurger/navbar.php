<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current = basename($_SERVER['PHP_SELF']);
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>

<nav class="navbar">
  <h2 class="logo">TASTY BURGER</h2>
  <ul>
    <?php if(!isset($_SESSION['username'])): ?>
      <!-- BEFORE LOGIN -->
      <li><a href="index.php" class="<?= $current=='index.php'?'active':'' ?>">HOME</a></li>
      <li><a href="about.php" class="<?= $current=='about.php'?'active':'' ?>">ABOUT</a></li>
      <li><a href="contact.php" class="<?= $current=='contact.php'?'active':'' ?>">CONTACT</a></li>
      <li><a href="signup.php" class="<?= $current=='signup.php'?'active':'' ?>">SIGN UP</a></li>
      <li><a href="login.php" class="<?= $current=='login.php'?'active':'' ?>">LOGIN</a></li>
    <?php else: ?>
      <!-- AFTER LOGIN -->
      <?php if($_SESSION['role'] === 'admin'): ?>
        <li><a href="admin_dashboard.php" class="<?= $current=='admin_dashboard.php'?'active':'' ?>">ADMIN DASHBOARD</a></li>
        <li><a href="manage_orders.php" class="<?= $current=='manage_orders.php'?'active':'' ?>">MANAGE ORDERS</a></li>
        <li><a href="manage_users.php" class="<?= $current=='manage_users.php'?'active':'' ?>">MANAGE USERS</a></li>     
      
      <?php else: ?>
        <li><a href="dashboard.php" class="<?= $current=='dashboard.php'?'active':'' ?>">DASHBOARD</a></li>
        <li><a href="profile.php" class="<?= $current=='profile.php'?'active':'' ?>">MY PROFILE</a></li>
        <li>
          <a href="cart.php" class="<?= $current=='cart.php'?'active':'' ?>">
            CART / ORDERS
            <?php if($cartCount > 0): ?>
              <span id="cart-count" style="
                background:#ffca3a;
                color:#000;
                border-radius:50%;
                padding:2px 8px;
                font-size:0.8rem;
                font-weight:600;
                margin-left:5px;
              "><?= $cartCount ?></span>
            <?php endif; ?>
          </a>
        </li>
      <?php endif; ?>
      <li><a href="logout.php">LOGOUT</a></li>
    <?php endif; ?>
  </ul>
</nav>

<style>
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:1rem 2rem;
  background: rgba(0,0,0,0.7);
  position:sticky;
  top:0;
  z-index:100;
}
.navbar .logo {
  color:#ffca3a;
  font-weight:bold;
}
.navbar ul {
  list-style:none;
  display:flex;
  gap:1rem;
  margin:0;
  padding:0;
}
.navbar ul li a {
  color:#fff;
  text-decoration:none;
  padding:0.5rem 1rem;
  border-radius:6px;
  transition:0.3s;
}
.navbar ul li a.active, .navbar ul li a:hover {
  background:#ffca3a;
  color:#000;
}
</style>
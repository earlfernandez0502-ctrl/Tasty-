<?php
session_start();
if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit;
}
?>

<h1>Welcome, <?= $_SESSION["user"] ?>!</h1>
<li><a href="login.php">HOME</a></li>

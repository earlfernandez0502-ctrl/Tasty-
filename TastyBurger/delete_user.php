<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete user from correct table
    $sql = "DELETE FROM users WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_users.php?success=deleted");
        exit();
    } else {
        echo "Error deleting user: " . $conn->error;
    }
}
?>

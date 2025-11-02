<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();

if (current_user_role() !== 'superadmin') {
    die("Access denied: only Superadmin can unsuspend accounts.");
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE users SET is_suspended = 0, suspended_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "User #$user_id has been unsuspended successfully.";
    } else {
        echo "Failed to unsuspend user or user not found.";
    }

    $stmt->close();
}
?>

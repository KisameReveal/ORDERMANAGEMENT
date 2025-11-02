<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();

if (current_user_role() !== 'superadmin') {
    die("Access denied: only Superadmin can suspend accounts.");
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Prevent superadmin from suspending themselves
    if ($user_id == $_SESSION['user_id']) {
        die("You cannot suspend your own account.");
    }

    $stmt = $conn->prepare("UPDATE users SET is_suspended = 1, suspended_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "User #$user_id has been suspended successfully.";
    } else {
        echo "Failed to suspend user or user not found.";
    }

    $stmt->close();
}
?>

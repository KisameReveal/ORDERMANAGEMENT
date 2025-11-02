<?php
require_once 'inc/db.php';

// CHANGE THESE VALUES 👇
$username = 'superadmin';   // username to update
$newpass  = 'newpass123';   // new password you want

// Hash the new password
$hash = password_hash($newpass, PASSWORD_DEFAULT);

// Update in database
$sql = "UPDATE users SET password='$hash' WHERE username='$username'";
if ($conn->query($sql)) {
    echo "<h3>✅ Password for <b>$username</b> has been changed!</h3>";
    echo "<p>New password: <b>$newpass</b></p>";
} else {
    echo "❌ Error: " . $conn->error;
}
?>

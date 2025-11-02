<?php
require_once 'inc/db.php';

// === EDIT THESE VALUES ===
$username = 'maria';
$password = 'maria123';
$role = 'admin';

// === HASH the password securely ===
$hashed = password_hash($password, PASSWORD_DEFAULT);

// === Insert into users table ===
$stmt = $conn->prepare("INSERT INTO users (username, password, role, is_suspended) VALUES (?, ?, ?, 0)");
$stmt->bind_param('sss', $username, $hashed, $role);

if ($stmt->execute()) {
    echo "<h3>✅ Admin account created successfully!</h3>";
    echo "<p><b>Username:</b> $username</p>";
    echo "<p><b>Password:</b> $password</p>";
} else {
    echo "<h3>⚠️ Error creating admin:</h3> " . $conn->error;
}
?>

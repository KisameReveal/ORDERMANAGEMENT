<?php
require_once 'inc/db.php';
session_start();

$super = password_hash('superpass', PASSWORD_DEFAULT);
$kym   = password_hash('kym123', PASSWORD_DEFAULT);

$conn->query("UPDATE users SET password='$super', is_suspended=0 WHERE username='superadmin'");
$conn->query("UPDATE users SET password='$kym', is_suspended=0 WHERE username='kym'");

echo "<h3>✅ Passwords reset successfully!</h3>";
echo "<p>Try logging in again with:</p>";
echo "<ul>
<li>superadmin / superpass</li>
<li>kym / kym123</li>
</ul>";

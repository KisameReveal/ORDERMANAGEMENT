<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();

$role = current_user_role();
if (!in_array($role, ['cashier', 'superadmin'])) {
    die('Access Denied');
}

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $conn->query("UPDATE orders SET status='Received' WHERE id=$id");
    echo "<script>alert('✅ Order #$id marked as Received!');window.location='receive_orders.php';</script>";
} else {
    echo "<script>alert('Invalid Order ID');window.location='receive_orders.php';</script>";
}
?>

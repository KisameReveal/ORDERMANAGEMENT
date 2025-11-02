<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();

$role = current_user_role();

// Only Cashier or Superadmin can receive orders
if (!in_array($role, ['cashier','superadmin'])) {
    die("Access denied. Only Cashier or Superadmin can receive orders.");
}

// Receive order when button clicked
if (isset($_GET['receive'])) {
    $order_id = intval($_GET['receive']);

    $stmt = $conn->prepare("UPDATE orders SET status = 'received' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    $msg = "Order #$order_id marked as received.";
    $stmt->close();
}

// Fetch all pending orders
$result = $conn->query("SELECT o.id, u.username, o.product, o.quantity, o.status, o.created_at
                        FROM orders o
                        JOIN users u ON o.user_id = u.id
                        WHERE o.status = 'pending'
                        ORDER BY o.created_at ASC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Receive Orders</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Receive Orders</h2>
<p>Logged in as: <strong><?php echo htmlspecialchars($role); ?></strong></p>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if (isset($msg)): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['product']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a href="?receive=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Receive</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>

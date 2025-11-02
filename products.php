<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();
$role=current_user_role();

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['delete'])){
 $id=intval($_POST['delete']);
 $stmt=$conn->prepare("DELETE FROM products WHERE id=?");$stmt->bind_param('i',$id);$stmt->execute();
 header('Location: products.php');exit;
}
$rows=$conn->query("SELECT p.*,u.username added FROM products p LEFT JOIN users u ON p.added_by=u.id");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Products</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-3">
<a href="index.php" class="btn btn-secondary mb-2">Back</a>
<h4>Products</h4>
<?php if($role):?><a href="add_product.php" class="btn btn-primary mb-2">Add Product</a><?php endif;?>
<table class="table table-bordered"><thead><tr><th>Name</th><th>Price</th><th>Added By</th><th>Action</th></tr></thead><tbody>
<?php while($r=$rows->fetch_assoc()):?><tr><td><?=esc($r['name'])?></td><td><?=number_format($r['price'],2)?></td><td><?=esc($r['added'])?></td><td>
<form method="post" onsubmit="return confirm('Delete this product?')"><button class="btn btn-danger btn-sm" name="delete" value="<?=$r['id']?>">Delete</button></form></td></tr><?php endwhile;?>
</tbody></table></div></body></html>

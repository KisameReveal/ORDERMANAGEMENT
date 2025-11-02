<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=$conn->real_escape_string($_POST['name']);
 $price=floatval($_POST['price']);
 $img=$conn->real_escape_string($_POST['image']);
 $uid=$_SESSION['user_id'];
 $stmt=$conn->prepare("INSERT INTO products(name,price,image,added_by)VALUES(?,?,?,?)");
 $stmt->bind_param('sdsi',$name,$price,$img,$uid);
 $stmt->execute();header('Location: products.php');exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Product</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-3">
<a href="products.php" class="btn btn-secondary mb-2">Back</a>
<h4>Add Product</h4>
<form method="post">
<div class="form-group"><label>Name</label><input name="name" class="form-control" required></div>
<div class="form-group"><label>Price</label><input name="price" type="number" step="0.01" class="form-control" required></div>
<div class="form-group"><label>Image Path (optional)</label><input name="image" class="form-control"></div>
<button class="btn btn-success">Save</button>
</form></div></body></html>

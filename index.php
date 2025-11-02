<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();
$role = current_user_role();

// --- Dashboard statistics ---
$today = date('Y-m-d');
$totalProducts = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$totalSales = $conn->query("SELECT IFNULL(SUM(total),0) AS s FROM orders WHERE DATE(date_created)='$today'")->fetch_assoc()['s'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard / POS - OMS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body {
  background: #f9f9fb;
  font-family: 'Segoe UI', sans-serif;
}
.navbar {
  background: linear-gradient(90deg, #007bff, #6610f2);
  color: white !important;
}
.navbar a, .navbar span {
  color: white !important;
}
.navbar-brand {
  font-weight: bold;
}
.stats-card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.05);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.stats-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}
.stats-label {
  font-size: 14px;
  color: #555;
}
.stats-value {
  font-size: 28px;
  font-weight: bold;
}
.menu-card {
  width: 210px;
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.menu-card:hover {
  transform: scale(1.03);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.card-img-top {
  height: 140px;
  object-fit: cover;
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
}
.cart-card {
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.btn-primary {
  background-color: #007bff;
  border: none;
}
.btn-primary:hover {
  background-color: #0056b3;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <a class="navbar-brand" href="#">🛒 OMS Dashboard</a>
  <div class="ms-auto d-flex align-items-center">
    <span class="me-3"><?=esc($_SESSION['username'])?> (<?=esc($role)?>)</span>
    <a href="products.php" class="btn btn-sm btn-light me-2">Products</a>
    <?php if($role==='superadmin'): ?>
      <a href="superadmin.php" class="btn btn-sm btn-warning me-2">Admins</a>
    <?php endif; ?>
    <a href="reports.php" class="btn btn-sm btn-success me-2">Reports</a>
    <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
  </div>
</nav>

<div class="container mt-4">

  <!-- Dashboard Summary -->
  <div class="row text-center mb-4 g-3">
    <div class="col-md-4">
      <div class="card stats-card p-3 bg-white">
        <div class="stats-label">📦 Total Products</div>
        <div class="stats-value text-primary"><?=$totalProducts?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stats-card p-3 bg-white">
        <div class="stats-label">💵 Sales Today</div>
        <div class="stats-value text-success"><?=number_format($totalSales,2)?> PHP</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stats-card p-3 bg-white">
        <div class="stats-label">👥 Total Users</div>
        <div class="stats-value text-info"><?=$totalUsers?></div>
      </div>
    </div>
  </div>

  <!-- POS Menu (6 Products) -->
  <div class="row">
    <div class="col-md-8 mb-3">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white">Menu</div>
        <div class="card-body d-flex flex-wrap justify-content-start">
          
          <!-- Product 1 -->
          <div class="card menu-card m-2">
            <img src="assets/img/burger.jpg" class="card-img-top" alt="Burger">
            <div class="card-body text-center">
              <h6 class="fw-bold">Burger</h6>
              <p class="text-muted mb-1">₱60.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="1">
              <button class="btn btn-sm btn-primary add" data-id="1" data-name="Burger" data-price="60">Add to Order</button>
            </div>
          </div>

          <!-- Product 2 -->
          <div class="card menu-card m-2">
            <img src="assets/img/fries.jpg" class="card-img-top" alt="Fries">
            <div class="card-body text-center">
              <h6 class="fw-bold">Fries</h6>
              <p class="text-muted mb-1">₱45.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="2">
              <button class="btn btn-sm btn-primary add" data-id="2" data-name="Fries" data-price="45">Add to Order</button>
            </div>
          </div>

          <!-- Product 3 -->
          <div class="card menu-card m-2">
            <img src="assets/img/fishball.jpg" class="card-img-top" alt="Fishball">
            <div class="card-body text-center">
              <h6 class="fw-bold">Fishball</h6>
              <p class="text-muted mb-1">₱20.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="3">
              <button class="btn btn-sm btn-primary add" data-id="3" data-name="Fishball" data-price="20">Add to Order</button>
            </div>
          </div>

          <!-- Product 4 -->
          <div class="card menu-card m-2">
            <img src="assets/img/kwek-kwek.jpg" class="card-img-top" alt="Kwek-Kwek">
            <div class="card-body text-center">
              <h6 class="fw-bold">Kwek-Kwek</h6>
              <p class="text-muted mb-1">₱25.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="4">
              <button class="btn btn-sm btn-primary add" data-id="4" data-name="Kwek-Kwek" data-price="25">Add to Order</button>
            </div>
          </div>

          <!-- Product 5 -->
          <div class="card menu-card m-2">
            <img src="assets/img/kikiam.jpg" class="card-img-top" alt="Kikiam">
            <div class="card-body text-center">
              <h6 class="fw-bold">Kikiam</h6>
              <p class="text-muted mb-1">₱20.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="5">
              <button class="btn btn-sm btn-primary add" data-id="5" data-name="Kikiam" data-price="20">Add to Order</button>
            </div>
          </div>

          <!-- Product 6 -->
          <div class="card menu-card m-2">
            <img src="assets/img/hotdog.jpg" class="card-img-top" alt="Hotdog">
            <div class="card-body text-center">
              <h6 class="fw-bold">Hotdog</h6>
              <p class="text-muted mb-1">₱35.00</p>
              <input type="number" value="1" min="1" class="form-control form-control-sm qty mb-2" data-id="6">
              <button class="btn btn-sm btn-primary add" data-id="6" data-name="Hotdog" data-price="35">Add to Order</button>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Cart -->
    <div class="col-md-4">
      <div class="card cart-card border-0 shadow-sm">
        <div class="card-header bg-success text-white">🧾 Current Order</div>
        <div class="card-body">
          <div id="cart" class="mb-3 text-muted">Cart is empty</div>
          <h5 id="total" class="text-end">Total: 0 PHP</h5>
          <button id="checkout" class="btn btn-success btn-block mt-3 w-100">Checkout</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadCart(){ $.getJSON('api/order_api.php?action=get_cart',r=>render(r.cart)); }
function render(c){ 
  let total=0, html=''; 
  for(let i in c){
    const it=c[i]; 
    total+=it.qty*it.price; 
    html+=`<div class='d-flex justify-content-between align-items-center border-bottom py-1'>
              <div>${it.name} <small>x${it.qty}</small></div>
              <button data-id="${i}" class="remove btn btn-sm btn-outline-danger">x</button>
            </div>`;
  } 
  $('#cart').html(html||'<p class="text-muted">Cart is empty</p>'); 
  $('#total').text('Total: '+total.toFixed(2)+' PHP');
}
$(function(){
 loadCart();
 $('.add').click(function(){ 
   $.post('api/order_api.php',{action:'add',id:$(this).data('id'),name:$(this).data('name'),price:$(this).data('price'),qty:$(this).siblings('.qty').val()},()=>loadCart()); 
 });
 $(document).on('click','.remove',function(){ 
   $.post('api/order_api.php',{action:'remove',id:$(this).data('id')},()=>loadCart()); 
 });
 $('#checkout').click(function(){ 
   $.post('api/order_api.php',{action:'checkout'},r=>{
     if(r.success){ alert('✅ Order ID '+r.order_id+' saved successfully!'); location.reload(); } 
     else alert(r.error);
   },'json'); 
 });
});
</script>
</body>
</html>

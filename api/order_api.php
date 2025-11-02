<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
header('Content-Type: application/json');
if (session_status()===PHP_SESSION_NONE) session_start();

$act=$_REQUEST['action']??'';
if($act==='get_cart'){echo json_encode(['cart'=>$_SESSION['cart']??[]]);exit;}
if(!isset($_SESSION['user_id'])){echo json_encode(['error'=>'Not logged in']);exit;}

if($act==='add'){
 $id=intval($_POST['id']);$n=$_POST['name'];$p=floatval($_POST['price']);$q=max(1,intval($_POST['qty']));
 $_SESSION['cart'][$id]=isset($_SESSION['cart'][$id])?['id'=>$id,'name'=>$n,'price'=>$p,'qty'=>$_SESSION['cart'][$id]['qty']+$q]:['id'=>$id,'name'=>$n,'price'=>$p,'qty'=>$q];
 echo json_encode(['success'=>true]);exit;
}
if($act==='remove'){unset($_SESSION['cart'][$_POST['id']]);echo json_encode(['success'=>true]);exit;}
if($act==='checkout'){
 $cart=$_SESSION['cart']??[];if(!$cart){echo json_encode(['error'=>'Empty cart']);exit;}
 $total=0;foreach($cart as $it)$total+=$it['qty']*$it['price'];
 $uid=$_SESSION['user_id'];$conn->begin_transaction();
 try{
  $stmt=$conn->prepare("INSERT INTO orders(total,created_by)VALUES(?,?)");$stmt->bind_param('di',$total,$uid);$stmt->execute();$oid=$stmt->insert_id;
  $stmt2=$conn->prepare("INSERT INTO order_items(order_id,product_id,product_name,qty,price,subtotal)VALUES(?,?,?,?,?,?)");
  foreach($cart as $it){$sub=$it['qty']*$it['price'];$stmt2->bind_param('iisiid',$oid,$it['id'],$it['name'],$it['qty'],$it['price'],$sub);$stmt2->execute();}
  $conn->commit();$_SESSION['cart']=[];echo json_encode(['success'=>true,'order_id'=>$oid]);
 }catch(Exception $e){$conn->rollback();echo json_encode(['error'=>$e->getMessage()]);}
 exit;
}
echo json_encode(['error'=>'Invalid action']);

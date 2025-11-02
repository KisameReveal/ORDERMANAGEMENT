<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';
require_login();
if(current_user_role()!=='superadmin'){echo"Access Denied";exit;}

if(isset($_POST['create'])){
 $u=$conn->real_escape_string($_POST['username']);
 $p=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $stmt=$conn->prepare("INSERT INTO users(username,password,role)VALUES(?,?,'admin')");
 $stmt->bind_param('ss',$u,$p);$stmt->execute();
 header('Location: superadmin.php');exit;
}
if(isset($_POST['toggle'])){
 $id=intval($_POST['toggle']);
 $conn->query("UPDATE users SET is_suspended=1-is_suspended WHERE id=$id");
 header('Location: superadmin.php');exit;
}

$res=$conn->query("SELECT * FROM users ORDER BY date_added DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admins</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-3">
<a href="index.php" class="btn btn-secondary mb-2">Back</a>
<h4>Superadmin Panel</h4>
<form method="post" class="form-inline mb-3">
<input name="username" class="form-control mr-2" placeholder="Username" required>
<input name="password" type="password" class="form-control mr-2" placeholder="Password" required>
<button class="btn btn-primary" name="create">Create Admin</button>
</form>
<table class="table table-bordered"><thead><tr><th>Username</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while($u=$res->fetch_assoc()):?><tr><td><?=esc($u['username'])?></td><td><?=esc($u['role'])?></td><td><?=$u['is_suspended']?'Suspended':'Active'?></td><td>
<?php if($u['role']==='admin'):?><form method="post"><button name="toggle" value="<?=$u['id']?>" class="btn btn-sm <?=$u['is_suspended']?'btn-success':'btn-danger'?>"><?=$u['is_suspended']?'Unsuspend':'Suspend'?></button></form><?php endif;?>
</td></tr><?php endwhile;?>
</tbody></table></div></body></html>

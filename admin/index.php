<?php
require "../config/db.php";session_start();
if(isset($_SESSION['admin_id'])){header("Location:dashboard.php");exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$email=trim($_POST['email']);$password=$_POST['password'];
$stmt=mysqli_prepare($conn,"SELECT admin_id,name,password FROM admin WHERE email=?");mysqli_stmt_bind_param($stmt,"s",$email);mysqli_stmt_execute($stmt);$a=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if($a && $password === $a['password']){$_SESSION['admin_id']=$a['admin_id'];$_SESSION['admin_name']=$a['name'];header("Location:dashboard.php");exit;}
$error="Invalid admin credentials.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/css/style.css"></head><body class="bg-light"><div class="container"><div class="form-card"><h2>Admin Login</h2><?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?><form method="post"><input class="form-control mb-3" type="email" name="email" placeholder="Admin email" required><input class="form-control mb-3" type="password" name="password" placeholder="Password" required><button class="btn btn-brand w-100">Login</button></form></div></div></body></html>

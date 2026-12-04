<?php
require "config/db.php";
if(session_status()===PHP_SESSION_NONE) session_start();
if(isset($_SESSION['user_id'])){header("Location:index.php");exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']);$email=trim($_POST['email']);$phone=trim($_POST['phone']);$address=trim($_POST['address']);$password=$_POST['password'];
if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<6){$error="Enter valid details. Password must be at least 6 characters.";}
else{
$stmt=mysqli_prepare($conn,"SELECT user_id FROM users WHERE email=?");mysqli_stmt_bind_param($stmt,"s",$email);mysqli_stmt_execute($stmt);
if(mysqli_stmt_get_result($stmt)->num_rows){$error="Email already registered.";}
else{$hash=password_hash($password,PASSWORD_DEFAULT);$stmt=mysqli_prepare($conn,"INSERT INTO users(name,email,password,phone,address) VALUES(?,?,?,?,?)");mysqli_stmt_bind_param($stmt,"sssss",$name,$email,$hash,$phone,$address);mysqli_stmt_execute($stmt);header("Location:login.php?registered=1");exit;}
}}
$page_title="Register | Cake Studio";require "includes/header.php";
?>
<div class="container"><div class="form-card"><h2>Create Account</h2><p class="text-muted">Register to place orders and track them.</p>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label>Name</label><input required class="form-control" name="name"></div>
<div class="mb-3"><label>Email</label><input required type="email" class="form-control" name="email"></div>
<div class="mb-3"><label>Phone</label><input class="form-control" name="phone"></div>
<div class="mb-3"><label>Address</label><textarea class="form-control" name="address"></textarea></div>
<div class="mb-3"><label>Password</label><input required minlength="6" type="password" class="form-control" name="password"></div>
<button class="btn btn-brand w-100">Create Account</button></form>
<p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p></div></div>
<?php require "includes/footer.php"; ?>

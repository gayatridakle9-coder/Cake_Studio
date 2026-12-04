<?php
require "config/db.php";
if(session_status()===PHP_SESSION_NONE)
     session_start();
if(isset($_SESSION['user_id'])){header("Location:index.php");
exit;
}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$email=trim($_POST['email']);$password=$_POST['password'];
$stmt=mysqli_prepare($conn,"SELECT user_id,name,password FROM users WHERE email=?");
mysqli_stmt_bind_param($stmt,"s",$email);
mysqli_stmt_execute($stmt);
$user=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if($user && password_verify($password,$user['password']))
    {$_SESSION['user_id']=$user['user_id'];
$_SESSION['user_name']=$user['name'];header("Location:index.php");
exit;
}
$error="Invalid email or password.";
}
$page_title="Login | Cake Studio";require "includes/header.php";
?>
<div class="container"><div class="form-card"><h2>Welcome Back</h2>
<p class="text-muted">Login to continue shopping.</p>
<?php if(isset($_GET['registered'])): ?>
    <div class="alert alert-success">Registration successful. Please login.</div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label>Email</label>
                <input required type="email" class="form-control" name="email">
            </div>
            <div class="mb-3">
                 <label>Password</label><input required type="password" class="form-control" name="password">
            </div>
            <button class="btn btn-brand w-100">Login
            </button>
        </form>
    <p class="text-center mt-3">New customer? <a href="register.php">Create account</a>
</p></div></div>
<?php require "includes/footer.php"; ?>

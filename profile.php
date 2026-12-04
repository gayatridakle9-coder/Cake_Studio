<?php
require "config/db.php";
if(session_status()===PHP_SESSION_NONE)
    session_start();
if(!isset($_SESSION['user_id']))
    {header("Location:login.php");
exit;}
$id=$_SESSION['user_id'];
$message='';
if($_SERVER['REQUEST_METHOD']==='POST')
    {
        $name=trim($_POST['name']);$phone=trim($_POST['phone']);
        $address=trim($_POST['address']);
        $stmt=mysqli_prepare($conn,"UPDATE users SET name=?,phone=?,address=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt,"sssi",$name,$phone,$address,$id);
        mysqli_stmt_execute($stmt);
        $_SESSION['user_name']=$name;
        $message="Profile updated.";
}
$stmt=mysqli_prepare($conn,"SELECT * FROM users WHERE user_id=?");
mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);
$user=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$page_title="My Profile | Cake Studio";require "includes/header.php";
?>
<div class="container">
    <div class="form-card">
        <h2>My Profile</h2><?php if($message): ?>
            <div class="alert alert-success"><?= $message ?>
        </div>
        <?php endif; ?>
    <form method="post">
        <div class="mb-3"><label>Name</label>
        <input class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label><input class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
    </div>
    <div class="mb-3">
        <label>Phone</label><input class="form-control" name="phone" value="<?= htmlspecialchars($user['phone']??'') ?>">
    </div>
    <div class="mb-3">
        <label>Address</label><textarea class="form-control" name="address"><?= htmlspecialchars($user['address']??'') ?>
    </textarea>
</div>
<button class="btn btn-brand">Save Changes</button>
</form></div></div>
<?php require "includes/footer.php"; ?>

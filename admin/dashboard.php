<?php
require "../config/db.php";$page_title="Dashboard";require "header.php";
$users=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM users"))['n'];
$cakes=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM cakes"))['n'];
$orders=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM orders"))['n'];
$sales=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(total_amount),0) n FROM orders"))['n'];
?>
<h1 class="mb-4">Dashboard</h1><div class="row g-4">
<div class="col-md-3"><div class="card stat-card p-4"><small>Customers</small><h2><?= $users ?></h2></div></div>
<div class="col-md-3"><div class="card stat-card p-4"><small>Cakes</small><h2><?= $cakes ?></h2></div></div>
<div class="col-md-3"><div class="card stat-card p-4"><small>Orders</small><h2><?= $orders ?></h2></div></div>
<div class="col-md-3"><div class="card stat-card p-4"><small>Sales</small><h2>₹<?= number_format($sales,2) ?></h2></div></div>
</div>
<?php require "footer.php"; ?>
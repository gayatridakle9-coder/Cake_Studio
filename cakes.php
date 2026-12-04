<?php
require "config/db.php";
$page_title = "Cakes | Cake Studio";
$category = (int)($_GET['category'] ?? 0);
$q = trim($_GET['q'] ?? '');

$sql = "SELECT c.*, cat.category_name FROM cakes c LEFT JOIN categories cat ON c.category_id=cat.category_id WHERE 1"; 
if($category) $sql .= " AND c.category_id=$category";
if($q !== '') {
    $safe = mysqli_real_escape_string($conn,$q);
    $sql .= " AND (c.cake_name LIKE '%$safe%' OR c.description LIKE '%$safe%')";
}
$sql .= " ORDER BY c.cake_id DESC";
$result = mysqli_query($conn,$sql);
$cats = mysqli_query($conn,"SELECT * FROM categories ORDER BY category_name");
require "includes/header.php";
?>
<div class="page-banner">
    <div class="container">
    <h1>Our Cakes</h1>
    <p>Find your perfect cake.</p>
</div>
</div>
<div class="container section">
    <form class="row g-2 mb-5">
        <div class="col-md-6">
        <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search cakes...">
</div>
<div class="col-md-4">
    <select class="form-select" name="category">
    <option value="0">All Categories</option>
    <?php while($cat=mysqli_fetch_assoc($cats)): ?>
        <option value="<?= $cat['category_id'] ?>" <?= $category==$cat['category_id']?'selected':'' ?>><?= htmlspecialchars($cat['category_name']) ?></option><?php endwhile; ?></select></div>
        <div class="col-md-2">
            <button class="btn btn-brand w-100">Search</button>
    </div>
</form>
<div class="row g-4">
<?php if(mysqli_num_rows($result)): while($cake=mysqli_fetch_assoc($result)): ?>
<div class="col-6 col-lg-3">
    <div class="cake-card">
        <img src="assets/images/cakes/<?= htmlspecialchars($cake['image'] ?: 'default.svg') ?>" alt="">
        <div class="cake-info">
    <span class="badge badge-brand mb-2"><?= htmlspecialchars($cake['category_name'] ?? '') ?>
</span>
<h5><?= htmlspecialchars($cake['cake_name']) ?></h5>
<p class="text-muted small"><?= htmlspecialchars(substr($cake['description']??'',0,90)) ?></p>
<div class="price mb-3">₹<?= number_format($cake['price'],2) ?></div>
<a href="cake-details.php?id=<?= $cake['cake_id'] ?>" class="btn btn-brand w-100">View Cake</a>
</div>
</div>
</div>
<?php endwhile; else: ?>
    <div class="col-12 text-center">
        <h4>No cakes found</h4>
    </div>
    <?php endif; ?>
</div>
</div>
<?php require "includes/footer.php"; ?>

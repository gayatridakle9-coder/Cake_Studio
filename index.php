<?php
require "config/db.php";
$page_title = "Cake Studio | Fresh Cakes for Every Celebration";

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_id DESC LIMIT 6");
$cakes = mysqli_query($conn, "SELECT c.*, cat.category_name FROM cakes c LEFT JOIN categories cat ON c.category_id=cat.category_id ORDER BY c.cake_id DESC LIMIT 8");
require "includes/header.php";
?>
<section class="hero">
  <div class="container"><div class="hero-content">
    <span class="badge rounded-pill bg-light text-dark px-3 py-2 mb-3">Fresh • Beautiful • Delicious</span>
    <h1>Sweet moments deserve a beautiful cake.</h1>
    <p class="my-4">Discover handcrafted cakes made with love for birthdays, weddings and every celebration.</p>
    <a href="cakes.php" class="btn btn-brand btn-lg px-4">Shop Cakes</a>
    <a href="#categories" class="btn btn-outline-light btn-lg px-4 ms-2">Explore</a>
  </div></div>
</section>

<section class="section" id="categories">
<div class="container">
<div class="section-title"><h2>Shop by Category</h2><p>Choose a cake style for your special occasion.</p></div>
<div class="row g-4">
<?php while($cat=mysqli_fetch_assoc($categories)): ?>
<div class="col-6 col-lg-4">
<a href="cakes.php?category=<?= (int)$cat['category_id'] ?>" class="text-decoration-none text-dark">
<div class="category-card">
<img src="assets/images/categories/<?= htmlspecialchars($cat['image'] ?: 'default.svg') ?>" alt="">
<h5><?= htmlspecialchars($cat['category_name']) ?></h5>
</div></a>
</div>
<?php endwhile; ?>
</div></div></section>

<section class="section bg-light">
<div class="container">
<div class="section-title"><h2>Our Best Cakes</h2><p>Customer favourites, freshly prepared.</p></div>
<div class="row g-4">
<?php if(mysqli_num_rows($cakes)): while($cake=mysqli_fetch_assoc($cakes)): ?>
<div class="col-6 col-lg-3">
<div class="cake-card">
<img src="assets/images/cakes/<?= htmlspecialchars($cake['image'] ?: 'default.svg') ?>" alt="">
<div class="cake-info">
<span class="badge badge-brand mb-2"><?= htmlspecialchars($cake['category_name'] ?? 'Cake') ?></span>
<h5><?= htmlspecialchars($cake['cake_name']) ?></h5>
<p class="text-muted small"><?= htmlspecialchars(substr($cake['description'] ?? '',0,80)) ?></p>
<div class="d-flex justify-content-between align-items-center">
<span class="price">₹<?= number_format($cake['price'],2) ?></span>
<a href="cake-details.php?id=<?= (int)$cake['cake_id'] ?>" class="btn btn-sm btn-brand">View</a>
</div>
</div></div></div>
<?php endwhile; else: ?>
<div class="col-12 text-center"><p>No cakes added yet. Add cakes from the admin panel.</p></div>
<?php endif; ?>
</div></div></section>
<?php require "includes/footer.php"; ?>

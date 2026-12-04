<?php
require "config/db.php";
$page_title="Categories | Cake Studio";
$result=mysqli_query($conn,"SELECT * FROM categories ORDER BY category_name");
require "includes/header.php";
?>
<div class="page-banner"><div class="container"><h1>Categories</h1><p>Browse cakes by occasion and flavour.</p></div></div>
<div class="container section"><div class="row g-4">
<?php while($cat=mysqli_fetch_assoc($result)): ?>
<div class="col-6 col-lg-4"><a class="text-decoration-none text-dark" href="cakes.php?category=<?= $cat['category_id'] ?>"><div class="category-card">
<img src="assets/images/categories/<?= htmlspecialchars($cat['image'] ?: 'default.svg') ?>" alt=""><h5><?= htmlspecialchars($cat['category_name']) ?></h5>
</div></a></div>
<?php endwhile; ?>
</div></div>
<?php require "includes/footer.php"; ?>

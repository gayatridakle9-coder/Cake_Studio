<?php
require "../config/db.php";
$page_title="Manage Cakes";
require "header.php";
if(isset($_GET['delete'])){$id=(int)$_GET['delete'];
mysqli_query($conn,"DELETE FROM cakes WHERE cake_id=$id");
header("Location:cakes.php");
exit;
}
$result=mysqli_query($conn,"SELECT c.*,cat.category_name FROM cakes c LEFT JOIN categories cat ON c.category_id=cat.category_id ORDER BY c.cake_id DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Cakes</h1>
    <a class="btn btn-brand" href="cake-add.php">+ Add Cake</a>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php while($c=mysqli_fetch_assoc($result)): ?>
    <tr>
        <td>
            <img src="../assets/images/cakes/<?= htmlspecialchars($c['image']?:'default.svg') ?>" width="65" height="55" style="object-fit:cover;border-radius:10px">
        </td>
        <td><?= htmlspecialchars($c['cake_name']) ?></td>
        <td><?= htmlspecialchars($c['category_name']??'') ?></td>
        <td>₹<?= number_format($c['price'],2) ?></td>
        <td><a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this cake?')" href="?delete=<?= $c['cake_id'] ?>">Delete</a>
    </td>
</tr><?php endwhile; ?>
</tbody>
</table>
</div>
<?php require "footer.php"; ?>

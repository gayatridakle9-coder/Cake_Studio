<?php
require "../config/db.php";$page_title="Manage Categories";require "header.php";
if(isset($_GET['delete'])){$id=(int)$_GET['delete'];mysqli_query($conn,"DELETE FROM categories WHERE category_id=$id");header("Location:categories.php");exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']);$image=trim($_POST['image']);if($name){$stmt=mysqli_prepare($conn,"INSERT INTO categories(category_name,image) VALUES(?,?)");mysqli_stmt_bind_param($stmt,"ss",$name,$image);mysqli_stmt_execute($stmt);header("Location:categories.php");exit;}}
$result=mysqli_query($conn,"SELECT * FROM categories ORDER BY category_id DESC");
?>
<h1>Categories</h1><form method="post" class="card p-3 mb-4"><div class="row g-2"><div class="col-md-5"><input class="form-control" name="name" placeholder="Category name" required></div><div class="col-md-5"><input class="form-control" name="image" placeholder="Image filename"></div><div class="col-md-2"><button class="btn btn-brand w-100">Add</button></div></div></form>
<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Name</th><th>Image</th><th></th></tr></thead><tbody><?php while($c=mysqli_fetch_assoc($result)): ?><tr><td><?= $c['category_id'] ?></td><td><?= htmlspecialchars($c['category_name']) ?></td><td><?= htmlspecialchars($c['image']) ?></td><td><a class="btn btn-sm btn-outline-danger" href="?delete=<?= $c['category_id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php require "footer.php"; ?>

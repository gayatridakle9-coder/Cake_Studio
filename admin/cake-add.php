<?php
require "../config/db.php";$page_title="Add Cake";
require "header.php";
$error='';
if($_SERVER['REQUEST_METHOD']==='POST')
    {
        $name=trim($_POST['cake_name']);$cat=(int)$_POST['category_id'];
        $price=(float)$_POST['price'];$desc=trim($_POST['description']);
        $image=trim($_POST['image']);
        if(!$name||!$cat||$price<=0)
            {$error="Please enter all required fields.";
        }
        else{
            $stmt=mysqli_prepare($conn,"INSERT INTO cakes(category_id,cake_name,description,price,image) VALUES(?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"isdds",$cat,$name,$desc,$price,$image);
            mysqli_stmt_execute($stmt);header("Location:cakes.php");
            exit;
            }
    }
$cats=mysqli_query($conn,"SELECT * FROM categories ORDER BY category_name");
?>
<h1 class="mb-4">Add Cake</h1><?php if($error): ?><div class="alert alert-danger">
    <?= $error ?></div><?php endif; ?>
    <form method="post" class="card p-4 shadow-sm" style="max-width:700px">
        <input class="form-control mb-3" name="cake_name" placeholder="Cake name" required>
        <select class="form-select mb-3" name="category_id" required>
            <option value="">Category</option>
            <?php while($c=mysqli_fetch_assoc($cats)): ?>
                <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
        <input class="form-control mb-3" name="price" type="number" step="0.01" placeholder="Price" required>
        <input class="form-control mb-3" name="image" placeholder="Image filename e.g. truffle.jpg">
        <textarea class="form-control mb-3" name="description" rows="4" placeholder="Description">
        </textarea>
        <button class="btn btn-brand">Save Cake</button>
    </form>
<?php require "footer.php"; ?>

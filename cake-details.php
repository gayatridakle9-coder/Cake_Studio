<?php

require "config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare(
    $conn,
    "SELECT c.*, cat.category_name
     FROM cakes c
     LEFT JOIN categories cat
     ON c.category_id = cat.category_id
     WHERE c.cake_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$cake = mysqli_fetch_assoc($result);

if (!$cake) {
    header("Location: cakes.php");
    exit;
}

$page_title = $cake['cake_name'] . " | Cake Studio";

require "includes/header.php";
?>

<div class="container section">

    <div class="row g-5 align-items-center">

        <!-- CAKE IMAGE -->
        <div class="col-md-6">

            <img
                class="img-fluid rounded-4 shadow"
                src="assets/images/cakes/<?= htmlspecialchars($cake['image'] ?: 'default.svg') ?>"
                alt="<?= htmlspecialchars($cake['cake_name']) ?>"
                style="width:100%; max-height:500px; object-fit:cover;"
            >

        </div>


        <!-- CAKE INFORMATION -->
        <div class="col-md-6">

            <!-- CATEGORY -->
            <span class="badge badge-brand mb-3">

                <?= htmlspecialchars($cake['category_name'] ?? 'Cake') ?>

            </span>


            <!-- CAKE NAME -->
            <h1 class="mb-3">

                <?= htmlspecialchars($cake['cake_name']) ?>

            </h1>


            <!-- DESCRIPTION -->
            <?php if (!empty($cake['description'])): ?>

                <p class="lead text-muted">

                    <?= nl2br(htmlspecialchars($cake['description'])) ?>

                </p>

            <?php endif; ?>


            <!-- PRICE -->
            <div class="price fs-3 mb-4">

                ₹<?= number_format((float)$cake['price'], 2) ?>

            </div>


            <!-- ADD TO CART -->
            <form
                action="cart.php"
                method="post"
                class="d-flex gap-2 align-items-center"
            >

                <input
                    type="hidden"
                    name="action"
                    value="add"
                >

                <input
                    type="hidden"
                    name="cake_id"
                    value="<?= (int)$cake['cake_id'] ?>"
                >


                <!-- QUANTITY -->
                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    class="form-control quantity-box"
                    style="width:100px;"
                    required
                >


                <!-- BUTTON -->
                <button
                    type="submit"
                    class="btn btn-brand px-4"
                >
                    🛒 Add to Cart
                </button>

            </form>

        </div>

    </div>

</div>

<?php require "includes/footer.php"; ?>
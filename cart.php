
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent browser from showing old cart page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require "config/db.php";

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   ADD TO CART
========================= */

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id     = (int)($_POST['cake_id'] ?? $_GET['id'] ?? 0);
$qty    = (int)($_POST['quantity'] ?? 1);

if ($qty < 1) {
    $qty = 1;
}

if ($action === 'add' && $id > 0) {

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    header("Location: cart.php");
    exit;
}

/* =========================
   REMOVE FROM CART
========================= */

if ($action === 'remove' && $id > 0) {

    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit;
}

/* =========================
   UPDATE CART
========================= */

if ($action === 'update') {

    if (isset($_POST['qty']) && is_array($_POST['qty'])) {

        foreach ($_POST['qty'] as $cake_id => $quantity) {

            $cake_id = (int)$cake_id;

            // Only update cakes already present in the cart
            if (!isset($_SESSION['cart'][$cake_id])) {
                continue;
            }

            // Validate quantity
            $quantity = filter_var(
                $quantity,
                FILTER_VALIDATE_INT,
                [
                    "options" => [
                        "min_range" => 1
                    ]
                ]
            );

            if ($quantity === false) {
                $quantity = 1;
            }

            $_SESSION['cart'][$cake_id] = $quantity;
        }
    }

    header("Location: cart.php");
    exit;
}

/* =========================
   GET CART ITEMS
========================= */

$items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_map(
        'intval',
        array_keys($_SESSION['cart'])
    );

    $id_list = implode(',', $ids);

    $query = "
        SELECT *
        FROM cakes
        WHERE cake_id IN ($id_list)
    ";

    $result = mysqli_query($conn, $query);

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {

            $cake_id = (int)$row['cake_id'];

            // Get quantity from session
            $quantity = isset($_SESSION['cart'][$cake_id])
                ? (int)$_SESSION['cart'][$cake_id]
                : 1;

            if ($quantity < 1) {
                $quantity = 1;
            }

            // Calculate subtotal
            $price = (float)$row['price'];

            $subtotal = $price * $quantity;

            $row['quantity'] = $quantity;
            $row['subtotal'] = $subtotal;

            $total += $subtotal;

            $items[] = $row;
        }
    }
}

$page_title = "Shopping Cart | Cake Studio";

require "includes/header.php";

?>

<!-- PAGE BANNER -->

<div class="page-banner">

    <div class="container">

        <h1>Your Cart</h1>

        <p>Review your cakes before checkout.</p>

    </div>

</div>


<div class="container section">

<?php if (empty($items)): ?>

    <!-- EMPTY CART -->

    <div class="text-center py-5">

        <h3>Your cart is empty.</h3>

        <a href="cakes.php" class="btn btn-brand mt-3">
            Shop Cakes
        </a>

    </div>

<?php else: ?>

    <!-- CART TABLE -->

    <form method="post" id="cartForm">

        <input
            type="hidden"
            name="action"
            value="update"
        >

        <div class="table-responsive">

            <table class="table align-middle cart-table">

                <thead>

                    <tr>

                        <th>Cake</th>

                        <th>Price</th>

                        <th>Quantity</th>

                        <th>Subtotal</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($items as $item): ?>

                    <tr>

                        <!-- CAKE -->

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <img
                                    src="assets/images/cakes/<?= htmlspecialchars($item['image'] ?: 'default.svg') ?>"
                                    alt="<?= htmlspecialchars($item['cake_name']) ?>"
                                    style="
                                        width:80px;
                                        height:80px;
                                        object-fit:cover;
                                        border-radius:10px;
                                    "
                                >

                                <strong>
                                    <?= htmlspecialchars($item['cake_name']) ?>
                                </strong>

                            </div>

                        </td>


                        <!-- PRICE -->

                        <td>

                            ₹<?= number_format((float)$item['price'], 2) ?>

                        </td>


                        <!-- QUANTITY -->

                        <td>

                            <input
                                class="form-control qty-input quantity-box"
                                type="number"
                                min="1"
                                step="1"
                                name="qty[<?= (int)$item['cake_id'] ?>]"
                                value="<?= (int)$item['quantity'] ?>"
                                data-price="<?= (float)$item['price'] ?>"
                                style="width:90px;"
                                required
                            >

                        </td>


                        <!-- SUBTOTAL -->

                        <td class="fw-bold">

                            <span class="item-subtotal">

                                ₹<?= number_format(
                                    (float)$item['subtotal'],
                                    2
                                ) ?>

                            </span>

                        </td>


                        <!-- REMOVE -->

                        <td>

                            <a
                                href="cart.php?action=remove&id=<?= (int)$item['cake_id'] ?>"
                                class="btn btn-sm btn-outline-danger"
                            >
                                Remove
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>


        <!-- BUTTONS -->

        <div class="d-flex justify-content-between align-items-center">

            <button
                type="submit"
                class="btn btn-outline-dark"
            >
                Update Cart
            </button>

            <a
                href="checkout.php"
                class="btn btn-brand"
            >
                Proceed to Checkout
            </a>

        </div>

    </form>


    <!-- TOTAL -->

    <div
        class="summary-card mt-4 ms-auto"
        style="max-width:380px;"
    >

        <div class="d-flex justify-content-between">

            <span>Total</span>

            <strong class="price" id="cartTotal">

                ₹<?= number_format($total, 2) ?>

            </strong>

        </div>

    </div>

<?php endif; ?>

</div>


<!-- QUANTITY AND PRICE JAVASCRIPT -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const cartForm = document.getElementById("cartForm");

    if (!cartForm) {
        return;
    }

    const quantityInputs = document.querySelectorAll(".quantity-box");

    const cartTotal = document.getElementById("cartTotal");


    // Format price
    function formatPrice(amount) {

        return "₹" + amount.toLocaleString("en-IN", {

            minimumFractionDigits: 2,

            maximumFractionDigits: 2

        });

    }


    // Calculate subtotal and grand total
    function updateCartPrices() {

        let grandTotal = 0;

        quantityInputs.forEach(function (input) {

            let quantity = input.value;

            let price = parseFloat(input.dataset.price);

            let row = input.closest("tr");

            let subtotalElement = row.querySelector(".item-subtotal");


            // Do not reset input while user is typing
            if (quantity === "") {
                return;
            }

            quantity = Number(quantity);


            // Invalid quantity
            if (
                !Number.isInteger(quantity) ||
                quantity < 1
            ) {
                return;
            }


            // Calculate subtotal
            let subtotal = price * quantity;


            // Update subtotal
            subtotalElement.textContent = formatPrice(subtotal);


            // Update grand total
            grandTotal += subtotal;

        });


        // Update total
        cartTotal.textContent = formatPrice(grandTotal);

    }


    // Handle quantity changes
    quantityInputs.forEach(function (input) {


        // Update while typing
        input.addEventListener("input", function () {

            updateCartPrices();

        });


        // Update after changing quantity
        input.addEventListener("change", function () {

            updateCartPrices();

        });


        // Fix empty quantity when leaving the input
        input.addEventListener("blur", function () {

            let quantity = Number(input.value);

            if (
                input.value === "" ||
                !Number.isInteger(quantity) ||
                quantity < 1
            ) {

                input.value = 1;

            }

            updateCartPrices();

        });


        // Press Enter to save quantity
        input.addEventListener("keydown", function (event) {

            if (event.key === "Enter") {

                event.preventDefault();

                let quantity = Number(input.value);

                if (
                    input.value === "" ||
                    !Number.isInteger(quantity) ||
                    quantity < 1
                ) {

                    input.value = 1;

                }

                updateCartPrices();

                cartForm.requestSubmit();

            }

        });

    });

});

</script>


<?php require "includes/footer.php"; ?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "config/db.php";

// Prevent browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout");
    exit;
}

// Check cart
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Get cart items
$ids = array_map('intval', array_keys($_SESSION['cart']));
$id_list = implode(',', $ids);

$result = mysqli_query(
    $conn,
    "SELECT * FROM cakes WHERE cake_id IN ($id_list)"
);

$items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $cake_id = (int) $row['cake_id'];

    $quantity = (int) $_SESSION['cart'][$cake_id];

    $price = (float) $row['price'];

    $subtotal = $price * $quantity;

    $row['quantity'] = $quantity;
    $row['subtotal'] = $subtotal;

    $total += $subtotal;

    $items[] = $row;
}

// Get customer details
$stmt = mysqli_prepare(
    $conn,
    "SELECT name, email, phone, address
     FROM users
     WHERE user_id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $_SESSION['user_id']
);

mysqli_stmt_execute($stmt);

$user = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);

$error = "";

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $address = trim($_POST['address'] ?? '');

    $method = $_POST['payment_method'] ?? '';

    $allowed_methods = ['UPI', 'Card', 'Cash'];

    if (
        $address === '' ||
        !in_array($method, $allowed_methods, true)
    ) {

        $error = "Please complete checkout details.";

    } else {

        mysqli_begin_transaction($conn);

        try {

            $date = date('Y-m-d');

            // Demo payment status
            // Cash = Unpaid
            // UPI/Card = Pending until payment is verified
            $status = ($method === 'Cash')
                ? 'Unpaid'
                : 'Unpaid';

            // Create order
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders
                (user_id, total_amount, order_date, payment_status, order_status)
                VALUES (?, ?, ?, ?, ?)"
            );

            $order_status = 'Pending';

            mysqli_stmt_bind_param(
                $stmt,
                "idsss",
                $_SESSION['user_id'],
                $total,
                $date,
                $status,
                $order_status
            );

            mysqli_stmt_execute($stmt);

            $order_id = mysqli_insert_id($conn);

            // Save order items
            foreach ($items as $item) {

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO order_details
                    (order_id, cake_id, quantity, subtotal)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "iiid",
                    $order_id,
                    $item['cake_id'],
                    $item['quantity'],
                    $item['subtotal']
                );

                mysqli_stmt_execute($stmt);
            }

            // Save payment record
            $pstatus = ($method === 'Cash')
                ? 'Pending'
                : 'Pending';

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO payments
                (order_id, payment_method, payment_status)
                VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "iss",
                $order_id,
                $method,
                $pstatus
            );

            mysqli_stmt_execute($stmt);

            // Commit transaction
            mysqli_commit($conn);

            // Clear cart
            $_SESSION['cart'] = [];

            // Redirect
            header(
                "Location: order-success.php?id=" . $order_id,
                true,
                303
            );

            exit;

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            $error = "Could not place order. Please try again.";
        }
    }
}

$page_title = "Checkout | Cake Studio";

require "includes/header.php";
?>

<div class="container section">

    <div class="row g-4">

        <!-- Checkout Form -->
        <div class="col-lg-7">

            <div class="form-card my-0 mw-100">

                <h2>Checkout</h2>

                <?php if ($error): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <form method="post">

                    <!-- Delivery Address -->
                    <div class="mb-3">

                        <label>Delivery Address</label>

                        <textarea
                            required
                            name="address"
                            class="form-control"
                            rows="4"
                        ><?= htmlspecialchars($user['address'] ?? '') ?></textarea>

                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">

                        <label>Payment Method</label>

                        <select
                            class="form-select"
                            name="payment_method"
                            id="payment_method"
                            required
                        >

                            <option value="">Select</option>

                            <option value="UPI">UPI</option>

                            <option value="Card">Card</option>

                            <option value="Cash">
                                Cash on Delivery
                            </option>

                        </select>

                    </div>

                    <!-- UPI QR Section -->
                    <div
                        id="upi_qr_section"
                        class="text-center p-3 mb-3"
                        style="
                            display:none;
                            border:1px solid #ead5df;
                            border-radius:12px;
                        "
                    >

                        <h5>Pay using UPI</h5>

                        <p>
                            Scan this QR code using your UPI app.
                        </p>

                        <img
                            id="upi_qr_image"
                            src=""
                            alt="UPI Payment QR Code"
                            style="
                                width:220px;
                                height:220px;
                            "
                        >

                        <p class="mt-2 mb-1">

                            <strong>
                                Amount:
                                ₹<?= number_format($total, 2) ?>
                            </strong>

                        </p>

                        <small class="text-muted">
                            Payment is not automatically verified.
                        </small>

                    </div>

                    <!-- Place Order -->
                    <button
                        type="submit"
                        class="btn btn-brand btn-lg w-100"
                    >
                        Place Order
                    </button>

                </form>

            </div>

        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">

            <div class="summary-card">

                <h4>Order Summary</h4>

                <?php foreach ($items as $item): ?>

                    <div class="d-flex justify-content-between border-bottom py-2">

                        <span>
                            <?= htmlspecialchars($item['cake_name']) ?>
                            × <?= $item['quantity'] ?>
                        </span>

                        <strong>
                            ₹<?= number_format($item['subtotal'], 2) ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

                <div class="d-flex justify-content-between mt-3 fs-5">

                    <strong>Total</strong>

                    <strong class="price">
                        ₹<?= number_format($total, 2) ?>
                    </strong>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- UPI QR JavaScript -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const paymentMethod =
        document.getElementById("payment_method");

    const qrSection =
        document.getElementById("upi_qr_section");

    const qrImage =
        document.getElementById("upi_qr_image");

    // IMPORTANT: Replace with your actual UPI ID
    const upiId = "YOUR_UPI_ID";

    const businessName = "Cake Studio";

    const amount =
        <?= json_encode(number_format($total, 2, '.', '')) ?>;

    paymentMethod.addEventListener("change", function () {

        if (paymentMethod.value === "UPI") {

            const upiLink =
                "upi://pay?pa=" +
                encodeURIComponent(upiId) +

                "&pn=" +
                encodeURIComponent(businessName) +

                "&am=" +
                encodeURIComponent(amount) +

                "&cu=INR";

            const qrUrl =
                "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=" +
                encodeURIComponent(upiLink);

            qrImage.src = qrUrl;

            qrSection.style.display = "block";

        } else {

            qrSection.style.display = "none";

            qrImage.src = "";
        }

    });

});
</script>

<?php require "includes/footer.php"; ?>

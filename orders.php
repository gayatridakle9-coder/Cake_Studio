<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

/* Create CSRF token */
if (empty($_SESSION['cancel_order_token'])) {
    $_SESSION['cancel_order_token'] = bin2hex(random_bytes(32));
}

/* Cancel Order */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {

    /* Verify CSRF token */
    if (
        !isset($_POST['cancel_order_token']) ||
        !hash_equals(
            $_SESSION['cancel_order_token'],
            $_POST['cancel_order_token']
        )
    ) {
        $_SESSION['order_message'] = "Invalid request. Please try again.";
        $_SESSION['order_message_type'] = "danger";

        header("Location: orders.php");
        exit;
    }

    $order_id = (int) $_POST['order_id'];

    /*
       Cancel only Pending orders
       belonging to the logged-in user.
    */
    $cancel_stmt = mysqli_prepare(
        $conn,
        "UPDATE orders
         SET order_status = 'Cancelled'
         WHERE order_id = ?
         AND user_id = ?
         AND order_status = 'Pending'"
    );

    mysqli_stmt_bind_param(
        $cancel_stmt,
        "ii",
        $order_id,
        $user_id
    );

    mysqli_stmt_execute($cancel_stmt);

    if (mysqli_stmt_affected_rows($cancel_stmt) > 0) {
        $_SESSION['order_message'] = "Your order has been cancelled successfully.";
        $_SESSION['order_message_type'] = "success";
    } else {
        $_SESSION['order_message'] = "This order cannot be cancelled.";
        $_SESSION['order_message_type'] = "warning";
    }

    mysqli_stmt_close($cancel_stmt);

    header("Location: orders.php");
    exit;
}

/*  customer's orders */
$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM orders
     WHERE user_id = ?
     ORDER BY order_id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$orders = mysqli_stmt_get_result($stmt);

/* Page title */
$page_title = "My Orders | Cake Studio";

require "includes/header.php";
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <h1>My Orders</h1>
    </div>
</div>

<!-- Orders Section -->
<div class="container section">

    <!-- Success / Error Message -->
    <?php if (isset($_SESSION['order_message'])): ?>

        <div class="alert alert-<?= htmlspecialchars($_SESSION['order_message_type']) ?> alert-dismissible fade show"
             role="alert">

            <?= htmlspecialchars($_SESSION['order_message']) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>

        <?php
        unset($_SESSION['order_message']);
        unset($_SESSION['order_message_type']);
        ?>

    <?php endif; ?>


    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($orders) > 0): ?>

                    <?php while ($o = mysqli_fetch_assoc($orders)): ?>

                        <tr>

                            <!-- Order ID -->
                            <td>
                                #<?= (int) $o['order_id'] ?>
                            </td>

                            <!-- Order Date -->
                            <td>
                                <?= htmlspecialchars($o['order_date']) ?>
                            </td>

                            <!-- Total Amount -->
                            <td>
                                ₹<?= number_format((float) $o['total_amount'], 2) ?>
                            </td>

                            <!-- Payment Status -->
                            <td>
                                <?= htmlspecialchars($o['payment_status']) ?>
                            </td>

                            <!-- Order Status -->
                            <td>

                                <?php
                                $status = $o['order_status'];

                                $badge_class = "secondary";

                                if ($status === "Pending") {
                                    $badge_class = "warning";
                                } elseif ($status === "Processing") {
                                    $badge_class = "info";
                                } elseif ($status === "Delivered") {
                                    $badge_class = "success";
                                } elseif ($status === "Cancelled") {
                                    $badge_class = "danger";
                                }
                                ?>

                                <span class="badge text-bg-<?= $badge_class ?>">
                                    <?= htmlspecialchars($status) ?>
                                </span>

                            </td>

                            <!-- Action -->
                            <td>

                                <?php if ($status === "Pending"): ?>

                                    <form method="POST"
                                          action="orders.php"
                                          onsubmit="return confirm('Are you sure you want to cancel this order?');">

                                        <input type="hidden"
                                               name="order_id"
                                               value="<?= (int) $o['order_id'] ?>">

                                        <input type="hidden"
                                               name="cancel_order_token"
                                               value="<?= htmlspecialchars($_SESSION['cancel_order_token']) ?>">

                                        <button type="submit"
                                                name="cancel_order"
                                                class="btn btn-sm btn-danger">

                                            Cancel Order

                                        </button>
                                    </form>
                              <?php elseif ($status === "Cancelled"): ?>

                                    <span class="text-danger">
                                        Cancelled
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">
                                        Not available
                                    </span>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center py-5">
                            No orders yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
        </table>
    </div>
</div>

<?php require "includes/footer.php"; ?>
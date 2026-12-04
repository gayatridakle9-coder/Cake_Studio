
<?php
require "../config/db.php";

$page_title = "Manage Orders";
require "header.php";

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['order_id'], $_POST['order_status'])) {

    $id = (int) $_POST['order_id'];
    $status = $_POST['order_status'];

    $allowed = ['Pending', 'Processing', 'Delivered'];

    if (in_array($status, $allowed, true)) {

        mysqli_begin_transaction($conn);

        try {
            // Update order status
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE orders SET order_status = ? WHERE order_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            mysqli_stmt_execute($stmt);

            // When delivered, mark COD payment as paid
            if ($status === 'Delivered') {

                // Update payment record for Cash on Delivery
                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE payments
                     SET payment_status = 'Success'
                     WHERE order_id = ?
                     AND payment_method = 'Cash'
                     AND payment_status = 'Pending'"
                );

                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);

                // Update order payment status
                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE orders
                     SET payment_status = 'Paid'
                     WHERE order_id = ?
                     AND payment_status = 'Unpaid'"
                );

                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }

            mysqli_commit($conn);

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            die("Unable to update order. Please check your database tables.");
        }

        header("Location: orders.php");
        exit;
    }
}

// Fetch orders
$result = mysqli_query(
    $conn,
    "SELECT o.*, u.name, u.email
     FROM orders o
     JOIN users u ON o.user_id = u.user_id
     ORDER BY o.order_id DESC"
);
?>

<h1>Orders</h1>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($o = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>
                    #<?= (int)$o['order_id'] ?><br>
                    <small><?= htmlspecialchars($o['order_date']) ?></small>
                </td>

                <td>
                    <?= htmlspecialchars($o['name']) ?><br>
                    <small><?= htmlspecialchars($o['email']) ?></small>
                </td>

                <td>₹<?= number_format((float)$o['total_amount'], 2) ?></td>

                <td><?= htmlspecialchars($o['payment_status']) ?></td>

                <td><?= htmlspecialchars($o['order_status']) ?></td>

                <td>
                    <form method="post" class="d-flex gap-2">
                        <input
                            type="hidden"
                            name="order_id"
                            value="<?= (int)$o['order_id'] ?>"
                        >

                        <select class="form-select form-select-sm"
                                name="order_status">
                            <?php foreach (['Pending', 'Processing', 'Delivered'] as $s): ?>
                                <option value="<?= $s ?>"
                                    <?= $o['order_status'] === $s ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="btn btn-sm btn-brand">
                            Save
                        </button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require "footer.php"; ?>

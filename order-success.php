<?php
require "config/db.php";
 if(session_status()===PHP_SESSION_NONE) 
    session_start();
    if(!isset($_SESSION['user_id']))
        {header("Location:login.php");
    exit;}
        $id=(int)($_GET['id']??0);$page_title="Order Confirmed | Cake Studio";
        require "includes/header.php";
        ?>
        <div class="container section text-center">
            <div class="form-card"><div class="display-4">🎉</div>
            <h1>Order Confirmed!</h1><p>Your order 
                <strong>#<?= $id ?>
            </strong> has been placed successfully.
        </p>
        <a class="btn btn-brand" href="orders.php">View My Orders</a>
        <a class="btn btn-outline-dark ms-2" href="cakes.php">Continue Shopping</a>
    </div></div>
<?php require "includes/footer.php"; ?>

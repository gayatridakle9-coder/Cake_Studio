<?php
if(session_status()===PHP_SESSION_NONE)session_start();
if(!isset($_SESSION['admin_id'])){header("Location:index.php");exit;}
?>
<!doctype html>
<html><head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($page_title??'Admin') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
<aside class="col-lg-2 admin-sidebar p-3">
    <h4 class="mb-4">🎂 Admin Panel</h4>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="cakes.php">Cakes</a>
        <a href="categories.php">Categories</a>
        <a href="orders.php">Orders</a>
        <a href="users.php">Users</a>
        <a href="logout.php">Logout</a>
    </nav>
</aside>

<main class="col-lg-10 p-4">
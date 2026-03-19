<?php
// header.php  –  included at top of every page
// $page_title  = title for <title> tag
// $active_nav  = which nav link is active
if(!defined('INC_GUARD')) die('Direct access not allowed.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? SITE_TITLE) ?> — <?= SITE_TITLE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ── SITE HEADER ─── -->
<header class="site-header">
    <div class="site-name"><?= SITE_TITLE ?></div>
    <div class="site-tagline"><?= SITE_SUBTITLE ?></div>
</header>

<!-- ── TOP NAV ─── -->
<nav class="top-nav">
    <div class="top-nav-inner">
        <a href="index.php"              class="<?= ($active_nav??'')==='home'    ?'active':'' ?>">🏠 Home</a>
        <a href="products.php"           class="<?= ($active_nav??'')==='products'?'active':'' ?>">🍊 Products</a>
        <a href="customers.php"          class="<?= ($active_nav??'')==='customers'?'active':'' ?>">👥 Customers</a>
        <a href="orders.php"             class="<?= ($active_nav??'')==='orders'  ?'active':'' ?>">📦 Orders</a>
        <a href="register_customer.php"  class="<?= ($active_nav??'')==='reg'     ?'active':'' ?>">➕ Register Customer</a>
        <a href="create_order.php"       class="<?= ($active_nav??'')==='create'  ?'active':'' ?>">🛒 Create Order</a>
    </div>
</nav>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Cooking Class Booking') ?> | CookClass</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/app.js">
    </script>
    </head>
    <body>
<header class="site-header"><a class="brand" href="index.php?r=home"><span class="brand-mark">CC</span><span>CookClass</span></a><button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button><nav class="main-nav">
<?php if(current_user()): ?>
  <?php if(current_user()['role']==='admin'): ?>
    <a href="index.php?r=admin.dashboard">Home</a>
    <a href="index.php?r=admin.classes">Classes</a>
    <a href="index.php?r=admin.chefs">Chefs</a>
    <a href="index.php?r=admin.bookings">Bookings</a>
  <?php else: ?>
    <a href="index.php?r=student.dashboard">Home</a>
    <a href="index.php?r=classes">Classes</a>
    <a href="index.php?r=chefs">Chefs</a>
    <a href="index.php?r=student.bookings">My Bookings</a>
  <?php endif; ?>
  <span class="nav-user"><?= e(current_user()['username']) ?></span>
  <a class="nav-cta" href="index.php?r=logout">Logout</a>
<?php else: ?>
  <a href="index.php?r=home">Home</a>
  <a href="index.php?r=classes">Classes</a>
  <a href="index.php?r=chefs">Chefs</a>
  <a href="index.php?r=login">Login</a>
  <a class="nav-cta" href="index.php?r=register">Register</a>
<?php endif; ?>
</nav></header>
<main class="container"><?php if(!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div><?php endif; ?>

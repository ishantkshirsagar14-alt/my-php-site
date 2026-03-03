<?php
session_start();
$base_url = "http://localhost/webdesgine/";

if(!isset($pdo)) {
    require_once __DIR__ . '/db.php';
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserType() {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

function getDressImage($img) {
    global $base_url;
    $base_dir = __DIR__ . '/../';
    if ($img && file_exists($base_dir . 'assets/uploads/designer_uploads/' . $img)) {
        return $base_url . 'assets/uploads/designer_uploads/' . htmlspecialchars($img);
    }
    return $base_url . 'assets/uploads/dress_images/' . htmlspecialchars($img);
}

function getProfileImage($img, $name = 'User') {
    global $base_url;
    if ($img && $img !== 'default.png' && file_exists(__DIR__ . '/../assets/uploads/profile_images/' . $img)) {
        return $base_url . 'assets/uploads/profile_images/' . htmlspecialchars($img);
    }
    return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=d4af37&color=fff';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RB Designer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand text-uppercase fw-bold text-warning" href="<?php echo $base_url; ?>pages/home.php" style="letter-spacing: 2px;">
      <i class="fa-solid fa-gem"></i> RB DESIGNER
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo $base_url; ?>pages/home.php">Home</a>
        </li>
        <?php if(isLoggedIn()): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>pages/cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>pages/profile.php"><i class="fa-solid fa-user"></i> Profile</a>
            </li>
            <li class="nav-item ms-2">
                <a class="btn btn-outline-danger btn-sm" href="<?php echo $base_url; ?>pages/logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>pages/login.php">Login</a>
            </li>
            <li class="nav-item ms-2">
                <a class="btn btn-warning btn-sm fw-bold text-dark" href="<?php echo $base_url; ?>pages/signup.php">Signup</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="main-content">

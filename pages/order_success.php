<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || !isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify order belongs to user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if(!$order) {
    header("Location: home.php");
    exit();
}
?>

<div class="container my-5 text-center">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden mb-5 col-md-8 mx-auto py-5 px-3">
        <i class="fa-solid fa-circle-check text-success" style="font-size: 80px;"></i>
        <h1 class="fw-bold mt-4 text-dark">Order Successful!</h1>
        <p class="text-muted fs-5 mt-2">Thank you for your purchase. Your order has been placed successfully.</p>
        
        <div class="bg-light p-4 rounded-3 text-start my-4 mx-auto shadow-sm" style="max-width: 500px;">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Order Details</h5>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted"><i class="fa-solid fa-hashtag mb-1"></i> Order ID:</span>
                <span class="fw-bold">#<?= htmlspecialchars(str_pad($order['id'], 6, '0', STR_PAD_LEFT)) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted"><i class="fa-regular fa-calendar-days mb-1"></i> Date:</span>
                <span class="fw-bold"><?= date('M d, Y', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted"><i class="fa-solid fa-money-bill-wave mb-1"></i> Total Amount:</span>
                <span class="fw-bold text-success fs-5">$<?= number_format($order['total_amount'], 2) ?></span>
            </div>
            <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                <span class="text-muted"><i class="fa-solid fa-location-dot mb-1"></i> Delivery Address:</span>
                <span class="fw-bold text-end" style="max-width: 250px;"><?= nl2br(htmlspecialchars($order['address'])) ?></span>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="home.php" class="btn btn-warning btn-lg fw-bold shadow-sm px-5 py-2">Continue Shopping</a>
            <a href="profile.php" class="btn btn-outline-dark btn-lg shadow-sm px-5 py-2 ms-2">View Profile</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

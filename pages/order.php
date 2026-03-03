<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';

// Check cart
$stmt = $pdo->prepare("SELECT c.quantity, c.price FROM cart c WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if(empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$total_amount = 0;
foreach($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if(empty($address) || empty($phone)) {
        $error = "Please provide both address and phone number for delivery.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Create Order
            $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, address, phone, total_amount, payment_status) VALUES (?, ?, ?, ?, 'Completed')");
            $stmt_order->execute([$user_id, $address, $phone, $total_amount]);
            $order_id = $pdo->lastInsertId();
            
            // Insert order items
            $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, dress_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_cart_items = $pdo->prepare("SELECT dress_id, quantity, price FROM cart WHERE user_id = ?");
            $stmt_cart_items->execute([$user_id]);
            $cart_data = $stmt_cart_items->fetchAll();
            
            foreach($cart_data as $c_item) {
                $stmt_item->execute([$order_id, $c_item['dress_id'], $c_item['quantity'], $c_item['price']]);
            }
            
            // Clear cart
            $stmt_clear = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt_clear->execute([$user_id]);
            
            $pdo->commit();
            
            header("Location: order_success.php?id=$order_id");
            exit();
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order. " . $e->getMessage();
        }
    }
}
?>

<div class="container my-5">
    <div class="row pt-4">
        <div class="col-lg-7 mx-auto">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="bg-dark text-warning p-4 text-center">
                    <h2 class="mb-0 fw-bold"><i class="fa-solid fa-truck-fast"></i> Proceed to Checkout</h2>
                </div>
                
                <div class="card-body p-5 bg-white">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <div class="alert alert-info border-info text-dark d-flex align-items-center mb-4 pb-3 shadow-sm rounded-3">
                        <i class="fa-solid fa-money-bill-wave fs-4 me-3 text-success"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Total Due</h5>
                            <span class="fs-4 text-primary fw-bold">$<?= number_format($total_amount, 2) ?></span>
                        </div>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Delivery Address</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-location-dot text-secondary"></i></span>
                                <textarea name="address" class="form-control bg-light border-start-0 shadow-none ps-0" rows="3" required placeholder="Enter full delivery address"></textarea>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Contact Phone</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-mobile-screen text-secondary"></i></span>
                                <input type="text" name="phone" class="form-control bg-light border-start-0 shadow-none ps-0" required placeholder="+1 234 567 8900">
                            </div>
                        </div>
                        
                        <!-- Simple mockup for Payment -->
                        <div class="mb-5 pb-3 border-bottom">
                            <label class="form-label text-muted fw-bold small text-uppercase">Payment Method</label>
                            <div class="form-check p-3 rounded-3 bg-light border border-warning shadow-sm mb-2">
                                <input class="form-check-input ms-2" type="radio" name="payment" id="cod" value="cod" checked>
                                <label class="form-check-label fw-bold ms-3 w-100 d-flex justify-content-between cursor-pointer" for="cod">
                                    <span>Cash on Delivery</span>
                                    <i class="fa-solid fa-hand-holding-dollar text-success fs-5"></i>
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold py-3 shadow">
                                <i class="fa-solid fa-check-circle me-2"></i> Confirm Order
                            </button>
                            <a href="cart.php" class="btn btn-link text-secondary text-decoration-none mt-2">
                                <i class="fa-solid fa-arrow-left me-1"></i> Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

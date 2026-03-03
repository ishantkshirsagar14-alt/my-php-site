<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, c.price, d.id as dress_id, d.title, d.image FROM cart c JOIN dresses d ON c.dress_id = d.id WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total_amount = 0;
foreach($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 border-bottom pb-2 d-inline-block border-warning">Your Shopping Cart</h2>
    
    <?php if(empty($cart_items)): ?>
        <div class="text-center py-5">
            <h4 class="text-muted"><i class="fa-solid fa-cart-arrow-down mb-3 fs-1 text-secondary"></i><br>Your cart is empty.</h4>
            <a href="home.php" class="btn btn-warning mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Product</th>
                                    <th scope="col" class="text-center">Price</th>
                                    <th scope="col" class="text-center">Quantity</th>
                                    <th scope="col" class="text-center">Total</th>
                                    <th scope="col" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cart_items as $item): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                <img src="<?php echo getDressImage($item['image']); ?>" 
                                                     onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=100&q=80'" 
                                                     class="img-thumbnail me-3" style="width: 80px; height: 100px; object-fit: cover;" alt="Dress Image">
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><a href="view_dress.php?id=<?= $item['dress_id'] ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($item['title']) ?></a></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center text-muted">$<?= number_format($item['price'], 2) ?></td>
                                        <td class="text-center" style="width: 15%;">
                                            <form action="cart_handler.php" method="POST" class="d-flex justify-content-center">
                                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                                <input type="hidden" name="action" value="update_quantity">
                                                <input type="number" name="quantity" class="form-control form-control-sm text-center fw-bold" value="<?= $item['quantity'] ?>" min="1" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="text-center fw-bold text-dark">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                        <td class="text-center">
                                            <form action="cart_handler.php" method="POST">
                                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                                <input type="hidden" name="action" value="remove">
                                                <button type="submit" class="btn btn-link text-danger fs-5" title="Remove Item"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow bg-light rounded-3 p-4">
                    <h4 class="fw-bold mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Subtotal (<?= count($cart_items) ?> items)</span>
                        <span>$<?= number_format($total_amount, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom text-muted">
                        <span>Shipping</span>
                        <span class="text-success fw-bold">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 mt-2">
                        <span class="fs-5 fw-bold text-dark">Total Amount</span>
                        <span class="fs-4 fw-bold text-primary">$<?= number_format($total_amount, 2) ?></span>
                    </div>
                    
                    <a href="order.php" class="btn btn-warning btn-lg w-100 fw-bold shadow-sm d-flex justify-content-center align-items-center">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

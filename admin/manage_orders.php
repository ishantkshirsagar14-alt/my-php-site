<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];
    $new_status = '';
    
    if($action == 'confirm') $new_status = 'Confirmed';
    if($action == 'pending') $new_status = 'Pending';
    if($action == 'cancel') $new_status = 'Cancelled';
    
    if($new_status) {
        $stmt = $pdo->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
        if($stmt->execute([$new_status, $order_id])) {
            $success = "Order #{$order_id} marked as {$new_status}!";
        }
    }
}

// Fetch all orders with user details
$stmt_orders = $pdo->prepare("
    SELECT o.*, u.name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$stmt_orders->execute();
$orders = $stmt_orders->fetchAll();

// Group orders
$orderData = [];
foreach($orders as $order) {
    $orderData[$order['id']] = $order;
    $orderData[$order['id']]['items'] = [];
}

// Fetch items for these orders
if(!empty($orders)) {
    $order_ids = array_column($orders, 'id');
    $placeholders = str_repeat('?,', count($order_ids) - 1) . '?';
    $stmt_items = $pdo->prepare("
        SELECT oi.*, d.title, d.image 
        FROM order_items oi 
        JOIN dresses d ON oi.dress_id = d.id 
        WHERE oi.order_id IN ($placeholders)
    ");
    $stmt_items->execute($order_ids);
    $items = $stmt_items->fetchAll();
    
    foreach($items as $item) {
        if(isset($orderData[$item['order_id']])) {
            $orderData[$item['order_id']]['items'][] = $item;
        }
    }
}
?>

<div class="row m-0">
    <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
    <div class="col-md-9 col-lg-10 p-5 bg-light">
        <div class="container-fluid max-w-1200">
            <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
                <h2 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-box text-warning me-3"></i>Manage Orders</h2>
            </div>
            
            <?php if($success): ?>
                <div class="alert alert-success shadow-sm border-0 border-start border-5 border-success"><i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="row g-4">
                <?php if(empty($orderData)): ?>
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-box-open text-muted fs-1 mb-3 opacity-25"></i>
                        <h4 class="text-muted">No orders found.</h4>
                    </div>
                <?php else: ?>
                    <?php foreach($orderData as $order): ?>
                        <div class="col-12">
                            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-3">
                                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center px-4 py-3 border-0">
                                    <div>
                                        <h5 class="mb-0 fw-bold text-warning">Order #<?= htmlspecialchars(str_pad($order['id'], 6, '0', STR_PAD_LEFT)) ?></h5>
                                        <small class="text-secondary"><i class="fa-solid fa-calendar me-2"></i><?= date('F d, Y - h:i A', strtotime($order['created_at'])) ?></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge rounded-pill px-3 py-2 <?= $order['payment_status'] == 'Confirmed' ? 'bg-success' : (strpos($order['payment_status'], 'Cancel') !== false ? 'bg-danger' : 'bg-secondary') ?> fs-6 shadow-sm">
                                            <?= htmlspecialchars($order['payment_status']) ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body p-4 bg-white">
                                    <div class="row">
                                        <div class="col-md-5 border-end pe-4">
                                            <h6 class="fw-bold text-uppercase text-muted mb-3"><i class="fa-solid fa-address-card me-2"></i>Customer Details</h6>
                                            <p class="mb-1 fw-bold fs-5 text-dark"><?= htmlspecialchars($order['name']) ?></p>
                                            <p class="mb-1 text-muted"><i class="fa-solid fa-envelope me-2 text-warning"></i> <?= htmlspecialchars($order['email']) ?></p>
                                            <p class="mb-2 text-muted"><i class="fa-solid fa-phone me-2 text-warning"></i> <?= htmlspecialchars($order['phone']) ?></p>
                                            
                                            <div class="p-3 bg-light rounded border mt-3">
                                                <small class="text-uppercase fw-bold text-muted d-block mb-1"><i class="fa-solid fa-location-dot me-2 text-danger"></i>Delivery Address</small>
                                                <span class="fw-medium"><?= nl2br(htmlspecialchars($order['address'])) ?></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-7 ps-4">
                                            <h6 class="fw-bold text-uppercase text-muted mb-3"><i class="fa-solid fa-shirt me-2"></i>Order Items</h6>
                                            <div class="table-responsive">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <thead class="border-bottom">
                                                        <tr>
                                                            <th class="ps-0 text-muted small text-uppercase">Item</th>
                                                            <th class="text-center text-muted small text-uppercase">Qty</th>
                                                            <th class="text-end text-muted small text-uppercase">Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(!empty($order['items'])): ?>
                                                            <?php foreach($order['items'] as $item): ?>
                                                                <tr class="border-bottom border-light">
                                                                    <td class="ps-0 py-3">
                                                                        <div class="d-flex align-items-center">
                                                                            <img src="<?= getDressImage($item['image']) ?>" class="rounded shadow-sm me-3 object-fit-cover" style="width: 45px; height: 45px;" alt="dress">
                                                                            <span class="fw-bold text-dark"><?= htmlspecialchars($item['title']) ?></span>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-center py-3 fw-bold"><?= $item['quantity'] ?></td>
                                                                    <td class="text-end py-3 fw-bold text-success">$<?= number_format($item['price'], 2) ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <tr><td colspan="3" class="text-muted fst-italic py-3">Legacy order. Items details unavailable.</td></tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2" class="text-end fw-bold py-3 fs-5">Total Amount:</td>
                                                            <td class="text-end fw-bold py-3 fs-5 text-primary">$<?= number_format($order['total_amount'], 2) ?></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            
                                            <div class="mt-4 text-end">
                                                <a href="view_order.php?id=<?= $order['id'] ?>" class="btn btn-info fw-bold px-3 py-2 shadow-sm text-white me-2"><i class="fa-solid fa-eye me-1"></i> View Order</a>
                                                
                                                <?php if($order['payment_status'] != 'Confirmed'): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                        <input type="hidden" name="action" value="confirm">
                                                        <button type="submit" class="btn btn-success fw-bold px-3 py-2 shadow-sm me-1"><i class="fa-solid fa-check me-1"></i> Confirm</button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if($order['payment_status'] != 'Pending'): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                        <input type="hidden" name="action" value="pending">
                                                        <button type="submit" class="btn btn-warning fw-bold px-3 py-2 shadow-sm me-1 text-dark"><i class="fa-solid fa-clock-rotate-left me-1"></i> Pending</button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if(strpos($order['payment_status'], 'Cancel') === false): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                        <input type="hidden" name="action" value="cancel">
                                                        <button type="submit" class="btn btn-danger fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-xmark me-1"></i> Cancel</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .letter-spacing-1 { letter-spacing: 1px; }
    .transition-bg { transition: background-color 0.3s ease, color 0.3s ease; }
    .hover-bg-light:hover { background-color: #343a40 !important; color: #ffc107 !important; transform: translateX(5px); }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

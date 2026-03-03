<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_orders.php");
    exit();
}

$order_id = $_GET['id'];

// Fetch order
$stmt = $pdo->prepare("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: manage_orders.php");
    exit();
}

// Fetch items for this order
$stmt_items = $pdo->prepare("SELECT oi.*, d.title, d.image FROM order_items oi JOIN dresses d ON oi.dress_id = d.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();

$status_class = 'bg-secondary';
if($order['payment_status'] == 'Confirmed') $status_class = 'bg-success';
if(strpos($order['payment_status'], 'Cancel') !== false) $status_class = 'bg-danger';

?>

<div class="row m-0">
    <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
    <div class="col-md-9 col-lg-10 p-5 bg-light">
        <div class="container-fluid max-w-1200">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-magnifying-glass text-warning me-3"></i> Detailed Order View #<?= htmlspecialchars(str_pad($order['id'], 6, '0', STR_PAD_LEFT)) ?></h2>
                <a href="manage_orders.php" class="btn btn-dark shadow-sm fw-bold"><i class="fa-solid fa-arrow-left me-2"></i>Back to Orders</a>
            </div>
            
            <div class="mb-4">
                <span class="badge rounded-pill px-4 py-2 <?= $status_class ?> fs-5 shadow-sm">
                    Current Status: <?= htmlspecialchars($order['payment_status']) ?>
                </span>
            </div>

            <div class="card shadow-md border-0 rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-dark text-white p-4">
                    <h5 class="mb-0 text-warning fw-bold"><i class="fa-solid fa-user me-2"></i> Customer Profile & Shipping Information</h5>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0 border-end pe-4">
                            <p class="mb-1 text-muted text-uppercase small fw-bold"><i class="fa-solid fa-user me-2"></i>Name</p>
                            <p class="fs-5 fw-bold text-dark mb-4"><?= htmlspecialchars($order['name']) ?></p>
                            
                            <p class="mb-1 text-muted text-uppercase small fw-bold"><i class="fa-solid fa-envelope me-2"></i>Email Address</p>
                            <p class="fs-6 fw-bold text-dark mb-4"><?= htmlspecialchars($order['email']) ?></p>
                            
                            <p class="mb-1 text-muted text-uppercase small fw-bold"><i class="fa-solid fa-phone me-2"></i>Contact Number</p>
                            <p class="fs-6 fw-bold text-dark mb-0"><?= htmlspecialchars($order['phone']) ?></p>
                        </div>
                        <div class="col-md-6 ps-4">
                            <p class="mb-2 text-muted text-uppercase small fw-bold"><i class="fa-solid fa-location-dot me-2"></i>Full Delivery Address</p>
                            <div class="p-4 bg-light border border-secondary border-opacity-25 rounded-3 shadow-inner h-100">
                                <p class="mb-0 fw-medium fs-5" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-md border-0 rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-dark text-white p-4">
                    <h5 class="mb-0 text-warning fw-bold"><i class="fa-solid fa-list-check me-2"></i> Purchased Items Breakdown</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted border-bottom">
                                <tr>
                                    <th class="ps-5 py-3 text-uppercase small">Product</th>
                                    <th class="text-center py-3 text-uppercase small">Quantity</th>
                                    <th class="text-center py-3 text-uppercase small">Unit Price</th>
                                    <th class="text-end pe-5 py-3 text-uppercase small">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($items)): ?>
                                    <?php foreach($items as $item): 
                                        $subtotal = $item['quantity'] * $item['price'];
                                    ?>
                                    <tr>
                                        <td class="ps-5 py-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?= getDressImage($item['image']) ?>" class="rounded shadow-sm me-4 object-fit-cover border" style="width: 70px; height: 70px;" alt="dress">
                                                <span class="fw-bold text-dark fs-5"><?= htmlspecialchars($item['title']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold fs-5 text-dark"><?= $item['quantity'] ?></td>
                                        <td class="text-center fw-bold fs-5 text-muted">$<?= number_format($item['price'], 2) ?></td>
                                        <td class="text-end pe-5 fw-bold text-success fs-5">$<?= number_format($subtotal, 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted fst-italic py-5">
                                            Legacy or invalid order items.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="bg-light border-top border-2">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold py-4 fs-4 text-dark text-uppercase">Total Gross Amount:</td>
                                    <td class="text-end pe-5 fw-bold py-4 fs-3 text-primary">$<?= number_format($order['total_amount'], 2) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-danger border-danger border-opacity-50 text-center shadow-md p-4 mb-5 rounded-4 d-flex flex-column align-items-center justify-content-center">
                <i class="fa-solid fa-circle-exclamation text-danger mb-2" style="font-size: 2.5rem;"></i>
                <h4 class="fw-bold text-danger mb-1">Company Policy Rule</h4>
                <p class="mb-0 text-dark fw-bold fs-5">No Return Policy: All sales are final.</p>
            </div>

        </div>
    </div>
</div>

<style>
    .transition-bg { transition: background-color 0.3s ease, color 0.3s ease; }
    .hover-bg-light:hover { background-color: #343a40 !important; color: #ffc107 !important; transform: translateX(5px); }
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

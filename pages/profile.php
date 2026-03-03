<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get User
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get Orders
$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt_orders->execute([$user_id]);
$orders = $stmt_orders->fetchAll();

// Get Liked Dresses
$stmt_likes = $pdo->prepare("SELECT d.* FROM dresses d JOIN likes l ON d.id = l.dress_id WHERE l.user_id = ? ORDER BY l.created_at DESC");
$stmt_likes->execute([$user_id]);
$liked_dresses = $stmt_likes->fetchAll();

$error = '';
$success = '';

// Handle Order Cancellation by User
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_order_id'])) {
    $cancel_id = $_POST['cancel_order_id'];
    $stmt_check = $pdo->prepare("SELECT payment_status FROM orders WHERE id = ? AND user_id = ?");
    $stmt_check->execute([$cancel_id, $user_id]);
    $order_status = $stmt_check->fetchColumn();
    
    if($order_status && $order_status != 'Cancelled' && $order_status != 'Cancelled by User') {
        $stmt_cancel = $pdo->prepare("UPDATE orders SET payment_status = 'Cancelled by User' WHERE id = ? AND user_id = ?");
        if($stmt_cancel->execute([$cancel_id, $user_id])) {
            $success = "Order #" . str_pad($cancel_id, 6, '0', STR_PAD_LEFT) . " has been successfully cancelled.";
            // Refresh orders list
            $stmt_orders->execute([$user_id]);
            $orders = $stmt_orders->fetchAll();
        } else {
            $error = "Failed to cancel order. Please try again or contact support.";
        }
    }
}

// Handle Profile Image Upload
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_image'])) {
    if($_FILES['profile_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        $filename = $_FILES['profile_image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $filesize = $_FILES['profile_image']['size'];
        
        if(!in_array(strtolower($filetype), $allowed)) {
            $error = "Only JPG, PNG, WEBP, AVIF formats are allowed.";
        } else if($filesize > 2000000) { // 2MB limit
            $error = "File size must be under 2MB.";
        } else {
            $upload_dir = __DIR__ . '/../assets/uploads/profile_images/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_filename = uniqid('profile_') . '.' . $filetype;
            if(move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_dir . $new_filename)) {
                // Delete old image if it exists and isn't default
                if($user['profile_image'] && $user['profile_image'] !== 'default.png' && file_exists($upload_dir . $user['profile_image'])) {
                    unlink($upload_dir . $user['profile_image']);
                }
                
                $stmt_img = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                if($stmt_img->execute([$new_filename, $user_id])) {
                    $success = "Profile picture updated successfully!";
                    $user['profile_image'] = $new_filename; // Update for current view
                } else {
                    $error = "Database update failed.";
                }
            } else {
                $error = "Failed to upload image.";
            }
        }
    } else {
        $error = "Please select an image.";
    }
}
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 text-center p-4">
                <div class="position-relative d-inline-block mb-3">
                    <img src="<?php echo getProfileImage($user['profile_image'], $user['name']); ?>" 
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=d4af37&color=fff&size=150'" 
                         class="rounded-circle mx-auto d-block border border-4 border-warning shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Profile Image">
                    <button type="button" class="btn btn-warning rounded-circle position-absolute bottom-0 end-0 shadow-sm" style="width: 40px; height: 40px; transform: translate(-10px, -10px);" onclick="document.getElementById('profile_image_input').click();">
                        <i class="fa-solid fa-camera"></i>
                    </button>
                    <form method="POST" action="" enctype="multipart/form-data" id="profile_image_form" class="d-none">
                        <input type="file" name="profile_image" id="profile_image_input" accept="image/*" onchange="document.getElementById('profile_image_form').submit();">
                    </form>
                </div>
                
                <?php if($error): ?>
                    <div class="alert alert-danger py-2 px-3 text-start small mb-2"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success py-2 px-3 text-start small mb-2"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                
                <h3 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h3>
                <p class="text-muted"><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($user['email']) ?></p>
                <div class="badge bg-dark px-3 py-2 text-uppercase mb-3"><?= htmlspecialchars($user['user_type']) ?></div>
                
                <hr>
                
                <ul class="list-group list-group-flush text-start mt-3">
                    <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="fa-solid fa-phone me-2 text-warning"></i> Phone</span>
                        <span class="fw-bold"><?= htmlspecialchars($user['phone'] ?: 'N/A') ?></span>
                    </li>
                    <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center mt-2">
                        <span class="text-muted"><i class="fa-solid fa-calendar-day me-2 text-warning"></i> Joined</span>
                        <span class="fw-bold"><?= date('M Y', strtotime($user['created_at'])) ?></span>
                    </li>
                </ul>
                
                <a href="#" class="btn btn-outline-dark w-100 mt-4 fw-bold shadow-sm" onclick="alert('Profile editing coming soon!');"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Profile</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-8">
            <ul class="nav nav-tabs nav-pills nav-fill mb-4 shadow-sm bg-white rounded-3 overflow-hidden p-2" id="profileTabs" role="tablist">
                <li class="nav-item border-end" role="presentation">
                    <button class="nav-link active rounded-pill fw-bold py-3 text-dark transition-all" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" aria-selected="true"><i class="fa-solid fa-box text-warning me-2 fs-5"></i> My Orders</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold py-3 text-dark transition-all" id="likes-tab" data-bs-toggle="tab" data-bs-target="#likes" type="button" role="tab" aria-selected="false"><i class="fa-solid fa-heart text-danger me-2 fs-5"></i> Saved Designs</button>
                </li>
            </ul>
            
            <div class="tab-content" id="profileTabsContent">
                <!-- Orders Tab -->
                <div class="tab-pane fade show active" id="orders" role="tabpanel" tabindex="0">
                    <div class="card shadow-sm border-0 mb-4 p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2 text-dark"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i> Order History</h4>
                        <?php if(empty($orders)): ?>
                            <div class="text-center py-5">
                                <i class="fa-solid fa-box-open fs-1 text-muted mb-3 opacity-50"></i>
                                <p class="text-muted fs-5">You haven't placed any orders yet.</p>
                                <a href="home.php" class="btn btn-warning mt-2 fw-bold shadow-sm px-4">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive rounded-3 shadow-sm border">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="ps-4">Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold">#<?= htmlspecialchars(str_pad($order['id'], 6, '0', STR_PAD_LEFT)) ?></td>
                                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                                <td class="fw-bold text-success">$<?= number_format($order['total_amount'], 2) ?></td>
                                                <td>
                                                    <span class="badge <?= $order['payment_status'] == 'Confirmed' ? 'bg-success' : (strpos($order['payment_status'], 'Cancel') !== false ? 'bg-danger' : 'bg-secondary') ?> px-3 py-2 rounded-pill shadow-sm mb-1"><?= htmlspecialchars($order['payment_status']) ?></span>
                                                    
                                                    <?php if($order['payment_status'] == 'Confirmed'): ?>
                                                        <div class="small fw-bold text-success mt-1"><i class="fa-solid fa-check-circle me-1"></i> Your order has been confirmed.</div>
                                                    <?php elseif(strpos($order['payment_status'], 'Cancel') !== false): ?>
                                                        <div class="small fw-bold text-danger mt-1"><i class="fa-solid fa-times-circle me-1"></i> Order cancelled.</div>
                                                    <?php else: ?>
                                                        <div class="small text-muted mt-1"><i class="fa-solid fa-clock me-1"></i> Pending admin review.</div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if(strpos($order['payment_status'], 'Cancel') === false): ?>
                                                        <form method="POST" action="" class="mt-2" onsubmit="return confirm('Are you sure you want to cancel this order? It cannot be undone.');">
                                                            <input type="hidden" name="cancel_order_id" value="<?= $order['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm" style="font-size: 0.75rem;"><i class="fa-solid fa-ban me-1"></i> Cancel Order</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Likes Tab -->
                <div class="tab-pane fade" id="likes" role="tabpanel" tabindex="0">
                     <div class="card shadow-sm border-0 mb-4 p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2 text-dark"><i class="fa-solid fa-bookmark me-2 text-warning"></i> Liked Collections</h4>
                        <?php if(empty($liked_dresses)): ?>
                            <div class="text-center py-5">
                                <i class="fa-regular fa-heart fs-1 text-muted mb-3 opacity-50"></i>
                                <p class="text-muted fs-5">You haven't liked any designs yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="row row-cols-1 row-cols-md-2 g-4">
                                <?php foreach($liked_dresses as $dress): ?>
                                    <div class="col">
                                        <div class="card h-100 border-0 shadow-sm dress-card overflow-hidden rounded-4">
                                            <a href="view_dress.php?id=<?= $dress['id'] ?>" class="text-decoration-none">
                                                <div class="dress-img-container rounded-top-4" style="height: 250px;">
                                                    <img src="<?php echo getDressImage($dress['image']); ?>" 
                                                         onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&q=80'" 
                                                         class="card-img-top h-100 object-fit-cover w-100 transition-transform hover-scale" alt="Dress Image">
                                                </div>
                                            </a>
                                            <div class="card-body bg-light">
                                                <h6 class="card-title text-dark fw-bold mb-1 text-truncate"><?= htmlspecialchars($dress['title']) ?></h6>
                                                <p class="text-primary fw-bold mb-2">$<?= number_format($dress['price'], 2) ?></p>
                                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25">
                                                    <form action="<?= $base_url ?>pages/cart_handler.php" method="POST" class="w-100">
                                                        <input type="hidden" name="dress_id" value="<?= $dress['id'] ?>">
                                                        <input type="hidden" name="action" value="add">
                                                        <button type="submit" class="btn btn-dark w-100 fw-bold shadow-sm hover-bg-warning transition-all"><i class="fa-solid fa-cart-plus me-2"></i> Add to Cart</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-pills .nav-link { border: 2px solid transparent; }
    .nav-pills .nav-link:hover { background-color: #f8f9fa; border-color: #f8f9fa; }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link { background-color: var(--accent-color); color: white !important; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-color: var(--accent-color); }
    .nav-pills .nav-link.active i { color: white !important; }
    .hover-bg-warning:hover { background-color: var(--accent-color) !important; color: white !important; }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.05); }
    .transition-all { transition: all 0.3s ease; }
    .transition-transform { transition: transform 0.3s ease; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

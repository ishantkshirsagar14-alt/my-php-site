<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-3 col-lg-2 bg-dark text-white p-4 rounded-end shadow-lg" style="min-height: 80vh;">
    <h4 class="text-warning mb-4 border-bottom border-warning border-opacity-50 pb-2"><i class="fa-solid fa-user-shield me-2"></i> Admin Panel</h4>
    <ul class="nav flex-column gap-2 mb-4">
        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center hover-bg-light-opacity position-relative overflow-hidden rounded-3 <?= $current_page == 'dashboard.php' ? 'fw-bold active bg-white bg-opacity-10' : '' ?>" href="dashboard.php">
                <div class="hover-indicator bg-warning position-absolute start-0 top-0 bottom-0 w-1 opacity-0 transition-opacity"></div>
                <i class="fa-solid fa-chart-pie me-3 fs-5 text-warning w-25 text-center"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mt-2 border-top border-secondary border-opacity-25 pt-2">
            <small class="text-secondary fw-bold text-uppercase ms-2 mb-2 d-block">Inventory Management</small>
            <a class="nav-link text-white d-flex align-items-center hover-bg-light-opacity position-relative overflow-hidden rounded-3 <?= $current_page == 'upload_dress.php' ? 'fw-bold active bg-white bg-opacity-10' : '' ?>" href="upload_dress.php">
                <div class="hover-indicator bg-warning position-absolute start-0 top-0 bottom-0 w-1 opacity-0 transition-opacity"></div>
                <i class="fa-solid fa-plus-circle me-3 fs-5 text-info w-25 text-center transition-transform group-hover-spin"></i> Upload Dress
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white d-flex align-items-center hover-bg-light-opacity position-relative overflow-hidden rounded-3 <?= $current_page == 'manage_dress.php' ? 'fw-bold active bg-white bg-opacity-10' : '' ?>" href="manage_dress.php">
                <div class="hover-indicator bg-warning position-absolute start-0 top-0 bottom-0 w-1 opacity-0 transition-opacity"></div>
                <i class="fa-solid fa-list me-3 fs-5 text-success w-25 text-center transition-transform group-hover-bounce"></i> Manage Dresses
            </a>
        </li>
        <li class="nav-item mt-2 border-top border-secondary border-opacity-25 pt-2">
            <small class="text-secondary fw-bold text-uppercase ms-2 mb-2 d-block">Engagement Tracking</small>
            <a class="nav-link text-white d-flex align-items-center hover-bg-light-opacity position-relative overflow-hidden rounded-3 <?= $current_page == 'view_likes.php' ? 'fw-bold active bg-white bg-opacity-10' : '' ?>" href="view_likes.php">
                <div class="hover-indicator bg-warning position-absolute start-0 top-0 bottom-0 w-1 opacity-0 transition-opacity"></div>
                <i class="fa-solid fa-heart me-3 fs-5 text-danger w-25 text-center transition-transform group-hover-pulse"></i> View Likes
            </a>
        </li>
        <li class="nav-item mt-2 border-top border-secondary border-opacity-25 pt-2">
            <small class="text-secondary fw-bold text-uppercase ms-2 mb-2 d-block">Sales & Orders</small>
            <a class="nav-link text-white d-flex align-items-center hover-bg-light-opacity position-relative overflow-hidden rounded-3 <?= in_array($current_page, ['manage_orders.php', 'view_order.php']) ? 'fw-bold active bg-white bg-opacity-10' : '' ?>" href="manage_orders.php">
                <div class="hover-indicator bg-warning position-absolute start-0 top-0 bottom-0 w-1 opacity-0 transition-opacity"></div>
                <i class="fa-solid fa-box-open me-3 fs-5 text-warning w-25 text-center transition-transform group-hover-pulse"></i> Manage Orders
                <?php
                    // Notification badge for user cancelled orders
                    if (isset($pdo)) {
                        $cancel_count = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'Cancelled by User'")->fetchColumn();
                        if ($cancel_count > 0) {
                            echo '<span class="badge bg-danger rounded-pill ms-auto animation-pulse">' . $cancel_count . '</span>';
                        }
                    }
                ?>
            </a>
        </li>
        <li class="nav-item mt-3 pt-3 border-top border-secondary border-opacity-25 text-center">
            <a class="btn btn-outline-danger w-100 rounded-pill fw-bold" href="../pages/logout.php"><i class="fa-solid fa-power-off me-2"></i> Logout</a>
        </li>
    </ul>
</div>
<style>
    .animation-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.1); } 100% { opacity: 1; transform: scale(1); } }
</style>

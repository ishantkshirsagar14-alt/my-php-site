<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

// Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'user'")->fetchColumn();
$total_designers = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'designer'")->fetchColumn();
$total_dresses = $pdo->query("SELECT COUNT(*) FROM dresses")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
?>

<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4 d-flex align-items-center">Admin Dashboard <span class="badge bg-warning text-dark ms-3 shadow-sm" style="font-size: 0.5em; vertical-align: middle;">Live Stats</span></h2>
            
            <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
                <div class="col">
                    <div class="card bg-primary text-white h-100 p-3 shadow border-0 rounded-4 transition-transform hover-scale-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-uppercase fw-bold opacity-75">Total Users</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_users ?></h2>
                            </div>
                            <i class="fa-solid fa-users fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card bg-success text-white h-100 p-3 shadow border-0 rounded-4 transition-transform hover-scale-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-uppercase fw-bold opacity-75">Total Designers</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_designers ?></h2>
                            </div>
                            <i class="fa-solid fa-user-pen fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card bg-info text-white h-100 p-3 shadow border-0 rounded-4 transition-transform hover-scale-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-uppercase fw-bold opacity-75">Total Dresses</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_dresses ?></h2>
                            </div>
                            <i class="fa-solid fa-shirt fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card bg-warning text-dark h-100 p-3 shadow border-0 rounded-4 transition-transform hover-scale-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-uppercase fw-bold opacity-75">Total Orders</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_orders ?></h2>
                            </div>
                            <i class="fa-solid fa-cart-shopping fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mt-2">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white border-bottom border-secondary border-opacity-10 py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-fire me-2 text-danger"></i> Trending Designs</h5>
                            <a href="manage_dress.php" class="btn btn-sm btn-outline-dark rounded-pill shadow-sm py-1 px-3">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <?php
                            $trending = $pdo->query("SELECT id, title, views, likes FROM dresses ORDER BY views DESC LIMIT 5")->fetchAll();
                            ?>
                            <ul class="list-group list-group-flush shadow-sm m-2 rounded-3 border">
                                <?php foreach($trending as $index => $item): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-transparent border-bottom border-light">
                                        <div>
                                            <span class="badge <?= $index < 3 ? 'bg-warning text-dark' : 'bg-secondary' ?> rounded-pill me-2"><?= $index + 1 ?></span>
                                            <a href="../pages/view_dress.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark fw-bold hover-text-warning transition-color"><?= htmlspecialchars($item['title']) ?></a>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-dark border me-2 shadow-sm"><i class="fa-solid fa-eye text-info me-1"></i> <?= $item['views'] ?></span>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 shadow-sm"><i class="fa-solid fa-heart me-1"></i> <?= $item['likes'] ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white border-bottom border-secondary border-opacity-10 py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-clock me-2 text-primary"></i> Recent Orders</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php
                            $recent_orders = $pdo->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
                            ?>
                            <ul class="list-group list-group-flush shadow-sm m-2 rounded-3 border">
                                <?php foreach($recent_orders as $order): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-transparent border-bottom border-light">
                                        <div>
                                            <div class="fw-bold text-dark">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?> <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 ms-2 rounded-pill"><?= htmlspecialchars($order['payment_status']) ?></span></div>
                                            <small class="text-muted"><i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($order['name']) ?></small>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-primary">$<?= number_format($order['total_amount'], 2) ?></div>
                                            <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> <?= date('M d', strtotime($order['created_at'])) ?></small>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
    .hover-bg-light-opacity:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    .hover-bg-light-opacity:hover .hover-indicator {
        opacity: 1 !important;
    }
    .hover-bg-light-opacity:hover .group-hover-spin {
        transform: rotate(180deg);
    }
    .hover-bg-light-opacity:hover .group-hover-bounce {
        transform: translateY(-2px);
    }
    .hover-bg-light-opacity:hover .group-hover-pulse {
        transform: scale(1.1);
    }
    .hover-scale-sm {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-scale-sm:hover {
        transform: scale(1.02);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .w-1 { width: 4px; }
    .transition-opacity { transition: opacity 0.3s ease; }
    .transition-transform { transition: transform 0.3s ease; }
    .transition-color { transition: color 0.3s ease; }
    .hover-text-warning:hover { color: var(--accent-color) !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


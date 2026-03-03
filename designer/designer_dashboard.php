<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'designer') {
    header("Location: ../pages/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Stats for this designer
$total_dresses = $pdo->prepare("SELECT COUNT(*) FROM dresses WHERE designer_id = ?");
$total_dresses->execute([$user_id]);
$dresses_count = $total_dresses->fetchColumn();

$total_views = $pdo->prepare("SELECT SUM(views) FROM dresses WHERE designer_id = ?");
$total_views->execute([$user_id]);
$views_count = $total_views->fetchColumn() ?: 0;

$total_likes = $pdo->prepare("SELECT SUM(likes) FROM dresses WHERE designer_id = ?");
$total_likes->execute([$user_id]);
$likes_count = $total_likes->fetchColumn() ?: 0;
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="list-group shadow">
                <div class="list-group-item bg-dark text-warning fw-bold"><i class="fa-solid fa-palette"></i> Designer Panel</div>
                <a href="designer_dashboard.php" class="list-group-item list-group-item-action active text-dark fw-bold" style="background-color: var(--accent-color); border-color: var(--accent-color);"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="upload_design.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-upload"></i> Upload Design</a>
                <a href="manage_design.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-list"></i> Manage Designs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
            
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                <div class="col">
                    <div class="card bg-info text-white h-100 p-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">My Uploads</h5>
                            <h2 class="mb-0 fw-bold"><?= $dresses_count ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card bg-primary text-white h-100 p-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Total Views</h5>
                            <h2 class="mb-0 fw-bold"><?= $views_count ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card bg-danger text-white h-100 p-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Total Likes</h5>
                            <h2 class="mb-0 fw-bold"><?= $likes_count ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <h4 class="mb-3">Recent Uploads</h4>
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Design</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Views</th>
                                    <th>Likes</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_designs = $pdo->prepare("SELECT * FROM dresses WHERE designer_id = ? ORDER BY created_at DESC LIMIT 5");
                                $recent_designs->execute([$user_id]);
                                $designs = $recent_designs->fetchAll();
                                
                                if(empty($designs)):
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No designs uploaded yet.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($designs as $design): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo getDressImage($design['image']); ?>" 
                                                     onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=50&q=80'" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="img">
                                                <a href="../pages/view_dress.php?id=<?= $design['id'] ?>" class="text-decoration-none text-dark fw-bold"><?= htmlspecialchars($design['title']) ?></a>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($design['category']) ?></span></td>
                                        <td>$<?= number_format($design['price'], 2) ?></td>
                                        <td><?= $design['views'] ?></td>
                                        <td class="text-danger"><i class="fa-solid fa-heart"></i> <?= $design['likes'] ?></td>
                                        <td><?= date('M d', strtotime($design['created_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

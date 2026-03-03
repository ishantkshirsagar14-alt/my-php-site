<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}
?>

<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4 text-dark fw-bold d-flex align-items-center"><i class="fa-solid fa-chart-line me-3 text-primary"></i> Site Analytics & Users</h2>
            
            <ul class="nav nav-tabs nav-pills nav-fill mb-4 shadow-sm bg-white rounded-3 overflow-hidden p-2 border" id="analyticsTabs" role="tablist">
                <li class="nav-item border-end" role="presentation">
                    <button class="nav-link active rounded-pill fw-bold py-3 text-dark transition-all" id="likes-tab" data-bs-toggle="tab" data-bs-target="#likes-content" type="button" role="tab" aria-selected="true"><i class="fa-solid fa-heart me-2 text-danger"></i> Engagement Metrics</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold py-3 text-dark transition-all" id="users-tab" data-bs-toggle="tab" data-bs-target="#users-content" type="button" role="tab" aria-selected="false"><i class="fa-solid fa-users me-2 text-info"></i> User Directory</button>
                </li>
            </ul>
            
            <div class="tab-content" id="analyticsTabsContent">
                <!-- Likes / Views Tab -->
                <div class="tab-pane fade show active" id="likes-content" role="tabpanel" tabindex="0">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
                        <div class="card-header bg-white border-bottom border-light py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;"><i class="fa-solid fa-fire text-warning me-2"></i> Product Engagement Rank</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Rank</th>
                                            <th>Product Name</th>
                                            <th>Designer</th>
                                            <th>Total Views</th>
                                            <th>Total Likes</th>
                                            <th>Engagement Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Rank by likes and views combined simply
                                        $engagements = $pdo->query("SELECT d.*, u.name as designer_name FROM dresses d JOIN users u ON d.designer_id = u.id ORDER BY (d.likes * 5 + d.views) DESC")->fetchAll();
                                        
                                        if(empty($engagements)):
                                        ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">No engagement data available yet.</td>
                                        </tr>
                                        <?php else: ?>
                                            <?php $rank = 1; foreach($engagements as $item): ?>
                                            <?php 
                                            // Simple engagement metric: (likes / views) * 100
                                            $rate = $item['views'] > 0 ? round(($item['likes'] / $item['views']) * 100, 1) : 0; 
                                            ?>
                                            <tr class="transition-bg hover-bg-light">
                                                <td class="ps-4 fw-bold text-<?= $rank <= 3 ? 'warning fs-5' : 'secondary' ?>">#<?= $rank ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center py-1">
                                                        <img src="<?php echo getDressImage($item['image']); ?>" 
                                                             onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=50&q=80'" 
                                                             class="rounded-3 shadow-sm me-3 object-fit-cover" style="width: 45px; height: 45px;" alt="img">
                                                        <a href="../pages/view_dress.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark fw-bold hover-text-warning transition-color"><?= htmlspecialchars($item['title']) ?></a>
                                                    </div>
                                                </td>
                                                <td class="text-muted"><?= htmlspecialchars($item['designer_name']) ?></td>
                                                <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 fs-6 px-3 py-2"><i class="fa-solid fa-eye me-1"></i> <?= $item['views'] ?></span></td>
                                                <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fs-6 px-3 py-2"><i class="fa-solid fa-heart me-1"></i> <?= $item['likes'] ?></span></td>
                                                <td>
                                                    <div class="progress" style="height: 10px;" title="<?= $rate ?>%">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= min(100, $rate * 5) ?>%;" aria-valuenow="<?= $rate ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <small class="text-muted d-block mt-1"><?= $rate ?>% Like ratio</small>
                                                </td>
                                            </tr>
                                            <?php $rank++; endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Users Tab -->
                <div class="tab-pane fade" id="users-content" role="tabpanel" tabindex="0">
                     <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
                        <div class="card-header bg-white border-bottom border-light py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;"><i class="fa-solid fa-address-book text-info me-2"></i> Registered Users</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">User Details</th>
                                            <th>Contact</th>
                                            <th>Role</th>
                                            <th>Status / Joined</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
                                        
                                        if(empty($users)):
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">No users found.</td>
                                        </tr>
                                        <?php else: ?>
                                            <?php foreach($users as $user): ?>
                                            <tr class="transition-bg hover-bg-light">
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center py-2">
                                                        <img src="<?php echo getProfileImage($user['profile_image'], $user['name']); ?>" 
                                                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=333&color=fff'" 
                                                             class="rounded-circle shadow-sm me-3 object-fit-cover border border-2 border-white" style="width: 50px; height: 50px;" alt="user">
                                                        <div>
                                                            <div class="fw-bold text-dark"><?= htmlspecialchars($user['name']) ?></div>
                                                            <small class="text-muted">ID: #<?= str_pad($user['id'], 4, '0', STR_PAD_LEFT) ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-1"><i class="fa-solid fa-envelope text-muted me-2 width-15 text-center"></i> <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($user['email']) ?></a></div>
                                                    <div><i class="fa-solid fa-phone text-muted me-2 width-15 text-center"></i> <?= htmlspecialchars($user['phone'] ?: 'N/A') ?></div>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $badge_color = 'secondary';
                                                        if($user['user_type'] == 'admin') $badge_color = 'danger';
                                                        if($user['user_type'] == 'designer') $badge_color = 'primary';
                                                    ?>
                                                    <span class="badge bg-<?= $badge_color ?> rounded-pill px-3 py-2 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;"><?= htmlspecialchars($user['user_type']) ?></span>
                                                </td>
                                                <td>
                                                    <div class="text-muted"><i class="fa-regular fa-calendar-alt me-1"></i> Joined: <?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                                                    <div class="small fw-bold text-success mt-1"><i class="fa-solid fa-circle text-success me-1" style="font-size: 8px;"></i> Active</div>
                                                </td>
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
    </div>
</div>

<style>
    .hover-bg-light-opacity:hover { background-color: rgba(255, 255, 255, 0.1); }
    .hover-bg-light-opacity:hover .hover-indicator { opacity: 1 !important; }
    .w-1 { width: 4px; }
    .transition-opacity { transition: opacity 0.3s ease; }
    .transition-color { transition: color 0.3s ease; }
    .hover-text-warning:hover { color: var(--accent-color) !important; }
    .transition-bg { transition: background-color 0.2s ease; }
    .hover-bg-light:hover { background-color: #f8f9fa !important; }
    .width-15 { width: 15px; display: inline-block; }
    .nav-pills .nav-link { border: 2px solid transparent; }
    .nav-pills .nav-link:hover { background-color: #f8f9fa; border-color: #f8f9fa; }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link { background-color: var(--accent-color); color: white !important; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-color: var(--accent-color); }
    .nav-pills .nav-link.active i { color: white !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


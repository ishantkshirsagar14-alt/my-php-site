<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

$success = '';
$error = '';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image to delete file
    $stmt_img = $pdo->prepare("SELECT image FROM dresses WHERE id = ?");
    $stmt_img->execute([$id]);
    $img = $stmt_img->fetchColumn();
    
    $stmt = $pdo->prepare("DELETE FROM dresses WHERE id = ?");
    if($stmt->execute([$id])) {
        if($img) {
            if(file_exists(__DIR__ . '/../assets/uploads/dress_images/' . $img)) {
                unlink(__DIR__ . '/../assets/uploads/dress_images/' . $img);
            }
            if(file_exists(__DIR__ . '/../assets/uploads/designer_uploads/' . $img)) {
                unlink(__DIR__ . '/../assets/uploads/designer_uploads/' . $img);
            }
        }
        $success = "Dress deleted successfully.";
    } else {
        $error = "Failed to delete dress.";
    }
}
?>

<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4 text-dark fw-bold d-flex align-items-center"><i class="fa-solid fa-list-check me-3 text-success"></i> Manage Inventory</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success alert-auto-dismiss rounded-3 shadow-sm border-0 border-start border-4 border-success"><i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger alert-auto-dismiss rounded-3 shadow-sm border-0 border-start border-4 border-danger"><i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white border-bottom border-light py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;">All Dresses</h5>
                    <a href="upload_dress.php" class="btn btn-sm btn-dark px-3 rounded-pill fw-bold shadow-sm"><i class="fa-solid fa-plus me-1"></i> Add New</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Designer</th>
                                    <th>Stats</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $dresses = $pdo->query("SELECT d.*, u.name as designer_name FROM dresses d JOIN users u ON d.designer_id = u.id ORDER BY d.created_at DESC")->fetchAll();
                                
                                if(empty($dresses)):
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted opacity-75"><i class="fa-solid fa-box-open fs-1 mb-3 d-block"></i> No dresses found in inventory.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($dresses as $dress): ?>
                                    <tr class="transition-bg hover-bg-light">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                <img src="<?php echo getDressImage($dress['image']); ?>" 
                                                     onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=80&q=80'" 
                                                     class="rounded-3 shadow-sm me-3 object-fit-cover" style="width: 60px; height: 60px;" alt="img">
                                                <div>
                                                    <a href="../pages/view_dress.php?id=<?= $dress['id'] ?>" class="text-decoration-none text-dark fw-bold hover-text-warning transition-color"><?= htmlspecialchars($dress['title']) ?></a>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-secondary rounded-pill px-3 py-2"><?= htmlspecialchars($dress['category']) ?></span></td>
                                        <td class="fw-bold text-dark">$<?= number_format($dress['price'], 2) ?></td>
                                        <td class="text-muted"><i class="fa-solid fa-user-pen me-1 fs-6"></i> <?= htmlspecialchars($dress['designer_name']) ?></td>
                                        <td>
                                            <div class="small fw-bold text-secondary">
                                                <span class="me-2" title="Views"><i class="fa-solid fa-eye text-info"></i> <?= $dress['views'] ?></span>
                                                <span title="Likes"><i class="fa-solid fa-heart text-danger"></i> <?= $dress['likes'] ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill me-1" onclick="alert('Inline editing can be implemented using Modals.')" title="Edit"><i class="fa-solid fa-pen"></i></button>
                                            <a href="?delete=<?= $dress['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Are you sure you want to delete this dress?');" title="Delete"><i class="fa-solid fa-trash-can"></i></a>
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

<style>
    .hover-bg-light-opacity:hover { background-color: rgba(255, 255, 255, 0.1); }
    .hover-bg-light-opacity:hover .hover-indicator { opacity: 1 !important; }
    .w-1 { width: 4px; }
    .transition-opacity { transition: opacity 0.3s ease; }
    .transition-color { transition: color 0.3s ease; }
    .hover-text-warning:hover { color: var(--accent-color) !important; }
    .transition-bg { transition: background-color 0.2s ease; }
    .hover-bg-light:hover { background-color: #f8f9fa !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


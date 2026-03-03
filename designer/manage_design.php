<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'designer') {
    header("Location: ../pages/login.php");
    exit();
}

$success = '';
$error = '';
$designer_id = $_SESSION['user_id'];

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Check if it belongs to this designer
    $stmt_check = $pdo->prepare("SELECT image FROM dresses WHERE id = ? AND designer_id = ?");
    $stmt_check->execute([$id, $designer_id]);
    $img = $stmt_check->fetchColumn();
    
    if($img !== false) {
        $stmt = $pdo->prepare("DELETE FROM dresses WHERE id = ? AND designer_id = ?");
        if($stmt->execute([$id, $designer_id])) {
            if(file_exists(__DIR__ . '/../assets/uploads/dress_images/' . $img)) {
                unlink(__DIR__ . '/../assets/uploads/dress_images/' . $img);
            }
            if(file_exists(__DIR__ . '/../assets/uploads/designer_uploads/' . $img)) {
                unlink(__DIR__ . '/../assets/uploads/designer_uploads/' . $img);
            }
            $success = "Design deleted successfully.";
        } else {
            $error = "Failed to delete design.";
        }
    } else {
        $error = "Unauthorized to delete this design.";
    }
}
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="list-group shadow">
                <div class="list-group-item bg-dark text-warning fw-bold"><i class="fa-solid fa-palette"></i> Designer Panel</div>
                <a href="designer_dashboard.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="upload_design.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-upload"></i> Upload Design</a>
                <a href="manage_design.php" class="list-group-item list-group-item-action active text-dark fw-bold" style="background-color: var(--accent-color); border-color: var(--accent-color);"><i class="fa-solid fa-list"></i> Manage Designs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <h2 class="mb-4">Manage My Designs</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $dresses = $pdo->prepare("SELECT * FROM dresses WHERE designer_id = ? ORDER BY created_at DESC");
                                $dresses->execute([$designer_id]);
                                $dresses = $dresses->fetchAll();
                                
                                if(empty($dresses)):
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No designs uploaded yet.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($dresses as $dress): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo getDressImage($dress['image']); ?>" 
                                                     onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=50&q=80'" 
                                                     class="rounded me-2" style="width: 50px; height: 50px; object-fit: cover;" alt="img">
                                                <a href="../pages/view_dress.php?id=<?= $dress['id'] ?>" class="text-decoration-none text-dark fw-bold"><?= htmlspecialchars($dress['title']) ?></a>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($dress['category']) ?></span></td>
                                        <td>$<?= number_format($dress['price'], 2) ?></td>
                                        <td><i class="fa-solid fa-eye text-muted"></i> <?= $dress['views'] ?></td>
                                        <td class="text-danger"><i class="fa-solid fa-heart"></i> <?= $dress['likes'] ?></td>
                                        <td>
                                            <a href="?delete=<?= $dress['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this design?');"><i class="fa-solid fa-trash-can"></i></a>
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'designer') {
    header("Location: ../pages/login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $price = (float)$_POST['price'];
    $designer_id = $_SESSION['user_id'];

    // Image Upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $filesize = $_FILES['image']['size'];
        
        if(!in_array(strtolower($filetype), $allowed)) {
            $error = "Only JPG, PNG, WEBP, AVIF formats are allowed.";
        } else if($filesize > 5000000) { // 5MB limit
            $error = "File size must be under 5MB.";
        } else {
            // Check directory
            $upload_dir = __DIR__ . '/../assets/uploads/designer_uploads/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_filename = uniqid('design_') . '.' . $filetype;
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                
                $stmt = $pdo->prepare("INSERT INTO dresses (title, description, category, price, image, designer_id) VALUES (?, ?, ?, ?, ?, ?)");
                if($stmt->execute([$title, $description, $category, $price, $new_filename, $designer_id])) {
                    $success = "Design uploaded successfully!";
                } else {
                    $error = "Database insertion failed.";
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
        <div class="col-md-3 mb-4">
            <div class="list-group shadow">
                <div class="list-group-item bg-dark text-warning fw-bold"><i class="fa-solid fa-palette"></i> Designer Panel</div>
                <a href="designer_dashboard.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="upload_design.php" class="list-group-item list-group-item-action active text-dark fw-bold" style="background-color: var(--accent-color); border-color: var(--accent-color);"><i class="fa-solid fa-upload"></i> Upload Design</a>
                <a href="manage_design.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-list"></i> Manage Designs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <h2 class="mb-4">Upload New Design</h2>
            
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Dress Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="Saree">Saree</option>
                                    <option value="Kurti">Kurti</option>
                                    <option value="Salwar">Salwar</option>
                                    <option value="Dress">Dress</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Price ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" required accept="image/*">
                            </div>
                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-warning px-5 fw-bold"><i class="fa-solid fa-cloud-arrow-up"></i> Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

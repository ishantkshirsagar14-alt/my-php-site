<?php
require_once __DIR__ . '/../includes/header.php';

if(!isLoggedIn() || getUserType() !== 'admin') {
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
    $designer_id = $_SESSION['user_id']; // For admin upload, assign to self or let them pick. For simplicity, assign to admin.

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
            $upload_dir = __DIR__ . '/../assets/uploads/dress_images/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_filename = uniqid('dress_') . '.' . $filetype;
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                
                $stmt = $pdo->prepare("INSERT INTO dresses (title, description, category, price, image, designer_id) VALUES (?, ?, ?, ?, ?, ?)");
                if($stmt->execute([$title, $description, $category, $price, $new_filename, $designer_id])) {
                    $success = "Dress uploaded successfully!";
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

<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4 text-dark fw-bold d-flex align-items-center"><i class="fa-solid fa-cloud-arrow-up me-3 text-info"></i> Upload New Dress</h2>
            
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white border-bottom border-light py-3">
                    <h5 class="mb-0 fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;"><i class="fa-solid fa-info-circle me-2 text-primary"></i> Product Details</h5>
                </div>
                <div class="card-body p-4 bg-light">
                    <?php if($error): ?>
                        <div class="alert alert-danger alert-auto-dismiss rounded-3 shadow-sm border-0 border-start border-4 border-danger"><i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                        <div class="alert alert-success alert-auto-dismiss rounded-3 shadow-sm border-0 border-start border-4 border-success"><i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row g-4 mb-4">
                            <div class="col-md-8">
                                <label class="form-label fw-bold text-dark small text-uppercase">Dress Title</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-tag"></i></span>
                                    <input type="text" name="title" class="form-control bg-white border-start-0 shadow-none focus-ring focus-ring-warning" required placeholder="e.g. Royal Blue Silk Saree">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Category</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-layer-group"></i></span>
                                    <select name="category" class="form-select bg-white border-start-0 shadow-none focus-ring focus-ring-warning" required>
                                        <option value="Saree">Saree</option>
                                        <option value="Kurti">Kurti</option>
                                        <option value="Salwar">Salwar</option>
                                        <option value="Dress">Dress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark small text-uppercase">Description</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted border-end-0 align-items-start pt-2"><i class="fa-solid fa-align-left"></i></span>
                                    <textarea name="description" rows="4" class="form-control bg-white border-start-0 shadow-none focus-ring focus-ring-warning" required placeholder="Describe the fabric, style, and occasions."></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Price ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success border-end-0 fw-bold">$</span>
                                    <input type="number" step="0.01" name="price" class="form-control bg-white border-start-0 shadow-none focus-ring focus-ring-warning text-dark fw-bold fs-5" required placeholder="0.00">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Product Image</label>
                                <div class="input-group">
                                    <input type="file" name="image" class="form-control bg-white shadow-none focus-ring focus-ring-warning" required accept="image/*" id="imageInput">
                                    <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-image"></i></span>
                                </div>
                                <div class="mt-2 text-center d-none" id="imagePreviewContainer">
                                    <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail shadow-sm rounded-3" style="max-height: 150px;">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end border-top pt-4">
                            <button type="submit" class="btn btn-dark btn-lg px-5 fw-bold shadow hover-bg-warning transition-color border-0">
                                <i class="fa-solid fa-cloud-arrow-up me-2"></i> Upload Product
                            </button>
                        </div>
                    </form>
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
    .hover-bg-warning:hover { background-color: var(--accent-color) !important; color: white !important; }
    .transition-color { transition: all 0.3s ease; }
</style>

<script>
    // Simple image preview JS
    document.getElementById('imageInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').setAttribute('src', e.target.result);
                document.getElementById('imagePreviewContainer').classList.remove('d-none');
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


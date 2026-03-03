<?php
require_once __DIR__ . '/../includes/header.php';

if(!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$id = (int)$_GET['id'];

// Increment views (Only increment once per session to be realistic, or just always. We'll do always as per "View count increases on each visit")
$pdo->query("UPDATE dresses SET views = views + 1 WHERE id = $id");

// Fetch dress
$stmt = $pdo->prepare("SELECT d.*, u.name as designer_name FROM dresses d JOIN users u ON d.designer_id = u.id WHERE d.id = ?");
$stmt->execute([$id]);
$dress = $stmt->fetch();

if(!$dress) {
    echo "<div class='container my-5 text-center'><h3>Design not found.</h3><a href='home.php' class='btn btn-warning'>Go Back</a></div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

// Get user array of liked dresses
$is_liked = false;
if(isLoggedIn()) {
    $like_stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE user_id = ? AND dress_id = ?");
    $like_stmt->execute([$_SESSION['user_id'], $id]);
    $is_liked = $like_stmt->fetchColumn() > 0;
}
?>

<div class="container my-5">
    <div class="row bg-white p-4 rounded shadow-sm align-items-center">
        <div class="col-md-5">
            <img src="<?php echo getDressImage($dress['image']); ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&q=80'" 
                 class="img-fluid rounded shadow-sm" alt="Dress Image">
        </div>
        <div class="col-md-7 ps-md-5 mt-4 mt-md-0">
            <span class="badge bg-warning text-dark mb-2 fs-6 px-3 py-2"><?= htmlspecialchars($dress['category']) ?></span>
            <h1 class="fw-bold mb-3"><?= htmlspecialchars($dress['title']) ?></h1>
            <h4 class="text-primary mb-3 fw-bold">$<?= number_format($dress['price'], 2) ?></h4>
            <p class="text-muted"><i class="fa-solid fa-user-pen"></i> Designed By: <strong><?= htmlspecialchars($dress['designer_name']) ?></strong></p>
            
            <hr>
            
            <p class="fs-5 lh-lg"><?= nl2br(htmlspecialchars($dress['description'])) ?></p>
            
            <div class="d-flex align-items-center mb-4 mt-4 stats-container bg-light p-3 rounded d-inline-block">
                <span class="me-4 fs-5 text-dark"><i class="fa-solid fa-eye text-info"></i> <?= $dress['views'] ?> Views</span>
                
                <button class="btn-like <?= $is_liked ? 'liked' : '' ?> fs-5" data-id="<?= $dress['id'] ?>" title="Like">
                    <i class="fa-<?= $is_liked ? 'solid' : 'regular' ?> fa-heart text-danger"></i>
                </button>
                <span class="like-count fs-5 ms-2 text-dark fw-bold"><?= $dress['likes'] ?> Likes</span>
            </div>
            
            <form action="<?= $base_url ?>pages/cart_handler.php" method="POST" class="mt-4">
                <input type="hidden" name="dress_id" value="<?= $dress['id'] ?>">
                <input type="hidden" name="action" value="add">
                <div class="row g-3 config-panel align-items-end">
                    <div class="col-auto">
                        <label class="form-label text-muted fw-bold">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control text-center fw-bold" style="width: 80px;">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-dark btn-lg px-4 shadow-sm hover-text-warning">
                            <i class="fa-solid fa-cart-shopping mb-1"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

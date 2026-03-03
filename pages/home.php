<?php
require_once __DIR__ . '/../includes/header.php';

// Fetch all dresses
$stmt = $pdo->query("SELECT d.*, u.name as designer_name FROM dresses d JOIN users u ON d.designer_id = u.id ORDER BY d.created_at DESC");
$dresses = $stmt->fetchAll();

// Get user array of liked dresses
$liked_dresses = [];
if(isLoggedIn()) {
    $like_stmt = $pdo->prepare("SELECT dress_id FROM likes WHERE user_id = ?");
    $like_stmt->execute([$_SESSION['user_id']]);
    $liked_dresses = $like_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}
?>

<!-- Hero Banner -->
<section class="hero-banner">
    <div>
        <h1>Exquisite Elegance</h1>
        <p>Discover the finest designer collections for every occasion.</p>
        <a href="#collection" class="btn btn-warning btn-lg mt-3 fw-bold shadow-sm">Shop the Collection</a>
    </div>
</section>

<div class="container my-5" id="collection">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-3 border-bottom pb-2 d-inline-block border-warning">Latest Arrivals</h2>
        </div>
    </div>

    <!-- Dress Grid -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach($dresses as $dress): ?>
            <?php 
                $is_liked = in_array($dress['id'], $liked_dresses);
            ?>
            <div class="col">
                <div class="card h-100 dress-card">
                    <span class="dress-category-badge"><?= htmlspecialchars($dress['category']) ?></span>
                    <a href="<?php echo $base_url; ?>pages/view_dress.php?id=<?= $dress['id'] ?>" class="text-decoration-none">
                        <div class="dress-img-container">
                            <!-- Show placeholder or actual image based on what's available -->
                            <img src="<?php echo getDressImage($dress['image']); ?>" 
                                 onerror="this.src='https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&q=80'" 
                                 class="card-img-top" alt="Dress Image">
                        </div>
                    </a>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title text-dark m-0"><?= htmlspecialchars($dress['title']) ?></h5>
                            <span class="price-tag">$<?= number_format($dress['price'], 2) ?></span>
                        </div>
                        <p class="card-text text-muted small mb-2">By <?= htmlspecialchars($dress['designer_name']) ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top pb-1">
                            <div class="stats-container">
                                <span class="me-3" title="Views"><i class="fa-solid fa-eye"></i> <?= $dress['views'] ?></span>
                                
                                <button class="btn-like <?= $is_liked ? 'liked' : '' ?>" data-id="<?= $dress['id'] ?>" title="Like">
                                    <i class="fa-<?= $is_liked ? 'solid' : 'regular' ?> fa-heart"></i>
                                </button>
                                <span class="like-count"><?= $dress['likes'] ?> Likes</span>
                            </div>
                            
                            <form action="<?= $base_url ?>pages/cart_handler.php" method="POST" class="d-inline">
                                <input type="hidden" name="dress_id" value="<?= $dress['id'] ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn btn-sm btn-dark hover-text-warning">
                                    <i class="fa-solid fa-cart-plus"></i> Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($dresses)): ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No designs available yet.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Check if it's the specific admin user format allowed
    // Prompt says Username: Rutuja, Password: 12345
    // Our DB has admin@fashion.local and '12345' hashed for admin
    
    if (empty($email) || empty($password)) {
        $error = "Email/Username and Password are required.";
    } else {
        // Allow login by name or email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (email = ? OR name = ?) AND user_type = 'admin'");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid admin credentials.";
        }
    }
}
?>

<div class="container">
    <div class="auth-container border-top border-4 border-info shadow-lg auth-admin">
        <div class="text-center mb-4">
            <h2 class="text-info m-0"><i class="fa-solid fa-user-shield text-info"></i> Admin Access</h2>
            <p class="text-muted small">System Management Panel</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username / Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-info text-dark border-info"><i class="fa-solid fa-user-tie"></i></span>
                    <input type="text" name="email" class="form-control" required placeholder="example: admin@fashion.local">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-info text-dark border-info"><i class="fa-solid fa-key"></i></span>
                    <input type="password" name="password" class="form-control" required placeholder="Enter admin password">
                </div>
            </div>
            <button type="submit" class="btn btn-info w-100 fw-bold py-2 text-white">Secure Login</button>
            <div class="text-center mt-3">
                <a href="../pages/home.php" class="text-secondary text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Back to Home</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

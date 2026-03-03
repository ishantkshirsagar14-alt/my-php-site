</div> <!-- Close main-content -->

<footer class="bg-dark text-secondary text-center py-4 mt-5 border-top border-secondary border-opacity-25">
    <div class="container">
        <h5 class="text-warning text-uppercase mb-3" style="letter-spacing: 2px;"><i class="fa-solid fa-gem"></i> RB Designer</h5>
        <p class="mb-3 small">A luxurious collection of high-fashion designs.</p>
        <div class="social-links mb-4">
            <a href="#" class="text-secondary mx-3 fs-5 hover-text-warning"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="text-secondary mx-3 fs-5 hover-text-warning"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="text-secondary mx-3 fs-5 hover-text-warning"><i class="fa-brands fa-twitter"></i></a>
        </div>
        <div class="d-flex justify-content-center gap-4 mb-3 small">
            <?php if(isLoggedIn()): ?>
                <?php if(getUserType() == 'admin'): ?>
                    <a href="<?php echo $base_url; ?>admin/dashboard.php" class="text-secondary text-decoration-none hover-text-warning">Management</a>
                <?php elseif(getUserType() == 'designer'): ?>
                    <a href="<?php echo $base_url; ?>designer/designer_dashboard.php" class="text-secondary text-decoration-none hover-text-warning">Studio</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>admin/admin_login.php" class="text-secondary text-decoration-none hover-text-warning" style="opacity: 0.5;">Staff Portal</a>
            <?php endif; ?>
            <a href="#" class="text-secondary text-decoration-none hover-text-warning">Privacy Policy</a>
            <a href="#" class="text-secondary text-decoration-none hover-text-warning">Terms of Service</a>
        </div>
        <small class="text-muted opacity-50">&copy; <?php echo date('Y'); ?> RB Designer. All rights reserved.</small>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (for AJAX if needed) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>var base_url = '<?php echo $base_url; ?>';</script>
<!-- Custom JS -->
<script src="<?php echo $base_url; ?>assets/js/main.js"></script>
</body>
</html>

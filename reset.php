<?php
require 'includes/db.php';
$hash = password_hash('12345', PASSWORD_BCRYPT);
$stmt = $pdo->prepare("UPDATE users SET password = ?");
$stmt->execute([$hash]);
echo "Passwords reset successfully.";
?>

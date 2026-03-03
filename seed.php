<?php
require 'includes/db.php';

$password = password_hash('12345', PASSWORD_BCRYPT);

// Admin
$stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, phone, user_type) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['Rutuja', 'admin@fashion.local', $password, '0000000000', 'admin']);

// Designer
$stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, phone, user_type) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['Anita Dongre', 'designer@fashion.local', $password, '1111111111', 'designer']);

// Normal User
$stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, phone, user_type) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['Test User', 'user@fashion.local', $password, '2222222222', 'user']);

echo "Users seeded successfully.";
?>

<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = $_SESSION['user_id'];
    
    if($action == 'add') {
        $dress_id = (int)$_POST['dress_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        // Fetch price
        $stmt_price = $pdo->prepare("SELECT price FROM dresses WHERE id = ?");
        $stmt_price->execute([$dress_id]);
        $price = $stmt_price->fetchColumn();
        
        if($price !== false) {
            // Check if already in cart
            $stmt_check = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND dress_id = ?");
            $stmt_check->execute([$user_id, $dress_id]);
            $existing = $stmt_check->fetch();
            
            if($existing) {
                // Update quantity
                $new_quantity = $existing['quantity'] + $quantity;
                $stmt_up = $pdo->prepare("UPDATE cart SET quantity = ?, price = ? WHERE id = ?");
                $stmt_up->execute([$new_quantity, $price, $existing['id']]);
            } else {
                // Insert new
                $stmt_in = $pdo->prepare("INSERT INTO cart (user_id, dress_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt_in->execute([$user_id, $dress_id, $quantity, $price]);
            }
        }
        header("Location: cart.php");
        exit();
        
    } elseif($action == 'update_quantity') {
        $cart_id = (int)$_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        
        if($quantity > 0) {
            $stmt_up = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt_up->execute([$quantity, $cart_id, $user_id]);
        } else {
            // If quantity zero or less, remove
            $stmt_del = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt_del->execute([$cart_id, $user_id]);
        }
        header("Location: cart.php");
        exit();
        
    } elseif($action == 'remove') {
        $cart_id = (int)$_POST['cart_id'];
        
        $stmt_del = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt_del->execute([$cart_id, $user_id]);
        
        header("Location: cart.php");
        exit();
    }
}

header("Location: home.php");
exit();
?>

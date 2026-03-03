<?php
require 'includes/db.php';

$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    dress_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (dress_id) REFERENCES dresses(id) ON DELETE CASCADE
)";
$pdo->exec($sql);

echo "Table order_items created if not exists.";
?>

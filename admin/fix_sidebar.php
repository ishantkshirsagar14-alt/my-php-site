<?php
$files = [
    'dashboard.php',
    'upload_dress.php',
    'manage_dress.php',
    'view_likes.php',
    'manage_orders.php',
    'view_order.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    // Find the start of the sidebar: <!-- Sidebar -->
    $start = strpos($content, '<!-- Sidebar -->');
    if ($start !== false) {
        // Find the start of Main Content: <!-- Main Content -->
        $end = strpos($content, '<!-- Main Content -->', $start);
        if ($end !== false) {
            $new_content = substr($content, 0, $start) . "<!-- Sidebar -->\n        <?php include 'sidebar.php'; ?>\n        \n        " . substr($content, $end);
            file_put_contents($file, $new_content);
            echo "Updated $file\n";
        }
    }
}
?>

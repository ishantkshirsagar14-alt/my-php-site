<?php
$file = 'admin/view_order.php';
$content = file_get_contents($file);

$target1 = "if(\$order['payment_status'] == 'Cancelled') \$status_class = 'bg-danger';";
$replacement1 = "if(strpos(\$order['payment_status'], 'Cancel') !== false) \$status_class = 'bg-danger';";
$content = str_replace($target1, $replacement1, $content);

file_put_contents($file, $content);
echo "view_order.php updated.";
?>

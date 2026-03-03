<?php
$file = 'admin/manage_orders.php';
$content = file_get_contents($file);

$target1 = "(\$order['payment_status'] == 'Cancelled' ? 'bg-danger' : 'bg-secondary')";
$replacement1 = "(strpos(\$order['payment_status'], 'Cancel') !== false ? 'bg-danger' : 'bg-secondary')";
$content = str_replace($target1, $replacement1, $content);

$target2 = "<?php if(\$order['payment_status'] != 'Cancelled'): ?>";
$replacement2 = "<?php if(strpos(\$order['payment_status'], 'Cancel') === false): ?>";
$content = str_replace($target2, $replacement2, $content);

file_put_contents($file, $content);
echo "manage_orders.php updated.";
?>

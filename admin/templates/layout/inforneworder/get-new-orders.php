<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');

header('Content-Type: application/json');


$sqlCount = "SELECT COUNT(*) as total FROM orders WHERE status='pending'";
$stmt = $conn->query($sqlCount);
$result = $stmt->fetch(PDO::FETCH_ASSOC);


$sqlOrders = "
SELECT 
o.user_id,
u.email,
u.fullname 
FROM orders o
LEFT JOIN users u ON o.user_id = u.id
WHERE o.status = 'pending'
LIMIT 5
";

$stmt2 = $conn->query($sqlOrders);
$orders = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'count' => $result['total'],
    'orders' => $orders
]);
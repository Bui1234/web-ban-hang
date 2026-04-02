<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
$user_id = $_POST['user_id'] ?? 0;

// cập nhật trạng thái (ví dụ thêm cột is_read)
$sql = "UPDATE orders SET is_read = 1 WHERE user_id = $user_id AND status='pending'";
$conn->query($sql);

echo json_encode(['success' => true]);
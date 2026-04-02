<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['iduser'])) {

    header('Content-Type: application/json');

    $id = (int) $_POST['iduser'];

    if ($id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID không hợp lệ.'
        ]);
        exit;
    }
    try {
        $result = delete('users', ['id' => $id]);
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Xóa tài khoản thành công.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản để xóa.'
            ]);
        }
    } catch (PDOException $e) {
      if ($e->getCode() === '23000' && str_contains($e->getMessage(), '1451')) {
            echo json_encode([
                'success' => false,
                'message' => 'Không thể xóa danh mục vì còn sản phẩm liên quan.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ]);
        }
    }
    
    exit();
}

<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category_product'])) {
    header('Content-Type: application/json');
    $name_category_product = trim(htmlspecialchars($_POST['name_category_product']));
    $data = [
        'name_category' => $name_category_product
       
    ];
    $result = insert('category_product', $data);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Thêm danh mục thành công.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Thêm danh mục thất bại.'
        ]);
    }
    exit;
}elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category_product'])){
     header('Content-Type: application/json');
    $id = (int)$_POST['id_category_product']; // Lấy ID cần cập nhật
    $name_category_product = trim(htmlspecialchars($_POST['name_category_product']));
    $data = [
        'name_category' => $name_category_product
    ];
    $condition = [
        'id_category_product' => $id
    ];
   $result =  update('category_product', $data, $condition); // Gọi hàm update đúng cách
       if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Sửa danh mục thành công.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Sửa danh mục thất bại.'
        ]);
    }

    exit();
}
else {
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idcategory'])) {
    header('Content-Type: application/json');
    $id = (int)$_POST['idcategory'];
    try {
        $result = delete('category_product', ['id_category_product' => $id]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Xóa danh mục thành công.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Không thể xóa danh mục. Có thể không tồn tại hoặc đang bị ràng buộc.'
            ]);
        }
    } catch (PDOException $e) {
        //23000 lỗi vi phạm toàn vẹn và 1451 lỗi ràng buộc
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

}
?>

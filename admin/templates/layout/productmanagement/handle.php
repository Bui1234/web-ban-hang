<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
if (isset($_POST['add_product'])) {
    $name_product = trim(htmlspecialchars($_POST['name_product']));
    $code_product = trim(htmlspecialchars($_POST['code_product']));
    $price_product = trim(htmlspecialchars($_POST['price_product']));
    $discount_product = trim(htmlspecialchars($_POST['discount_product']));
    $sale_product = trim(htmlspecialchars($_POST['sale_product']));
    $quantity_product = trim(htmlspecialchars($_POST['quantity_product']));
    $type_product = trim(htmlspecialchars($_POST['type_product']));
    $describe_product = trim(htmlspecialchars($_POST['short_description']));
    $detailed_description = trim(htmlspecialchars($_POST['detailed_description']));
    $condition_product = trim(htmlspecialchars($_POST['product_status']));
    $category =  trim(htmlspecialchars($_POST['category']));
if (isset($_FILES['images_product']) && $_FILES['images_product']['error'] === UPLOAD_ERR_OK) {
    //xu ly anh
  $originalName = $_FILES['images_product']['name'];
  $imageTmp = $_FILES['images_product']['tmp_name'];
 $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed_ext)) {
           $ErrorMessageUploadImage =  "Chỉ cho phép upload file ảnh.";
    }

    // Làm sạch tên file
    $baseName = preg_replace("/[^a-zA-Z0-9-_]/", "", pathinfo($originalName, PATHINFO_FILENAME));
    $imageName = time() . '_' . $baseName . '.' . $ext;
    $uploadDir = dirname(__DIR__, 2) . '/image/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $destination = $uploadDir . $imageName;
    if (move_uploaded_file($imageTmp, $destination)) {
        echo "Đã upload thành công: " . $imageName;
    } else {
        die("Lỗi khi upload file.");
    }
}
    // Dữ liệu đưa vào CSDL
$data = [
    'name_product' => $name_product,
    'code_product' => $code_product,
    'price_product' => $price_product,
    'discount' => $discount_product,
    'sale' => $sale_product,
    'quantity' => $quantity_product,
    'images' => $imageName,
    'type' => $type_product,
    'short_description' => $describe_product,
    'detailed_description' => $detailed_description,
   'product_status' => $condition_product,
   'id_category_product' => $category
];
    insert('product_management' , $data);
    header("Location: ../../../index.php?action=productmanagement&query=add");
    exit();

}
if (isset($_POST['update_product'])) {
    $id = (int)$_POST['id_product'];

    // 1. Lấy và xử lý dữ liệu từ form
    $data = [
        'name_product' => trim(htmlspecialchars($_POST['name_product'])),
        'code_product' => trim(htmlspecialchars($_POST['code_product'])),
        'price_product' => trim(htmlspecialchars($_POST['price_product'])),
        'discount' => trim(htmlspecialchars($_POST['discount_product'])),
        'sale' => trim(htmlspecialchars($_POST['sale_product'])),
        'quantity' => trim(htmlspecialchars($_POST['quantity_product'])),
        'type' => trim(htmlspecialchars($_POST['type_product'])),
        'short_description' => trim(htmlspecialchars($_POST['short_description'])),
        'detailed_description' => trim(htmlspecialchars($_POST['detailed_description'])),
        'product_status' => trim(htmlspecialchars($_POST['product_status'])),
        'id_category_product' => trim(htmlspecialchars($_POST['category'])),
    ];

    // 2. Xử lý upload ảnh
    $uploadDir = dirname(__DIR__, 2) . '/image/';
    $oldImage = $_POST['old_image'] ?? '';
    $newFileName = '';

    if (isset($_FILES['images_product']) && $_FILES['images_product']['error'] === UPLOAD_ERR_OK) {
        $fileName = $_FILES['images_product']['name'];
        $fileTmp = $_FILES['images_product']['tmp_name'];
        $fileSize = $_FILES['images_product']['size'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed_ext)) {
            $ErrorMessageUploadImage = "Chỉ cho phép upload file ảnh.";
        } elseif ($fileSize > 2 * 1024 * 1024) {
            $ErrorMessageFileSize = "File quá lớn. Giới hạn là 2MB.";
        } else {
              $baseName = preg_replace("/[^a-zA-Z0-9-_]/", "", pathinfo($fileName, PATHINFO_FILENAME));
             $newFileName =  time() . '_' . $baseName . '.' . $ext;
                if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $uploadPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $uploadPath)) {
               $data['images'] = $newFileName;

                // Xoá ảnh cũ nếu có
                if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
                    unlink($uploadDir . $oldImage);
                }
            } else {
                die("Không thể lưu file ảnh.");
            }
        }
    } else {
        // Nếu không upload ảnh mới, giữ ảnh cũ
        $data['images'] = $oldImage;
    }

    // 3. Gọi hàm cập nhật
    $condition = ['id_product' => $id];
    update('product_management', $data, $condition);
    $SuccessMessage = "Update Thành Công!";
      header("Location: ../../../index.php?action=productmanagement&query=view");
}

else {
    $id = (int)$_GET['idproduct'];
    // 1. Lấy tên ảnh từ CSDL trước khi xóa
    $stmt = $conn->prepare("SELECT images FROM product_management WHERE id_product = :id");
    $stmt->execute(['id' => $id]);
    $imageName = $stmt->fetchColumn();
//2.Lấy địa chỉ file ảnh để gán
    if ($imageName) {
    $imagePath = dirname(__DIR__, 2) . '/image/' . $imageName;
    // 3. Kiểm tra và xóa file ảnh nếu tồn tại
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}
    delete('product_management', ['id_product' => $id]);
    header("Location: ../../../index.php?action=productmanagement&query=view");
    exit(); // nên có dòng này sau header để tránh tiếp tục chạy
}
?>

<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_images_detailed'])) {
       $id_product = (int) $_POST['name_product']; 
  if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $uploadDir = dirname(__DIR__, 2) . '/image/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($_FILES['images']['name'] as $key => $name) {
            $originalName = $name;
            $imageTmp = $_FILES['images']['tmp_name'][$key];
            $error = $_FILES['images']['error'][$key];

            if ($error === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_ext)) {
                      $ErrorMessageUploadImage =  "Chỉ cho phép upload file ảnh.";
                    continue;
                }
                // Làm sạch tên file
                $baseName = preg_replace("/[^a-zA-Z0-9-_]/", "", pathinfo($originalName, PATHINFO_FILENAME));
                $imageName = time() . '_' . $baseName . '.' . $ext;
                $destination = $uploadDir . $imageName;
                if (move_uploaded_file($imageTmp, $destination)) {
                    insert('images_detail', [
                'id_product' => $id_product, 
                'image_detail' => $imageName
            ]);
                } 
            }
        }
    } 
    header("Location: ../../../index.php?action=detailedimagemanagement&query=add");
     exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_images_detail'])) {
    $uploadDir = dirname(__DIR__, 2) . '/image/';
    $id_product = isset($_POST['id_product']) ? (int) $_POST['id_product'] : 0;

    // Nếu ID sản phẩm không hợp lệ → dừng
    if ($id_product <= 0) {
        die("Lỗi: ID sản phẩm không hợp lệ.");
    }

    // Nếu không có id_images_detail → dừng
    if (empty($_POST['id_images_detail']) || !is_array($_POST['id_images_detail'])) {
        die("Lỗi: Không có ảnh nào để cập nhật.");
    }

    foreach ($_POST['id_images_detail'] as $index => $idImageDetail) {
        $idImageDetail = (int) $idImageDetail; // đảm bảo là số nguyên
        $oldImage = $_POST['old_images'][$index] ?? '';
        $newImage = $oldImage; // mặc định giữ ảnh cũ

        // Nếu có ảnh mới được upload
        if (!empty($_FILES['images']['name'][$index])) {
            $fileTmp  = $_FILES['images']['tmp_name'][$index];
            $fileName = time() . '_' . basename($_FILES['images']['name'][$index]);
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($fileTmp, $uploadPath)) {
                // Xóa ảnh cũ nếu tồn tại
                if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
                    unlink($uploadDir . $oldImage);
                }
                $newImage = $fileName;
            }
        }

        // Update DB
        $data = ['image_detail' => $newImage];
        $condition = ['id_images_detail' => $idImageDetail];
        update('images_detail', $data, $condition);
    }

    header("Location: ../../../index.php?action=detailedimagemanagement&query=add");
    exit;
}

else {
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idimages'])) {

    header('Content-Type: application/json');
    try {
        $id = filter_var($_POST['idimages'], FILTER_VALIDATE_INT);
        if (!$id) {
            throw new Exception("ID sản phẩm không hợp lệ.");
        }

        // Lấy tất cả ảnh của sản phẩm từ DB
        $stmt = $conn->prepare("SELECT image_detail FROM images_detail WHERE id_product = :id");
        $stmt->execute(['id' => $id]);
        $imageList = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($imageList)) {
            throw new Exception("Không tìm thấy ảnh trong cơ sở dữ liệu.");
        }

        // Xóa từng ảnh trên server
        foreach ($imageList as $imageName) {
            // Nếu cột chứa nhiều ảnh ghép bằng || thì tách ra
            $images = explode('||', $imageName);
            foreach ($images as $img) {
                $filePath = dirname(__DIR__, 2) . '/image/' . $img;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        // Xóa bản ghi trong DB
        delete('images_detail', ['id_product' => $id]);

        echo json_encode(['success' => true, 'message' => 'Xóa tất cả ảnh của sản phẩm thành công.']);
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1451) {
            echo json_encode(['success' => false, 'message' => 'Không thể xóa vì ảnh đang được liên kết với sản phẩm.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

}
}

?>

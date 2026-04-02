<?php
require_once('../../../config.php');
require_once('../../../includes/connect.php');
require_once('../../../includes/database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_images_logo'])) {
    $name_category = trim(htmlspecialchars($_POST['name_category']));
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    //xu ly anh
  $originalName = $_FILES['image']['name'];
  $imageTmp = $_FILES['image']['tmp_name'];
 $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed_ext)) {
           $ErrorMessageUploadImage =  "Chỉ cho phép upload file ảnh.";
    }

    // Làm sạch tên file
    $baseName = preg_replace("/[^a-zA-Z0-9-_]/", "", pathinfo($originalName, PATHINFO_FILENAME));
    $imageName = time() . '_' . $baseName . '.' . $ext;
    $uploadDir = dirname(__DIR__, 2) . '/images/logo/';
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
$data =[
    'id_category_product' => $name_category,
    'images_logo' => $imageName,
];
  insert('logo' , $data);
    header("Location: ../../../index.php?action=logomanagement&query=add");
     exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_logo'])) {
    $idLogo = isset($_POST['id_logo']) ? (int) $_POST['id_logo'] : 0;

    // Nếu ID sản phẩm không hợp lệ → dừng
    if ($idLogo <= 0) {
        die("Lỗi: ID sản phẩm không hợp lệ.");
    }

    // Nếu không có id_images_detail → dừng
    $uploadDir = dirname(__DIR__, 2) . '/images/logo/';
    $oldImage = $_POST['old_image'] ?? '';
    $newFileName = '';

    if (isset($_FILES['images']) && $_FILES['images']['error'] === UPLOAD_ERR_OK) {
        $fileName = $_FILES['images']['name'];
        $fileTmp = $_FILES['images']['tmp_name'];
        $fileSize = $_FILES['images']['size'];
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
               $data['images_logo'] = $newFileName;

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
        $data['images_logo'] = $oldImage;
    }
        // Update DB
        $condition = ['id_logo' => $idLogo];
        update('logo', $data, $condition);
    
    header("Location: ../../../index.php?action=logomanagement&query=add");
    exit;
}

else {
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idlogo'])) {

    header('Content-Type: application/json');
    try {
        $id = filter_var($_POST['idlogo'], FILTER_VALIDATE_INT);
        if (!$id) {
            throw new Exception("ID sản phẩm không hợp lệ.");
        }

    // 1. Lấy tên ảnh từ CSDL trước khi xóa
    $stmt = $conn->prepare("SELECT images_logo FROM logo WHERE id_logo = :id");
    $stmt->execute(['id' => $id]);
    $imageName = $stmt->fetchColumn();

        if (empty( $imageName)) {
            throw new Exception("Không tìm thấy ảnh trong cơ sở dữ liệu.");
        }

//2.Lấy địa chỉ file ảnh để gán
    if ($imageName) {
   $uploadDir = dirname(__DIR__, 2) . '/images/logo/';
   $filePath = $uploadDir . $imageName;
    // 3. Kiểm tra và xóa file ảnh nếu tồn tại
    if (file_exists($filePath )) {
        unlink( $filePath );
    }
}

        // Xóa bản ghi trong DB
        delete('logo', ['id_logo' => $id]);

        echo json_encode(['success' => true, 'message' => 'Xóa  ảnh của sản phẩm thành công.']);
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

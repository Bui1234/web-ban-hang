<?php
$id_product = isset($_GET['idproduct']) ? (int)$_GET['idproduct'] : 0;

// Lấy dữ liệu tất cả ảnh của sản phẩm
$getData = getRaw("
    SELECT id_images_detail, id_product, image_detail 
    FROM images_detail 
    WHERE id_product = {$id_product}
");
?>

<form id="form_update_images_detail" 
      method="POST" 
      action="templates/layout/detailedimagemanagement/handle.php" 
      enctype="multipart/form-data">

    <input type="hidden" name="id_product" value="<?php echo $id_product; ?>">

    <table >
        <tr>
            <th>Ảnh hiện tại</th>
            <th>Thay ảnh mới</th>
        </tr>

        <?php foreach ($getData as $item): ?>
        <tr>
            <td>
                <?php if (!empty($item['image_detail'])): ?>
                    <img src="templates/image/<?php echo htmlspecialchars($item['image_detail']); ?>" width="120"><br>
                <?php else: ?>
                    (Chưa có ảnh)
                <?php endif; ?>
            </td>
            <td>
                <input type="hidden" name="id_images_detail[]" value="<?php echo $item['id_images_detail']; ?>">
                <input type="hidden" name="old_images[]" value="<?php echo htmlspecialchars($item['image_detail']); ?>">
                <input type="file" name="images[]">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <input type="submit" name="update_images_detail" value="Cập nhật ảnh" class="click_button click_update">
    <div class="click_button click_exit">
        <a href="?action=detailedimagemanagement&query=add">Thoát</a>
    </div>
</form>

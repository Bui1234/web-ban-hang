<?php
$id_promo_images = isset($_GET['idpromotional']) ? (int)$_GET['idpromotional'] : 0;

// Lấy dữ liệu tất cả ảnh của sản phẩm
$getData = getRaw(" SELECT*FROM promotional_images WHERE id_promotional_image={$id_promo_images}");
?>

<form id="form_update_images_promo" 
      method="POST" 
      action="templates/layout/promotionalimages/handle.php" 
      enctype="multipart/form-data">
    <table >
        <tr>
            <th>Ảnh hiện tại</th>
            <th>Thay ảnh mới</th>
        </tr>

        <?php foreach ($getData as $item): ?>
        <tr>
            <tr>
      <input type="hidden" name="id_promotional_image" value="<?php echo $item['id_promotional_image']; ?>">
       </tr>
            <td>
                <?php if (!empty($item['promotional_image'])): ?>
                    <img src="templates/images/coverimage/<?php echo htmlspecialchars($item['promotional_image']); ?>" width="120"><br>
                <?php else: ?>
                    (Chưa có ảnh)
                <?php endif; ?>
            </td>
            <td>
                <input type="file" name="images">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <input type="submit" name="update_images_promo" value="Cập nhật ảnh" class="click_button click_update">
    <div class="click_button click_exit">
        <a href="?action=promotionalimages&query=add">Thoát</a>
    </div>
</form>

<?php
$id_logo = isset($_GET['idlogo']) ? (int)$_GET['idlogo'] : 0;

// Lấy dữ liệu tất cả ảnh của sản phẩm
$getData = getRaw(" SELECT*FROM logo WHERE id_logo={$id_logo}");
$getCategory = getRaw("SELECT*FROM category_product")
?>

<form id="form_update_logo" 
      method="POST" 
      action="templates/layout/logomanagement/handle.php" 
      enctype="multipart/form-data">
    <table >
        <tr>
            <th>Tên Danh Mục</th>
            <th>Ảnh hiện tại</th>
            <th>Thay ảnh mới</th>
        </tr>
     <tr>
                 <td><select name="name_category"  id ="name_category">
            <?php foreach($getCategory as $item):?>
<option value="<?php echo $item['id_category_product']; ?>">
    <?php echo htmlspecialchars($item['name_category']); ?>
</option>  
<?php endforeach;?>
    </select></td>
            </tr>
        <?php foreach ($getData as $item): ?>
                        <td>
      <input type="hidden" name="id_logo" value="<?php echo $item['id_logo']; ?>">
       </td>
            <td>
                <?php if (!empty($item['images_logo'])): ?>
                    <img src="templates/images/logo/<?php echo htmlspecialchars($item['images_logo']); ?>" width="120"><br>
                <?php else: ?>
                    (Chưa có ảnh)
                <?php endif; ?>
            </td>
            <td><input type="hidden" name="old_image" value="<?= $item['images_logo'] ?>"></td>
            <td>
                <input type="file" name="images">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <input type="submit" name="update_logo" value="Cập nhật ảnh" class="click_button click_update">
    <div class="click_button click_exit">
        <a href="?action=logomanagement&query=add">Thoát</a>
    </div>
</form>

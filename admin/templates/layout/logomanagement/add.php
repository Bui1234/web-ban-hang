<?php $getData = getRaw('SELECT*FROM category_product ') ?>
<form id="" method="POST" action="templates/layout/logomanagement/handle.php" enctype="multipart/form-data">                         
    <table>
        <tr>
            <td>Tên Danh Mục</td>
                 <td><select name="name_category"  id ="name_category">
            <?php foreach($getData as $item) 
{ ?>
<option value="<?php echo $item['id_category_product']; ?>">
    <?php echo htmlspecialchars($item['name_category']); ?>
</option>  
<?php }?>
    </select></td>
        </tr>
        <tr>
            <td>Hình Ảnh</td>
            <td><input type="file" name="image"  multiple></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="add_images_logo" value="Thêm Ảnh" class="click_button click_add">
            </td>
        </tr>
    </table>
</form>
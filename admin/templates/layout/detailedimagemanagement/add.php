<?php
$getData = getRaw("SELECT * FROM product_management");
?>
<form id="form_add_images" method="POST" action="templates/layout/detailedimagemanagement/handle.php" enctype="multipart/form-data">                         
<table>
<tr>
    <td>Tên sản phẩm</td>
     <td><select name="name_product"  id ="name_product">
            <?php foreach($getData as $item) 
{ ?>
<option value="<?php echo $item['id_product']; ?>">
    <?php echo htmlspecialchars($item['name_product']); ?>
</option>  
<?php }?>
    </select></td>
</tr>
<tr>
    <td>Hình Ảnh </td>
    <td><input type="file" name="images[]" id="images" multiple></td>
</tr>
<tr>
    <td><input type="submit" name= "add_images_detailed" value="Thêm Ảnh" class="click_button click_add" ></td>
</tr>
</table>
    </form>

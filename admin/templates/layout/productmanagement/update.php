 <?php 
 $getData = getRaw("SELECT * FROM product_management  where id_product = '$_GET[idproduct]' limit 1");
 $getDataCategory = getRaw("SELECT * FROM category_product");
 ?>
 <form method="POST" action="templates/layout/productmanagement/handle.php?idproduct=<?php echo $_GET['idproduct']?> " enctype="multipart/form-data">                         
<div id="box_add_product">                   
<table class="box_one">
    <?php 
 foreach ($getData as $item) 
 {
    ?>
<tr>
      <input type="hidden" name="id_product" value="<?php echo $item['id_product']; ?>">
</tr>
<tr>
    <td>Tên  Sản Phẩm </td>
    <td><input type="text" value="<?php echo $item['name_product']?>" name="name_product"></td>
</tr>
<tr>
    <td>Mã Sản Phẩm  </td>
    <td><input type="text" value="<?php echo $item['code_product']?>" name="code_product"></td>
</tr>
<tr>
    <td>Giá  Sản Phẩm </td>
    <td><input type="text" value="<?php echo $item['price_product']?>" name="price_product"></td>
</tr>
<tr>
    <td>Giảm Giá </td>
    <td><input type="text" value="<?php echo $item['discount']?>" name="discount_product"></td>
</tr>
<tr>
    <td>Sale </td>
    <td><input type="text" value="<?php echo $item['sale']?>" name="sale_product"></td>
</tr>
<tr>
    <td>Số Lượng </td>
    <td><input type="text" value="<?php echo $item['quantity']?>" name="quantity_product"></td>
</tr>
<tr>
    <td>Hình Ảnh </td>
   <td>
  <input type="file" name="images_product">
  <?php if (!empty($item['images'])): ?>
    <br>
    <img src="templates/image/<?php echo $item['images']; ?>" alt="Ảnh hiện tại" width="100">
  <?php endif; ?>
</td>
</tr>
<input type="hidden" name="old_image" value="<?php echo $item['images']; ?>">
</table>
<table class="box_two">
<tr>
    <td>Kiểu Loại </td>
    <td><input type="text" value="<?php echo $item['type']?>" name="type_product"></td>
</tr>
<tr>
   <td>Mô Tả Sản Phẩm </td>
    <td><textarea  name="short_description" rows="5"><?php echo $item['short_description']?></textarea></td>
</tr>
<tr>
  <td>Mô Tả Chi Tiết  </td>
    <td><textarea  name="detailed_description"  rows="6"><?php echo $item['detailed_description']?></textarea></td>
</tr>
<tr>
       <td>Tình Trạng </td>
       <td><select name="product_status">
      <option value="Kích Hoạt" <?php if ($item['product_status'] == 'Kích Hoạt') echo 'selected'; ?>>Kích Hoạt</option>
      <option value="Ẩn" <?php if ($item['product_status'] == 'Ẩn') echo 'selected'; ?>>Ẩn</option>
    </select></td>
</tr>
<tr>
    
    <td>Danh Mục</td>

    <td><select name="category" >
            <?php foreach($getDataCategory as $itemCategory) 
{ ?>
        <option> <?php echo $itemCategory['id_category_product'], $itemCategory['name_category']?></option>
<?php }?>
    </select></td>
</tr>
<?php }?>
</table>
</div> 
 <div class="action_click">
<input type="submit" name= "update_product" value="Sửa Danh Mục" class="click_button click_update">
<div  class=" click_button click_exit "><a href="?action=productmanagement&query=view" >Thoát </a></div>
</div>
 </form>

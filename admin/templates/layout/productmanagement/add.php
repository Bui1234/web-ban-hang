<?php 
$getData = getRaw("SELECT * FROM category_product");
?>
<form method="POST" action="templates/layout/productmanagement/handle.php" enctype="multipart/form-data">     
<div id="box_add_product">                   
<table class="box_one">
<tr>
    <td>Tên Sản Phẩm </td>
    <td><input type="text" name="name_product"></td>
</tr>
<tr>
    <td>Mã Sản Phẩm</td>
    <td><input type="text" name="code_product"></td>
</tr>
<tr>
    <td>Giá Sản Phẩm</td>
    <td><input type="text" name="price_product"></td>
</tr>
<tr>
    <td>Giảm Giá</td>
    <td><input type="text" name="discount_product"></td>
</tr>
<tr>
    <td>Sale</td>
    <td><input type="text" name="sale_product"></td>
</tr>
<tr>
    <td>Số Lượng </td>
    <td><input type="text" name="quantity_product"></td>
</tr>
<tr>
    <td>Hình Ảnh </td>
    <td><input type="file" name="images_product"></td>
</tr>
</table>
<table class="box_two">
<tr>
    <td>Kiểu Loại </td>
    <td><input type="text" name="type_product"></td>
</tr>
<tr>
    <td>Mô Tả Sản Phẩm </td>
    <td><textarea  name="short_description" rows="5"></textarea></td>
</tr>
<tr>
    <td>Mô Tả Chi Tiết  </td>
    <td><textarea name="detailed_description"  rows="6"></textarea></td>
</tr>

<tr>
    <td>Tình Trạng </td>
    <td><select name="product_status" >
        <option >Kích Hoạt</option>
        <option >Ẩn</option>
    </select></td>
</tr>
<tr>
    
    <td>Danh Mục</td>

    <td><select name="category" >
            <?php foreach($getData as $item) 
{ ?>
        <option> <?php echo $item['id_category_product'], $item['name_category']?></option>
<?php }?>
    </select></td>
</tr>
</table>
</div> 
 <div class="action_click">
    <input type="submit" name= "add_product" value="Thêm Sản Phẩm" class="click_button click_add">
     <a href="?action=productmanagement&query=view"  onclick="setHideBoxAndRedirect(event, this.href)" class=" click_button click_view" >Xem Sản Phẩm </a>
</div>
 </form>

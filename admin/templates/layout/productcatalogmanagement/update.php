 <?php 
 $getData = getRaw("SELECT * FROM category_product  where id_category_product = '$_GET[idcategory]' limit 1")
 ?>
 <form id="form_update_category" method="POST" action="templates/layout/productcatalogmanagement/handle.php?idcategory=<?php echo $_GET['idcategory']?>">                         
<table>
    <?php 
 foreach ($getData as $item) 
 {
    ?>
<tr>
      <input type="hidden" name="id_category_product"  id="id_category_product" value="<?php echo $item['id_category_product']; ?>">
</tr>
<tr>
    <td>Tên Danh Mục Sản Phẩm </td>
    <td><input type="text" value="<?php echo $item['name_category']?>" name="name_category_product" id="name_category_product" ></td>
</tr>

<?php }?>
</table>
 <div class="action_click">
<input type="submit" name= "update_category_product" value="Sửa Danh Mục" class="click_button click_update">
<div  class=" click_button click_exit "><a href="?action=productcatalogmanagement&query=add" >Thoát </a></div>
</div>
 </form>

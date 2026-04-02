<h1>Danh Sách Sản Phẩm</h1>
<?php
$getData = getRaw("SELECT * FROM product_management ORDER BY id_product DESC")
?>
<table id="list_product">
        <thead>
            <tr>
                <th>Id</th>
                <th>Tên Sản Phẩm </th>
                <th>Mã Sản Phẩm</th>
                <th>Giá Sản Phẩm</th>
                <th>Giảm Giá Sản Phẩm</th>
                <th>Sale</th>
                <th>Số Lượng</th>
                <th>Ảnh</th>
                <th>Loại Sản Phẩm</th>
                 <th>Mô Tả</th>
                <th>Mô Tả Chi Tiết</th>
                <th>Trạng Thái</th>
                <th>Quản Lý </th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
       foreach ($getData as $item) 
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $item['name_product']?></td>
                <td><?php echo $item['code_product']?></td>
                <td><?php echo $item['price_product']?></td>
                <td><?php echo $item['discount']?></td>
                <td><?php echo $item['sale']?></td>
                <td><?php echo $item['quantity']?></td>
                <td><img src="templates/image/<?php echo $item['images']?>" ></td>
                <td><?php echo $item['type']?></td>
                <td><?php echo $item['short_description']?></td>
                <td><?php echo $item['detailed_description']?></td>
                <td><?php echo $item['product_status']?></td>
                <td>
                    <a href="templates/layout/productmanagement/handle.php?idproduct=<?php echo $item['id_product'] ?>">Xóa</a>
                    <a href="?action=productmanagement&query=update&idproduct=<?php echo $item['id_product'] ?>">Sửa</a>
                </td>
            </tr>
            <?php } ?>
           
        </tbody>
    </table>
  <div  class=" click_button click_exit "><a href="?action=productmanagement&query=add" >Thoát </a></div>

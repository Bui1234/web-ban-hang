<?php
$getData = getRaw("
    SELECT p.id_product, p.name_product,
           COALESCE(GROUP_CONCAT(i.image_detail SEPARATOR '||'), '') AS images 
    FROM product_management p
   INNER JOIN images_detail i ON p.id_product = i.id_product
    GROUP BY p.id_product
    ORDER BY p.id_product DESC
");
//GROUP_CONCAT(...):  gộp nhiều giá trị từ các dòng khác nhau thành một chuỗi duy nhất.
//EPARATOR '||':  dấu phân cách giữa các ảnh
//
?>

<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Tên Sản Phẩm</th>
            <th>Ảnh Chi Tiết</th>
            <th>Quản Lý</th>
        </tr>
 </thead>
<tbody>
<?php $i=0; foreach($getData as $item): $i++; ?>
<tr>
    <td><?php echo $i; ?></td>
    <td><?php echo htmlspecialchars($item['name_product']); ?></td>
    <td>
        <?php
        if ($item['images'] !== '') {
            $imgs = explode('||', $item['images']); // dùng separator an toàn
            foreach ($imgs as $img) {
                if (trim($img) === '') continue;
                echo '<img src="templates/image/' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . '" style="width:80px;margin:5px">';
            }
        } else {
            echo 'No image';
        }
        ?>
    </td>
    <td> 
        <a href="#" class="delete-images" data-idimages="<?php echo $item['id_product']; ?>">Xóa</a>
         <a href="?action=detailedimagemanagement&query=update&idproduct=<?php echo $item['id_product']; ?>">Sửa</a>
       </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>



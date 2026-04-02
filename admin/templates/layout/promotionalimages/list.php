<?php
$getData = getRaw(" SELECT*FROM promotional_images");
?>

<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Hình Ảnh</th>
            <th>Thứ Tự Ảnh</th>
            <th>Quản Lý</th>
        </tr>
 </thead>
<tbody>
<?php $i=0; foreach($getData as $item): $i++; ?>
<tr>
    <td><?php echo $i; ?></td>
    <td> <img src="templates/images/coverimage/<?php echo $item['promotional_image']?>" alt=""> </td>
    <td><?php echo htmlspecialchars($item['sort_order']); ?></td>
    <td> 
        <a href="#" class="delete-promo-images" data-idimages="<?php echo $item['id_promotional_image']; ?>">Xóa</a>
         <a href="?action=promotionalimages&query=update&idpromotional=<?php echo $item['id_promotional_image']; ?>">Sửa</a>
       </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>



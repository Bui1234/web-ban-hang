<?php
$getData = getRaw(" SELECT*FROM logo");
?>

<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Hình Ảnh</th>
            <th>Quản Lý</th>
        </tr>
 </thead>
<tbody>
<?php $i=0; foreach($getData as $item): $i++;  ?>
<tr>
    <td><?php echo $i; ?></td>
    <td> <img src="templates/images/logo/<?php echo $item['images_logo']?>" alt="" > </td>
    <td> 
        <a href="#" class="delete-logo" data-idlogo="<?php echo $item['id_logo']; ?>">Xóa</a>
         <a href="?action=logomanagement&query=update&idlogo=<?php echo $item['id_logo']; ?>">Sửa</a>
       </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>



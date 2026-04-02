<?php
$getData = getRaw("SELECT * FROM category_product WHERE id_category_product ")
?>
<table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Tên Danh Mục </th>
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
                <td><?php echo $item['name_category']?></td>
                <td>
                    <a href="#" class="delete-category" data-idcategory="<?= $item['id_category_product'] ?>">Xóa</a>
                    <a href="?action=productcatalogmanagement&query=update&idcategory=<?php echo $item['id_category_product']  ?>">Sửa</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>


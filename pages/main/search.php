<?php

$keyword = $_GET['keyword'] ?? '';
$keyword = trim($keyword);

if ($keyword != '') {

    $stmt = $conn->prepare("
         SELECT 
       i.id_product,
        i.name_product,
        i.images,
        i.sale,
        i.type,
        i.discount,
        i.price_product,
        i.product_status,
        p.name_category
    FROM product_management i
    INNER JOIN category_product p 
        ON p.id_category_product = i.id_category_product
        WHERE name_product LIKE ?
        AND product_status = 'Kích Hoạt'
    ");

    $stmt->execute(["%$keyword%"]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    $products = [];
}
?>
<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Tìm Kiếm Sản Phẩm</a></li>
            </ul>
        </div>
<h3 class="tilte-page-seacrh">Tìm Kiếm: "<?php echo htmlspecialchars($keyword); ?>"</h3>
 <div id="container-product">
<?php if (!empty($products)) : ?>
    <?php foreach ($products as $item) : ?>
         <div class="card">
                <div class="big-sale">🌟SIÊU SALE🌟</div>
                <?php if($item['type'] == "Sản Phẩm Mới")
                    {?>
                     <div class="type">🌟<?php echo htmlspecialchars($item['type']); ?>🌟</div>
                    <?php }?>
                <div class="sale"><?php echo htmlspecialchars($item['sale']); ?>%</div>
                <div class="shoe"> <a href="index.php?management=productdetail&id=<?php echo $item['id_product']; ?>">
                    <img src="admin/templates/image/<?php echo $item['images']?>" alt=""></a></div>
                <div class="name-category"><?php echo htmlspecialchars($item['name_category'])?></div>
                <span class="title"><?php echo htmlspecialchars($item['name_product']); ?></span>
                 <span class="sale-price"><?php echo htmlspecialchars(number_format($item['discount'], 0, '', '.')); ?>đ</span>
                <span class="price"><?php echo htmlspecialchars(number_format($item['price_product'], 0, '', '.')); ?>đ</span>
            </div>
    <?php endforeach; ?>
<?php else : ?>
    <p>Không tìm thấy sản phẩm.</p>
<?php endif; ?>
 </div>
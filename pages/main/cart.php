<?php 
$id = $_GET['id'] ?? 0;
$getData = oneRaw("
    SELECT 
        i.id_product,
        i.name_product,
        i.code_product,
        i.images,
        i.sale,
        i.quantity,
        i.type,
        i.detailed_description,
        i.short_description,
        i.discount,
        i.price_product,
        i.product_status,
        p.name_category
    FROM product_management i
    INNER JOIN category_product p 
        ON p.id_category_product = i.id_category_product
    WHERE i.id_product = '$id'
      AND i.product_status = 'Kích Hoạt'
");
?>

<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Giỏ Hàng</a></li>
            </ul>
</div>
<div class="box_cart">
<form method="post" action="pages/main/handle.php">
<table>
<thead> 
            <tr>
            <th>Hình Ảnh</th>
            <th>Tên Sản Phẩm</th>
            <th>Mã Hàng</th>
             <th>Size</th>
            <th>Số Lượng</th>
            <th>Đơn Giá</th>
            <th>Tổng Cộng</th>
        </tr>
 </thead>
<tbody>
    <?php if (!empty($_SESSION['cart'])): ?>
    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
          <tr>
            <td><img src="admin/templates/image/<?= $item['image'] ?>" width="80"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['code']) ?></td>
            <td><?= $item['size'] ?></td>
            <td>
                <div class="bnt_quantitys">
                <input type="text" name="quantities[<?= $id ?>]" min="1" value="<?= $item['quantity'] ?>" class="quantity-input">
               <div class="in-re">
                  <button type="submit" name="increase_number" value="<?= $id ?>"  class="btn-increase"><i class="fa-solid fa-angle-up"></i></button>
                <button type="submit" name="reduce_number" value="<?= $id ?>" class="btn-decrease"><i class="fa-solid fa-angle-down"></i></button>
               </div>
                 <button type="submit" name="removes" value="<?= $id ?>" class="btn-delete">X</button>
                </div>
            </td>
            <td><?= number_format($item['price']) ?> VNĐ</td>
            <td><?= number_format($item['price'] * $item['quantity']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
  <?php else: ?>
    <tr><td colspan="6">Giỏ hàng trống</td></tr>
<?php endif; ?>
</tbody>
</table>
</form>
<?php  if (!empty($_SESSION['cart'])): ?>
<div class="total_payment">
  <?php
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id => $item) {
            $total += $item['price'] * $item['quantity'];
        }
    ?>
        <p class="money">Thành Tiền:  <?=  number_format($total) ?> VNĐ</p>
    <?php 
    } 
    ?>
     <?php if (isset($_SESSION['user_id'])): ?>
      <a href="index.php?management=inforoder"> <div class="pay">Thanh  Toán</div></a>
    <?php else: ?>
        <a href="index.php?management=login"> <div class="pay">Đăng Ký Thanh Toán</div></a>
    <?php endif; ?>
</div>
<?php else:?> 
    
 <?php endif; ?>
</div>
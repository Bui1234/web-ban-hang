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
$customername = '';
$phone = '';
$address = '';
$detailaddress = '';

if(isset($_SESSION['user_id'])){

    $stmt = $conn->prepare("
        SELECT name, phone, address, detail_address
        FROM user_addresses
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $addr = $stmt->fetch(PDO::FETCH_ASSOC);

    if($addr){
        $customername = $addr['name'];
        $phone = $addr['phone'];
        $address = $addr['address'];
        $detailaddress = $addr['detail_address'];
    }
}
?>

<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Giỏ Hàng</a></li>
            </ul>
</div>
<form method ="POST" action="pages/main/handle.php"id="form_add_infor"  enctype="multipart/form-data">
<div class="checkout-container">
  <!-- Cột trái: thông tin khách hàng -->
  <div class="checkout-left">
    <h3>THÔNG TIN ĐẶT HÀNG</h3>
    
     <input type="text" name="customer_name" value="<?= htmlspecialchars($customername) ?>" placeholder="Họ Và Tên" id="customer_name">
     <input type="text" name="phone"value="<?= htmlspecialchars($phone) ?>"  placeholder="Số Điện Thoại" id="phone">
     <input type="text" name="address" value="<?= htmlspecialchars($address) ?>" placeholder="Địa Chỉ" id="address">
     <input type="text" name="detail_address" value="<?= htmlspecialchars($detailaddress) ?>"   placeholder="Địa Chỉ Chi Tiết" id="detail_address">
      <div class="bank-info">
        <h4>THÔNG TIN CHUYỂN KHOẢN</h4>
        <p>Bạn vui lòng chuyển đủ số tiền vào tài khoản sau:</p>
        <p><strong>Ngân hàng:</strong> MB Bank</p>
        <p> <strong>Số tài khoản:</strong> 1234567890</p>
        <p><strong>Chủ tài khoản:</strong> Nguyễn Văn A</p>
      </div>
  </div>

  <!-- Cột phải: phương thức + đơn hàng -->
  <div class="checkout-right">
    <div class="shipping-payment">
      <div class="shipping-method">
        <h4>PHƯƠNG THỨC GIAO HÀNG</h4>
        <label><input type="radio" name="shipping" value="free" checked> Miễn phí giao hàng - 0đ</label><br>
        <label><input type="radio" name="shipping" value="fast"> Ship nhanh - 25.000đ</label>
        <input type="hidden" id="shipping_hidden" name="shipping_checked" value="free">
      </div>

      <div class="payment-method">
        <h4>PHƯƠNG THỨC THANH TOÁN</h4>
        <label><input type="radio" name="payment" value="cod" checked> Thanh toán khi nhận hàng</label><br>
        <label><input type="radio" name="payment" value="bank"> Chuyển khoản ngân hàng</label>
         <input type="hidden" id="payment_hidden" name="payment_checked" value="cod">
      </div>
    </div>

    <table class="order-summary">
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
        <tr>
          <?php foreach ($_SESSION['cart'] as $id => $item): ?>
          <tr>
            <td><img src="admin/templates/image/<?= $item['image'] ?>" width="80"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['code']) ?></td>
            <td><?= $item['size'] ?></td>
            <td><?= $item['quantity']?></td>
            <td><?= number_format($item['price']) ?> VNĐ</td>
            <td><?= number_format($item['price'] * $item['quantity']) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
        </tr>
      </tbody>
    </table>

    <div class="total-box">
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
      <p>Ship nhanh: 25.000đ</p>
        <div class="loading">
      <button type="submit" class="btn-buy" name="btn_buy" >MUA HÀNG 🛒</button>
      <div id="loading-add">
            <span class="spinner" style="--value:1"></span>
            <span class="spinner" style="--value:2"></span>
            <span class="spinner" style="--value:3"></span>
            <span class="spinner" style="--value:4"></span>
            <span class="spinner" style="--value:5"></span>
            <span class="spinner" style="--value:6"></span>
            <span class="spinner" style="--value:7"></span>
            <span class="spinner" style="--value:8"></span>
            </div>
    </div>
  </div>
</div>
  </div>
  </form>
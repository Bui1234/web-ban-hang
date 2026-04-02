<?php
$code = $_GET['code'] ?? '';

$order = oneRaw(
    "SELECT order_code FROM order_items WHERE order_code = '$code' "
);
?>

<div class="backhome">
    <ul class="breadcrumbs">
        <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
        <li><a href="#">Xác Nhận Đơn Hàng</a></li>
    </ul>
</div>

<div class="infor_confirm">
    <h1>Cảm ơn bạn đã mua sản phẩm của chúng tôi</h1>
    <?php if (!empty($order)): ?>
        <p>Đây là mã theo dõi đơn hàng:
            <strong><?= htmlspecialchars($order['order_code']) ?></strong>
        </p>
        <span>Chúng tôi gửi xác nhận đến email của bạn !!!</span>
    <?php else: ?>
        <p>Không tìm thấy đơn hàng.</p>
    <?php endif; ?>
</div>

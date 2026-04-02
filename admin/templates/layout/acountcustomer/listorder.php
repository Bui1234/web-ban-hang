<?php
$id = $_GET['id'] ?? 0;

$getData = getRaw("
SELECT 
    i.id,
    i.order_code,
    i.product_name,
    i.quantity,
    i.size,
    i.price,
    i.payment_method,
    i.delivery_method,
    i.total,
    i.created_at,
    p.email,
    u.phone,
    u.address,
    u.detail_address
FROM order_items i
INNER JOIN infor_orders p
    ON p.order_code = i.order_code
INNER JOIN users a
    ON a.email = p.email
LEFT JOIN user_addresses u
    ON u.user_id = a.id
WHERE a.id = $id
ORDER BY i.id DESC
");
?>
<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Mã Đơn </th>
            <th>Sản Phẩm</th>
            <th>Số Lượng</th>
            <th>Kích Cỡ</th>
            <th>Giá</th>
            <th>Phương Thức Thanh Toán</th>
            <th>Phương Thức Vận Chuyển</th>
            <th>Tổng Tiền</th>
            <th>Ngày Mua</th>
        </tr>
 </thead>
<tbody>
<?php $i=0; foreach($getData as $item): $i++;  ?>
<tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $item['order_code']?> </td>
    <td><?php echo $item['product_name']?> </td>
    <td><?php echo $item['quantity']?> </td>
    <td><?php echo $item['size']?> </td>
    <td><?php echo $item['price']?> </td>
    <td><?php echo $item['payment_method']?> </td>
    <td><?php echo $item['delivery_method']?> </td>
    <td><?php echo $item['total']?> </td>
    <td><?php echo $item['created_at']?> </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
  <div  class=" click_button click_exit "><a href="?action=acountcustomer&query=add" >Thoát </a></div>
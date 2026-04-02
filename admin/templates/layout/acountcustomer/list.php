<?php 
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$getData = getRaw("
SELECT 
    u.id,
    u.fullname,
    u.email,
    u.passwords,
    u.confirm,
    u.created_at,
    a.user_id,
    a.name,
    a.phone,
    a.address,
    a.detail_address
FROM users u
INNER JOIN user_addresses a
ON a.user_id = u.id
WHERE u.id = $id
");
?>
<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Email</th>
            <th>Họ Tên</th>
            <th>Điện Thoại</th>
            <th>Địa Chỉ</th>
            <th>Địa Chỉ Chi Tiết</th>
            <th>Quản Lý</th>
        </tr>
 </thead>
<tbody>
 <?php if(!empty($getData)){ ?>
<?php $i=0; foreach($getData as $item): $i++;  ?>
<tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $item['email']?> </td>
    <td><?php echo $item['name']?> </td>
    <td><?php echo $item['phone']?> </td>
    <td><?php echo $item['address']?> </td>
    <td><?php echo $item['detail_address']?> </td>
    <td> <a href="?action=acountcustomer&query=orderhistory&id=<?php echo $item['id']?>">Lịch Sử Mua Hàng</a></td>
</tr>
<?php endforeach; ?>
</tbody>
<?php }else{ ?>
<p style="color:red;">Khách hàng này chưa có đơn hàng</p>
<?php } ?>
</table>
  <div  class=" click_button click_exit "><a href="?action=acountcustomer&query=add" >Thoát </a></div>
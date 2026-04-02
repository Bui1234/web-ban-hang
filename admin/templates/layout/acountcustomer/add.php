<?php 
$perPage = 10;
$page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){
    $page = 1;
}
$offset = ($page - 1) * $perPage;

$getData= getRaw("
SELECT 
    u.id,
    u.fullname,
    u.email,
    u.passwords,
    u.confirm,
    u.created_at,
    a.name,
    a.phone,
    a.address,
    a.detail_address
FROM users u
LEFT JOIN user_addresses a
ON a.user_id = u.id
ORDER BY u.id DESC
LIMIT $offset,$perPage
");

$countSql = "SELECT COUNT(id) as total FROM users";
$totalUser = getRaw($countSql);
$totalRow = $totalUser[0]['total'];
$totalPage = ceil($totalRow / $perPage);

?>               
<table>
<thead> 
            <tr>
            <th>Id</th>
            <th>Họ Tên</th>
            <th>Email</th>
            <th>Mật Khẩu</th>
            <th>Ngày Tạo</th>
            <th>Quản Lý</th>
        </tr>
 </thead>
<tbody>
<?php $i=0; foreach($getData as $item): $i++;  ?>
<tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $item['fullname']?> </td>
    <td><?php echo $item['email']?> </td>
    <td><?php echo $item['passwords']?> </td>
    <td><?php echo $item['created_at']?> </td>
    <td> 
      <a href="#" class="delete-user"  data-iduser="<?php echo $item['id']; ?>" >Xóa</a>
        <a href="?action=acountcustomer&query=view&id=<?php echo $item['id'] ?>">Xem Địa Chỉ</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<div class="pagination">
<?php
for($i = 2; $i <= $totalPage; $i++){
?>
<a href="?action=acountcustomer&query=add&page=1">< </a>
<a href="?action=acountcustomer&query=add&page=<?php echo $i; ?> "> > </a>
<?php } ?>
</div>
 
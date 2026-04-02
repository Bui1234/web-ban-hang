<?php
$getImages =getRaw(" SELECT*FROM promotional_images");
// Tạo mapping giữa sort_order và class
$orderClasses = [
    1 => 'listone',
    2 => 'listtwo',
    3 => 'listthree'
];
?>
<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Đăng Ký</a></li>
            </ul>
</div>
<div class="wrapper-register">
    <div class="banner">
          <?php foreach ($getImages as $item): 
          if($item['sort_order'] == 1)
          {
        ?>
      <img src="admin/templates/images/coverimage/<?= htmlspecialchars($item['promotional_image']) ?>" alt="">
      <?php } endforeach; ?>
    </div>

    <!-- center form -->
    <div class="form-register">
      <div class="form-box">
        <div class="title-register">THÔNG TIN ĐĂNG KÝ</div>
        <form method="POST" action="pages/main/handle.php"  id="form-register">
          <div class="field">
            <input type="text" name="fullname" id="fullname" placeholder="Họ và Tên">
              <i class="fa fa-user"></i>
             <div class="error-message" id="error-fullname">Vui lòng nhập họ và tên</div>
          </div>
          <div class="field">
            <input type="email" name="email" id="emails" placeholder="Email">
              <i class="fa fa-envelope"></i>
                <div class="error-message" id="error-email">Vui lòng nhập email hợp lệ</div>
          </div>
          <div class="field">
            <input type="password" name="password" id="password" placeholder="Nhập Mật Khẩu" >
            <i class="fa fa-lock"></i>
              <div class="error-message" id="error-password">Vui lòng nhập mật khẩu</div>
          </div>

          <div class="field">
            <input type="password" name="confirm" id="confirm" placeholder="Nhập Lại Mật Khẩu" >
                <i class="fa fa-lock"></i>
                <div class="error-message" id="error-confirm">Mật khẩu nhập lại không khớp</div>
          </div>
            <div class="loading loading-register">
          <button class="btn-register" type="submit" name="register" >Đăng Ký</button>
           <div class="error-messages"></div>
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
        </form>
      </div>
    </div>

    <div class="banner">
          <?php foreach ($getImages as $item): 
          if($item['sort_order'] == 3)
          {
        ?>
      <img src="admin/templates/images/coverimage/<?= htmlspecialchars($item['promotional_image']) ?>" alt="">
      <?php } endforeach; ?>
    </div>

  </div>

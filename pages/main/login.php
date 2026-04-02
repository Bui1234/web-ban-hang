<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Đăng Nhập</a></li>
            </ul>
</div>
<div class="login-form">
  <div class="login-container">
    <!-- Khách hàng mới -->
    <div class="login-box">
      <h2>Khách Hàng Mới</h2>
      <p>
        Bằng cách tạo tài khoản bạn sẽ có thể mua sắm nhanh hơn và nhiều chương trình ưu đãi hơn dành riêng cho khách hàng thân thiết.
      </p>
     <a href="index.php?management=rigister">Đăng Ký</a>
    </div>

    <!-- Khách hàng thân thiết -->
    <div class="login-box">
      <h2>Khách Hàng Thân Thiết Đăng Nhập</h2>
      <form  action="pages/main/handle.php" method="POST" id="form-login">
          <div class="field field-login">
        <input type="email" name="email" placeholder="Email" id="emails">
             <i class="fa fa-envelope"></i>
               <div class="error-message" id="error-email">Vui lòng nhập email hợp lệ</div>
          </div>
          <div class="field field-login">
        <input type="password" name="password" placeholder="Nhập Mật Khẩu" id="password">
           <i class="fa fa-lock"></i>
            <div class="error-message" id="error-password">Vui lòng nhập mật khẩu</div>
          </div>
           <div class="loading loading-login">
        <button name="login" type="submit">Đăng Nhập</button>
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
  </div>
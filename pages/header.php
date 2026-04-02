<?php
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
$getData = null;
if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $getData = oneRaw("SELECT id, fullname FROM users WHERE id = '$id'");
}
?>
<div id="headers" >
           <div class="navbars">
            <div class="navbar-bar"><i class="fa-solid fa-bars"></i></div>
            <div class="navbars-logo">
            <h3>Fathershoes</h3>
            </div>
            <form method="GET" action="index.php" class="search-form">
                 <div class="navbar-search">
            <input type="hidden" name="management" value="search">
           <label for="search" class="searchs">
           <input type="text"  placeholder="Tìm kiếm sản phẩm..." name="keyword"  id="search">
           <span class="glass"> <i class="fa-solid fa-magnifying-glass "></i></span>
          </label>
                          </div>
         </form>

            <div class="navbars-icon">
                <div class="search-icon">
                    <i class="fa-solid fa-magnifying-glass "></i>
                </div>
                <div class="user-icon">
                    <a  href="index.php?management=login"><i class="fa-regular fa-user user"></i> 
                      <?php if ($getData && isset($getData['fullname'])){ ?>
                        <span class="fullname"><?= htmlspecialchars($getData['fullname']) ?></span>
                  <?php } ?>
                </a>
                 
                </div>
                <div class="cart-icon">
                    <span class="cart-count"><?= $cart_count ?></span>
                    <a  href="index.php?management=cart"><i class="fa-solid fa-cart-shopping shopping"></i></a>
                </div>
                <div class="bell-icon">
                    <i class="fa-solid fa-bell bell"></i>
                </div>
                <div class="creatdow">
                    <i class="fa-solid fa-caret-down"></i>
                </div>
            </div>
            <div class="navbars-light-dark">
                <label for="light-darks" class="darks-light">
                    <i class="fas fa-sun  suns "></i>
                    <i class="fas fa-moon  moons "></i>
                    <input type="checkbox" id="light-darks">
                </label>
            </div>
           </div>
                 
       <!-- PC -->

           <nav class="containers">
                <ul class="main-menu-lv1">
                     <!-- GIAY NIKE -- -->
                 <li class="menu menu-lv1"><a href="index.php?management=nike">
                    Giày Nike <i class="fa-solid fa-caret-down"></i></a>
                    <div class="sub-menu-lv2 ">
                        <ul class="main-menu-lv2">
                            <li><a href="index.php?management=nikemale">Giày Nam</a></li>
                            <li><a href="index.php?management=nikefemale">Giày Nữ</a></li>
                        </ul>
                    </div>
                </li >
                <!-- GIAYADIDAS -->
                 <li  class="menu"><a href="index.php?management=adidas">Giày Adidas</a></li>
                 <!-- GIAYPUMA -->
                 <li  class="menu  menu-lv2"><a href="index.php?management=puma">
                    Giày Puma <i class="fa-solid fa-caret-down"></i></a>
                    <div class="sub-menu-lv2 ">
                        <ul class="main-menu-lv2">
                            <li><a href="index.php?management=pumamale">Giày Nam </a></li>
                            <li><a href="index.php?management=pumafemale">Giày Nữ</a></li>
                        </ul>
                    </div>
                </li>
            <!-- GIAYJORDAN -->
                 <li  class="menu"><a href="index.php?management=asic">Giày Asics</a></li>
                 <!-- GIAYTHETHAO -->
                 <li  class="menu"><a href="index.php?management=sports">Giày Thể Thao</a></li>
                 <!-- SALE -->
                 <li  class="menu"><a href="index.php?management=sale">Sale</a></li>
                 <!-- LIENHE -->
                 <li  class="menu"><a href="index.php?management=contact"> Liên Hệ</a></li>
                 <!-- BLOG -->
                 <li  class="menu"><a href="index.php?management=blog">Blog</a></li>
                </ul>
           </nav>
</div>

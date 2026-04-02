<?php
$getData = getRaw("
    SELECT 
        p.id_category_product,
        p.name_category,
        i.id_product,
        i.name_product,
        i.images,
        i.sale,
        i.type,
        i.discount,
        i.price_product,
        i.product_status
    FROM category_product p
    INNER JOIN product_management i 
        ON p.id_category_product = i.id_category_product
    GROUP BY p.id_category_product, i.id_product, i.name_product, i.images, i.sale, i.discount,  i.type, i.price_product, i.product_status
    ORDER BY p.id_category_product DESC
");
$getImages =getRaw(" SELECT*FROM promotional_images");
// Tạo mapping giữa sort_order và class
$orderClasses = [
    1 => 'listone',
    2 => 'listtwo',
    3 => 'listthree'
];
?>

<div id="imges-one">
    <?php foreach ($getImages as $item): ?>
        <?php 
            $order = (int)$item['sort_order']; 
            if (!isset($orderClasses[$order])) continue; // Bỏ qua nếu sort_order không hợp lệ
        ?>
        <div class="slider-list">
            <div class="list <?= $orderClasses[$order] ?>">
                <img src="admin/templates/images/coverimage/<?= htmlspecialchars($item['promotional_image']) ?>" 
                     alt="Promotional Image <?= $order ?>">
            </div>
        </div>
    <?php endforeach; ?>
</div>
        <div class="infor-block">
            <div class="infor-block-content">
                <i class="fa-solid fa-medal infor-icon"></i>
                <div class="infor-block-text">
                  <p>Hàng chính hạng, chất lượng cao</p>
                </div>
            </div>
            <div class="infor-block-content">
                <i class="fa-solid fa-truck-fast infor-icon"></i>
            <div class="infor-block-text">
                <div class="infor-block-text">
                    <p>Miễn phí giao hàng >500k</p>
                </div>
            </div>
            </div>
            <div class="infor-block-content">
                <i class="fa-solid fa-arrow-right-arrow-left  infor-icon"></i>
            <div class="infor-block-text">
                <div class="infor-block-text">
                    Đổi hàng 30 ngày thủ tục đơn giản
                </div>
            </div>
             </div>
        </div>
        <div class="title-wrapper">
            <h3>SẢN PHẨM MỚI</h3>
            <div class="title-divider"></div>
            <div class="sub-title">#NEW</div>
        </div>
    
        <div id="container-product">
                <?php foreach($getData as $item) 
{ ?>
        <?php if($item['type'] == "Sản Phẩm Mới" && $item['product_status'] == 'Kích Hoạt' ) { ?>
            <!-- Giày Nike -->
            <!-- Nike Dunk Low Retro -->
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
              <?php }?>
        <?php }?>
        </div>
      
        <div class="title-wrapper">
            <h3>SẢN PHẨM  NỔI BẬT</h3>
            <div class="title-divider"></div>
            <div class="sub-title">#FEATURE</div>
        </div>
        <!-- SẢN PHẨM NỔI BẬT -->
        <div id="container-product">
     <?php foreach($getData as $item) { ?>
        <?php if($item['type'] == "Sản Phẩm Nổi Bật" && $item['product_status'] == 'Kích Hoạt') { ?>
            <!-- Giày Nike -->
            <!-- Nike Dunk Low Retro -->
            <div class="card">
                <div class="big-sale">🌟SIÊU SALE🌟</div>
                <div class="sale"><?php echo htmlspecialchars($item['sale']); ?>%</div>
                <div class="shoe"><a href="index.php?management=productdetail&id=<?php echo $item['id_product']; ?>">
                    <img src="admin/templates/image/<?php echo $item['images']?>" alt=""></a></div>
                <div class="name-category"><?php echo htmlspecialchars($item['name_category'])?></div>
                <span class="title"><?php echo htmlspecialchars($item['name_product']); ?></span>
                 <span class="sale-price"><?php echo htmlspecialchars(number_format($item['discount'], 0, '', '.')); ?>đ</span>
                <span class="price"><?php echo htmlspecialchars(number_format($item['price_product'], 0, '', '.')); ?>đ</span>
            </div>
              <?php }?>
        <?php }?>
      
        </div>
        <div class="title-wrapper">
            <h3>THƯƠNG HIỆU  NỔI BẬT</h3>
            <div class="title-divider"></div>
            <div class="sub-title">#FEATURE</div>
        </div>
     <div id="slider-images" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <?php 
        $indicatorIndex = 0; 
        foreach ($getData as $item) {
            if ($item['type'] == "Thương Hiệu Nổi Bật" && $item['product_status'] == 'Kích Hoạt') {
        ?>
            <li data-target="#slider-images" data-slide-to="<?php echo $indicatorIndex; ?>" 
                class="<?php echo $indicatorIndex === 0 ? 'active' : ''; ?>">
            </li>
        <?php 
            $indicatorIndex++;
            } 
        } 
        ?>
    </ol>

    <div class="carousel-inner slider-images-items" role="listbox">
        <?php 
        $isFirst = true; 
        foreach ($getData as $item) { 
            if ($item['type'] == "Thương Hiệu Nổi Bật" && $item['product_status'] == 'Kích Hoạt') {
        ?>
            <div class="carousel-item <?php echo $isFirst ? 'active' : ''; ?>">
                <img src="admin/templates/image/<?php echo $item['images']; ?>" width="1200" height="500" 
                     alt="<?php echo htmlspecialchars($item['name_product']); ?>">
                <div class="carousel-item-text">
                    <span>Mới</span>
                    <p><?php echo htmlspecialchars($item['name_product']); ?></p>
                </div>
            </div>
        <?php 
            $isFirst = false; 
            } 
        } 
        ?>
    </div>
            <a class="carousel-control-prev" href="#slider-images" role="button" data-slide="prev">
                <span ><i class="fa-solid fa-angle-left"></i></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#slider-images" role="button" data-slide="next">
                <span ><i class="fa-solid fa-angle-right"></i></span>
                <span class="sr-only">Next</span>
            </a>
          </div>
          <!--  PC-->
          <div class="title-wrapper">
            <h3>TIN TỨC FATHERSHOES.VN</h3>
            <div class="title-divider"></div>
            <div class="sub-title">#BLOG</div>
        </div>
          <div id="carouselId" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselId" data-slide-to="0" class="active"></li>
                <li data-target="#carouselId" data-slide-to="1"></li>
            </ol>
            <div class="carousel-inner slider-images-items-blog" role="listbox">
                <div class="carousel-item active">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/adidas/adidas-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 8 MẪU GIÀY ADIDAS SAMBA HOT NHẤT HIỆN NAY</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/puma/puma-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 15 MẪU GIÀY THỂ THAO NỮ PUMA ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                                <span>Trong thế giới thời trang, giày thể thao không chỉ đơn thuần là một sản phẩm, mà nó còn trở thành bi...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">REVIEW GIÀY NIKE COURT ROYALE ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                             <span>Giày Nike Court Royale được biết đến với sự tối giản, thoải mái và tính đa dụng, đôi giày đã chinh p...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-2.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                             <a href=""> <h3 class="blog-box-title-h3">NHỮNG BẢN PHỐI MÀU GIÀY NIKE JORDAN NU RETRO 1 ĐẸP</h3></a>
                             <span>Giày Nike Jordan Nu Retro 1 - một biểu tượng thời trang và thể thao đã đi vào lịch sử với sự đẹp độc...</span>
                            </div>
                         </div>
                      </div>
                </div>
                <div class="carousel-item">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-3.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 10 MẪU GIÀY ĐI CHƠI HALLOWEEN ĐỘC ĐÁO NHẤT</h3></a>
                             <span>Halloween là một trong những ngày lễ được ưa chuộng nhất trên toàn thế giới. Đây là dịp để bạn có th...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-4.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 9 ĐÔI GIÀY NIKE ZOOMX ĐỈNH NHẤT MÀ BẠN KHÔNG THỂ BỎ LỠ</h3></a>
                                <span>Có thể nói rằng Nike ZoomX là một tên tuổi không còn xa lạ với những người yêu thời trang và thể tha...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-5.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">KHÁM PHÁ GIÀY NIKE INFINITYRN 4: HIỆU SUẤT VÀ BỀN VỮNG</h3></a>
                                <span>Thế giới của giày chạy không ngừng chuyển động và phát triển, và Nike luôn ở phía trước trong việc đ...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/vesinhgiay.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">CÁCH VỆ SINH GIÀY HƯỚNG DẪN TẬN TÌNH CHO ĐÔI GIÀY YÊU QUÝ</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                      </div>
                </div>
            </div>
            <a class="carousel-control-prev "  href="#carouselId" role="button" data-slide="prev">
                <span ><i class="fa-solid fa-angle-left"></i></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next "   href="#carouselId" role="button" data-slide="next">
                <span ><i class="fa-solid fa-angle-right"></i></span>
                <span class="sr-only">Next</span>
            </a>
          </div>
<!-- TABLET -->
          <div id="carouselIds" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators ">
                <li data-target="#carouselIds" data-slide-to="0" class="active"></li>
                <li data-target="#carouselIds" data-slide-to="1"></li>
                <li data-target="#carouselIds" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner slider-images-items-tablet" role="listbox">
                <div class="carousel-item active">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/adidas/adidas-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 8 MẪU GIÀY ADIDAS SAMBA HOT NHẤT HIỆN NAY</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/puma/puma-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 15 MẪU GIÀY THỂ THAO NỮ PUMA ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                                <span>Trong thế giới thời trang, giày thể thao không chỉ đơn thuần là một sản phẩm, mà nó còn trở thành bi...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">REVIEW GIÀY NIKE COURT ROYALE ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                             <span>Giày Nike Court Royale được biết đến với sự tối giản, thoải mái và tính đa dụng, đôi giày đã chinh p...</span>
                            </div>
                         </div>
                        </div>
                </div>
                <div class="carousel-item">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-3.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 10 MẪU GIÀY ĐI CHƠI HALLOWEEN ĐỘC ĐÁO NHẤT</h3></a>
                             <span>Halloween là một trong những ngày lễ được ưa chuộng nhất trên toàn thế giới. Đây là dịp để bạn có th...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-4.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 9 ĐÔI GIÀY NIKE ZOOMX ĐỈNH NHẤT MÀ BẠN KHÔNG THỂ BỎ LỠ</h3></a>
                                <span>Có thể nói rằng Nike ZoomX là một tên tuổi không còn xa lạ với những người yêu thời trang và thể tha...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-5.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">KHÁM PHÁ GIÀY NIKE INFINITYRN 4: HIỆU SUẤT VÀ BỀN VỮNG</h3></a>
                                <span>Thế giới của giày chạy không ngừng chuyển động và phát triển, và Nike luôn ở phía trước trong việc đ...</span>
                            </div>
                         </div>
                      </div>
                </div>
                <div class="carousel-item">
                    <div class="blogs-infor">
                   <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-2.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                             <a href=""> <h3 class="blog-box-title-h3">NHỮNG BẢN PHỐI MÀU GIÀY NIKE JORDAN NU RETRO 1 ĐẸP</h3></a>
                             <span>Giày Nike Jordan Nu Retro 1 - một biểu tượng thời trang và thể thao đã đi vào lịch sử với sự đẹp độc...</span>
                            </div>
                         </div>
                   <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-6.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                             <a href=""> <h3 class="blog-box-title-h3">REVIEW 11 PHỐI MÀU GIÀY NIKE NỮ ĐẸP MẮT NHẤT</h3></a>
                             <span>Buổi hẹn này bạn muốn gây ấn tượng với nửa kia nhưng lại chán ngấy cảnh đôi chân sưng vù vì đi giày ..</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/vesinhgiay.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">CÁCH VỆ SINH GIÀY HƯỚNG DẪN TẬN TÌNH CHO ĐÔI GIÀY YÊU QUÝ</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                      </div>
                </div>
            </div>
          </div>
          <!-- MOBILE -->
          <div id="carouselId-mobile" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators ">
                <li data-target="#carouselId-mobile" data-slide-to="0" class="active"></li>
                <li data-target="#carouselId-mobile" data-slide-to="1"></li>
                <li data-target="#carouselId-mobile" data-slide-to="2"></li>
                <li data-target="#carouselId-mobile" data-slide-to="3"></li>
            </ol>
            <div class="carousel-inner slider-images-items-mobile" role="listbox">
                <div class="carousel-item active">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/adidas/adidas-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 8 MẪU GIÀY ADIDAS SAMBA HOT NHẤT HIỆN NAY</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/puma/puma-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 15 MẪU GIÀY THỂ THAO NỮ PUMA ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                                <span>Trong thế giới thời trang, giày thể thao không chỉ đơn thuần là một sản phẩm, mà nó còn trở thành bi...</span>
                            </div>
                         </div>
                        </div>
                    </div>
                    <div class="carousel-item ">
                        <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-1.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">REVIEW GIÀY NIKE COURT ROYALE ĐƯỢC YÊU THÍCH NHẤT</h3></a>
                             <span>Giày Nike Court Royale được biết đến với sự tối giản, thoải mái và tính đa dụng, đôi giày đã chinh p...</span>
                            </div>
                         </div>
                         <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-3.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 10 MẪU GIÀY ĐI CHƠI HALLOWEEN ĐỘC ĐÁO NHẤT</h3></a>
                             <span>Halloween là một trong những ngày lễ được ưa chuộng nhất trên toàn thế giới. Đây là dịp để bạn có th...</span>
                            </div>
                         </div>
                        </div>
                </div>
                <div class="carousel-item">
                    <div class="blogs-infor">
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-4.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">TOP 9 ĐÔI GIÀY NIKE ZOOMX ĐỈNH NHẤT MÀ BẠN KHÔNG THỂ BỎ LỠ</h3></a>
                                <span>Có thể nói rằng Nike ZoomX là một tên tuổi không còn xa lạ với những người yêu thời trang và thể tha...</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-5.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">KHÁM PHÁ GIÀY NIKE INFINITYRN 4: HIỆU SUẤT VÀ BỀN VỮNG</h3></a>
                                <span>Thế giới của giày chạy không ngừng chuyển động và phát triển, và Nike luôn ở phía trước trong việc đ...</span>
                            </div>
                         </div>
                      </div>
                </div>
                <div class="carousel-item">
                    <div class="blogs-infor">
                   <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/nkie/nike-6.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                             <a href=""> <h3 class="blog-box-title-h3">REVIEW 11 PHỐI MÀU GIÀY NIKE NỮ ĐẸP MẮT NHẤT</h3></a>
                             <span>Buổi hẹn này bạn muốn gây ấn tượng với nửa kia nhưng lại chán ngấy cảnh đôi chân sưng vù vì đi giày ..</span>
                            </div>
                         </div>
                        <div class="blog-box">
                            <div class="blog-box-image"><a href=""></a><img src="images/vesinhgiay.jpg" alt="">
                            <div class="blog-box-cation"><span>Fathershoes.vn</span></div>
                         </div>
                            <div class="blog-box-title">
                                <a href=""> <h3 class="blog-box-title-h3 ">CÁCH VỆ SINH GIÀY HƯỚNG DẪN TẬN TÌNH CHO ĐÔI GIÀY YÊU QUÝ</h3></a>
                             <span>Trong thế giới đầy sự đa dạng của thời trang và giày thể thao, có những biểu tượng vĩ đại không bao ...</span>
                            </div>
                         </div>
                      </div>
                </div>
            </div>
          </div>
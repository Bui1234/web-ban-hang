<?php 
$getData = getRaw("
    SELECT 
       i.id_product,
        i.name_product,
        i.images,
        i.sale,
        i.type,
        i.discount,
        i.price_product,
        i.product_status,
        p.name_category
    FROM product_management i
    INNER JOIN category_product p 
        ON p.id_category_product = i.id_category_product
      WHERE (i.type = 'Sản Phẩm Mới' OR i.type = 'Sản Phẩm Nổi Bật')
      AND  i.product_status = 'Kích Hoạt'
      AND p.name_category = 'Giày Adidas'
");
$getImages =getRaw(" SELECT*FROM promotional_images");
$getLogo = getRaw("
SELECT 
i.images_logo,
p.name_category
FROM logo i
INNER JOIN category_product p 
ON p.id_category_product = i.id_category_product ");
?>
<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Giày Adidas Chính Hãng</a></li>
            </ul>
        </div>
        <div class="container-shoes">
        <div class="category-description">
         <div class="title-shoes">
            <h1>GIÀY ADIDAS CHÍNH HÃNG</h1>
              <?php foreach ($getLogo as $item) {
                if($item['name_category'] == 'Giày Adidas') {
                ?>
            <div class="brand"><img src="admin/templates/images/logo/<?= htmlspecialchars($item['images_logo']) ?>" alt=""></div>
            <?php } }?>
         </div>
           <?php foreach ($getImages as $item) {?>
            <?php 
            $order = (int)$item['sort_order']; 
            if ($item['sort_order'] == 2) 
                {; // Bỏ qua nếu sort_order không hợp lệ
        ?>
          <div class="picture-shoes"><img src="admin/templates/images/coverimage/<?= htmlspecialchars($item['promotional_image']) ?>" alt=""></div>
     <?php }}?>
          <span>Giày Adidas chính hãng, mẫu mã đa đạng, bền đẹp, giá luôn tốt nhất. Tất cả sản phẩm đều được nhập khẩu chính hãng. 30 ngày đổi hàng, bảo hành 6 tháng, miễn phí vận chuyển toàn quốc.</span>
        </div>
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
        <h1 class="name-shoes">ADISDAS</h1>
        <div id="container-product">
             <!-- Giày Adidas -->
        <?php foreach($getData as $item) 
       { ?>
        
                   <div class="card">
                <div class="big-sale">🌟SIÊU SALE🌟</div>
                <?php if($item['type'] == "Sản Phẩm Mới")
                    {?>
                     <div class="type">🌟<?php echo htmlspecialchars($item['type']); ?>🌟</div>
                    <?php }?>
                <div class="sale"><?php echo htmlspecialchars($item['sale']); ?>%</div>
                <div class="shoe"><a href="index.php?management=productdetail&id=<?php echo $item['id_product']; ?>">
                    <img src="admin/templates/image/<?php echo $item['images']?>" alt="">
                </a></div>
                <div class="name-category"><?php echo htmlspecialchars($item['name_category'])?></div>
                <span class="title"><?php echo htmlspecialchars($item['name_product']); ?></span>
                 <span class="sale-price"><?php echo htmlspecialchars(number_format($item['discount'], 0, '', '.')); ?>đ</span>
                <span class="price"><?php echo htmlspecialchars(number_format($item['price_product'], 0, '', '.')); ?>đ</span>
            </div>
              <?php }?>
    
           
    </div>
    <div class="title-wrapper">
        <h3>KHÁCH HÀNG NÓI VỀ FATHERSHOES</h3>
        <div class="title-divider"></div>
        <div class="sub-title">#FEATURE</div>
    </div>
    <div class="hiden-customer">
    <div class="blogs-customer">
        <div class="blog-customer-box">
            <div class="blog-box-image"><img src="images/customer/adidas_1.jpg" alt="">
         </div>
            <div class="blog-box-title">
                 <p class="blog-box-title-p ">Tìm một đôi giày ưng ý không hề dễ dàng, nhưng từ khi biết đến Fathershoes.vn thì hoàn toàn tin tưởng, nhiều mẫu đẹp và đã chọn được một em Adidas ưng ý!</p>
             <span>⭐⭐⭐⭐⭐</span>
            </div>
         </div>
         <div class="blog-customer-box">
            <div class="blog-box-image"><img src="images/customer/nike_1.jpg" alt="">
         </div>
            <div class="blog-box-title">
                 <p class="blog-box-title-p ">Fathershoes.vn bán hàng chính hãng, giá rất ok, tôi đã mua một đôi giày chạy bộ của Nike đi rất êm và thích.</p>
                 <span>⭐⭐⭐⭐⭐</span>
            </div>
         </div>
         <div class="blog-customer-box">
            <div class="blog-box-image"><img src="images/customer/customer1.jpg" alt="">
         </div>
            <div class="blog-box-title">
                 <p class="blog-box-title-p ">Mua hàng của Fathershoes.vn thì rất yên tâm rồi, mình mua luôn 2 đôi vì nhiều mẫu đẹp quá! Sẽ ủng hộ shop thường xuyên.</p>
                 <span>⭐⭐⭐⭐⭐</span>
            </div>
         </div>
         <div class="blog-customer-box">
            <div class="blog-box-image"><img src="images/customer/vesinhgiay.jpg" alt="">
         </div>
            <div class="blog-box-title">
                 <p class="blog-box-title-p ">Mới mua combo chăm sóc giày của Myshoes sử dụng rất tốt, vệ sinh giày siêu sạch, xịt nano rất hiệu quả khi đi trời mưa.</p>
                 <span>⭐⭐⭐⭐⭐</span>
            </div>
         </div>
      </div>
    </div>
      <!-- moblie
      <div id="carouselId-customer" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselId-customer" data-slide-to="0" class="active"></li>
            <li data-target="#carouselId-customer" data-slide-to="1"></li>
        </ol>
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active">
                <div class="blogs-customer">
                <div class="blog-customer-box">
                    <div class="blog-box-image"><img src="images/customer/adidas_1.jpg" alt="">
                 </div>
                    <div class="blog-box-title">
                         <p class="blog-box-title-p ">Tìm một đôi giày ưng ý không hề dễ dàng, nhưng từ khi biết đến Fathershoes.vn thì hoàn toàn tin tưởng, nhiều mẫu đẹp và đã chọn được một em Adidas ưng ý!</p>
                     <span>⭐⭐⭐⭐⭐</span>
                    </div>
                 </div>
                 <div class="blog-customer-box">
                    <div class="blog-box-image"><img src="images/customer/nike_1.jpg" alt="">
                 </div>
                    <div class="blog-box-title">
                         <p class="blog-box-title-p ">Fathershoes.vn bán hàng chính hãng, giá rất ok, tôi đã mua một đôi giày chạy bộ của Nike đi rất êm và thích.</p>
                         <span>⭐⭐⭐⭐⭐</span>
                    </div>
                 </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="blogs-customer">
                    <div class="blog-customer-box">
                        <div class="blog-box-image"><img src="images/customer/customer1.jpg" alt="">
                     </div>
                        <div class="blog-box-title">
                             <p class="blog-box-title-p ">Mua hàng của Fathershoes.vn thì rất yên tâm rồi, mình mua luôn 2 đôi vì nhiều mẫu đẹp quá! Sẽ ủng hộ shop thường xuyên.</p>
                             <span>⭐⭐⭐⭐⭐</span>
                        </div>
                     </div>
                     <div class="blog-customer-box">
                        <div class="blog-box-image"><img src="images/customer/vesinhgiay.jpg" alt="">
                     </div>
                        <div class="blog-box-title">
                             <p class="blog-box-title-p ">Mới mua combo chăm sóc giày của Myshoes sử dụng rất tốt, vệ sinh giày siêu sạch, xịt nano rất hiệu quả khi đi trời mưa.</p>
                             <span>⭐⭐⭐⭐⭐</span>
                        </div>
                     </div>
                    </div>
            </div>
        </div>
      </div> -->
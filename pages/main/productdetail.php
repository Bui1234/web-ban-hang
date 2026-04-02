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
$getImages = oneRaw("
    SELECT 
        COALESCE(GROUP_CONCAT(i.image_detail SEPARATOR '||'), '') AS images 
    FROM product_management p
    INNER JOIN images_detail i ON p.id_product = i.id_product
    WHERE p.id_product = '$id'
    GROUP BY p.id_product
");
$getLogo = oneRaw("
SELECT 
i.images_logo,
p.name_category,
c.id_product
FROM logo i
INNER JOIN category_product p 
ON p.id_category_product = i.id_category_product 
INNER JOIN product_management c
ON c.id_category_product = p.id_category_product
    WHERE c.id_product = '$id'
");

if(!$getData){
    echo "Sản phẩm không tồn tại!";
    exit;
}
?>
<div class="backhome">
            <ul class="breadcrumbs">
                <li><a href="http://localhost/fathershoes/index.php">Trang Chủ</a></li>
                <li><a href="#">Chi tiết sản phẩm</a></li>
                <li><a href="#"> <?= $getData['name_product'] ?> </a></li>
            </ul>
</div>

<div class="container_product">
    <div class="box_images">
        <div class="slider_image">
<?php
    if ($getImages && $getImages['images'] !== '') {
        $imgs = explode('||', $getImages['images']);
        foreach ($imgs as $img) {
            if (trim($img) === '') continue;
            ?>
            <div class="image">
                <img src="admin/templates/image/<?php echo htmlspecialchars($img); ?>"
                     alt="Ảnh nhỏ"
                     onclick="document.getElementById('mainGalleryImage').src=this.src;">
            </div>
            <?php
        }
    } else {
        echo '<p>No image</p>';
    }
    ?>
    </div>
    <div class="gallery">
        <div class="gallery_ner">
           <?php
    if ($getImages && $getImages['images'] !== '') {
        $imgs = explode('||', $getImages['images']);
        $firstImg = trim($imgs[0]);
        ?>
        <img id="mainGalleryImage" 
             src="admin/templates/image/<?php echo htmlspecialchars($firstImg); ?>" 
             alt="Ảnh lớn">
        <?php
    } else {
        echo '<p>No image</p>';
    }
    ?>
        </div>
    </div>
    </div>
    <div class="box_detail">
           <div class="box_tiltle">
            <h2><?= $getData['name_product'] ?></h2>
           </div>
           <div class="box_infor">
             <div class="box_price">
                <span class="price_sale"><?=  htmlspecialchars(number_format($getData['discount'] , 0, '', '.'));?>đ</span>
                <span class="original_price"><?= htmlspecialchars(number_format($getData['price_product'] , 0, '', '.')); ?>đ</span>
             </div>
             <div class="box_type">
              <li>Kho hàng: <?=  htmlspecialchars($getData['product_status']) ?></li>
              <li>Số lượng hàng: <?=  htmlspecialchars($getData['quantity']) ?></li>
              <li>Mã đơn : <?=  htmlspecialchars($getData['code_product']) ?></li>
             </div>
          <div class="brand"><img src="admin/templates/images/logo/<?= htmlspecialchars($getLogo['images_logo']) ?>" alt="">
        </div>
            </div>
           <div class="box_size">
                <p>Chọn size</p>
                <div class="number_size">
                    <span>37</span>
                    <span>38</span>
                    <span>39</span>
                    <span>40</span>
                    <span>41</span>
                    <span>42</span>
                    <span>43</span>
                </div>
           </div>
           <form method ="POST" action="pages/main/handle.php" id="form_add_cart"  enctype="multipart/form-data">
           <div class="box_buy">
           <input type="hidden" id= "id" name="id" value="<?= $getData['id_product'] ?>">
           <input type="hidden" id = "name" name="name" value="<?= htmlspecialchars($getData['name_product']) ?>">
           <input type="hidden" id = "code" name="code" value="<?= htmlspecialchars($getData['code_product']) ?>">
           <input type="hidden" id = "price" name="price" value="<?= htmlspecialchars($getData['discount']) ?>">
           <input type="hidden" id = "image" name="image" value="<?= $getData['images'] ?>">
           <input type="hidden" id="size" name="size" value="">
            <input type="number"  class = "add_quantity" name="quantity" value="1" min="0" >
            <div class="loading">
           <input type="submit" class="add_cart" name= "add_to_cart" value="Thêm Giỏ Hàng">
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
            <div class="loading">
           <input type="submit" class="buy_now" name= "buy_now" value="Mua Hàng Ngay"> 
            <div id="loading-buy">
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
           </form>
           <div class="box_chocie">
            <h2>Tại sao khách hàng lựa chọn Fathershoes?</h2>
            <p>✓ 100% Hàng chính hãng, giấy chứng nhận chính hãng</p>
            <p>✓ Đổi hàng trong 30 ngày, bảo hành 1 năm, hậu mãi trọn đời</p>
            <p>✓ Uy tín hơn 9 năm được khẳng định trên toàn quốc</p>
            <p>✓ Hơn 100.000 khách hàng đã tin tưởng lựa chọn Myshoes.vn</p>
            <p>✓ Nhân viên tư vấn tận tình, dịch vụ khách hàng tốt nhất</p>
            <p>✓ 99% khách hàng hài lòng về chất lượng sản phẩm, dịch vụ</p>
            <p>✓ Miễn phí vận chuyển toàn quốc với đơn trên 500.000đ</p>
            <p>✓ Giá cả hợp lý, hệ thống điểm thưởng, quà tặng hấp dẫn</p>
           </div>
    </div>
</div>
<div class="box_describe">
   <h1>Mô Tả Sản Phẩm</h1>
   <p> <?=  htmlspecialchars($getData['detailed_description']) ?></p>
   <p> <?=  htmlspecialchars($getData['short_description']) ?></p>
   <div class="box_image">
    <?php
    if ($getImages && $getImages['images'] !== '') {
        $imgs = explode('||', $getImages['images']);
        foreach ($imgs as $img) {
            if (trim($img) === '') continue;
            ?>
            <div class="iamge_describe">
                <img src="admin/templates/image/<?php echo htmlspecialchars($img); ?>"
                     alt="Ảnh nhỏ" >
            </div>
            <?php
        }
    } else {
        echo '<p>No image</p>';
    }
    ?> </div>
</div>
<div class="container_contact">
   <div class="box_commit">
    <h2>* Fathershoes.vn cam kết:</h2>
    <p>-<?= $getData['name_product'] ?> chính hãng 100%. Phát hiện hàng Fake đền tiền gấp 2 lần giá sản phẩm.</p>
    <p>- Fathershoes.vn miễn phí giao hàng toàn quốc (với đơn hàng từ 500.000 vnđ).</p>
    <p>- Đổi hàng trong 30 ngày. <span> (Áp dụng với sản phẩm chưa sử dụng, nguyên vẹn như khi nhận hàng)</span></p>
   </div>
   <div class="box_method">
    <h2>* Cách thức mua hàng:</h2>
    <p>- Khách hàng MUA HÀNG trên website hoặc gọi điện tới Hotline: 0967 613 647 để được tư vấn.</p>
    <p>- Khách hàng sẽ nhận được sản phẩm sau 1 - 3 ngày kể từ khi đặt hàng.</p>
   </div>
   <div class="box_infor_contac">
     <h2>* Thông tin liên hệ Fathershoes.vn:</h2>
    <p>+ Showroom:  147 Tân Mai, Hà Nội. </p>
    <p>+ Điện thoại: 0967 613 647 / Hotline: 0973 711 868 (Zalo, Viber)</p>
    <p>+ Email: cskh@fathershoes.vn</p>
    <p>+ Website: https//fathershoes.vn</p>
   </div>
</div>
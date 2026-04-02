// Hàm dùng chung để gửi AJAX với xác nhận
function sendCategoryRequest(url, data, confirmMsg, successMsg, failureMsg) {
  if (confirm(confirmMsg)) {
    $.post(url, data, null, 'json')
      .done(res => {
        alert(res.success ? successMsg : failureMsg + (res.message ? ": " + res.message : ""));
        if (res.success) setTimeout(() => location.reload(), 1000);
      })
      .fail((_, __, err) => alert("Lỗi khi gửi yêu cầu: " + err));
  }
}
//productcatalogmanagement
const handleUrl = '/fathershoes/admin/templates/layout/productcatalogmanagement/handle.php';
// Xóa danh mục
$('.delete-category').click(function(e) {
  e.preventDefault();
  const id = $(this).data('idcategory');
  sendCategoryRequest(handleUrl, { idcategory: id }, 
    "Bạn có chắc muốn xóa danh mục này không?",
    "Xóa thành công!", 
    "Không thể xóa danh mục vì còn sản phẩm liên quan");
});

// Sửa danh mục
$('#form_update_category').submit(function(e) {
  e.preventDefault();
  sendCategoryRequest(handleUrl, {
    id_category_product: $("#id_category_product").val(),
    name_category_product: $("#name_category_product").val(),
    update_category_product: true
  }, 
  "Bạn có chắc muốn sửa danh mục này không?",
  "Sửa thành công", 
  "Sửa thất bại");
});

// Thêm danh mục
$('#form_add_category').submit(function(e) {
  e.preventDefault();
  sendCategoryRequest(handleUrl, {
    name_category_product: $("#name_category_product").val(),
    add_category_product: true
  }, 
  "Bạn có chắc muốn thêm danh mục này không?",
  "Thêm thành công", 
  "Thêm thất bại");
});
//detailedimagemanagement 
const handleUrl_detailImage = '/fathershoes/admin/templates/layout/detailedimagemanagement/handle.php'
//Delete detail images
$('.delete-images').click(function(e) {
  e.preventDefault();
  const id = $(this).data('idimages');
  sendCategoryRequest(handleUrl_detailImage, { idimages: id }, 
    "Bạn có chắc muốn xóa ảnh này không?",
    "Xóa thành công!", );
});
//Update detail images
// $('#form_update_images_detail').submit(function(e) {
//   e.preventDefault();
//   sendCategoryRequest(handleUrl_detailImage, {
//     id_product: $("#id_product").val(),
//      id_images_detail: $("#id_images_detail").val(),
//     image_detail: $("#image_detail").val(),
//     update_images_detail: true
//   }, 
//   "Bạn có chắc muốn sửa danh mục này không?",
//   "Sửa thành công", 
//   "Sửa thất bại");
// });
//promotional_images
const handleUrl_promoImage = '/fathershoes/admin/templates/layout/promotionalimages/handle.php'
//Delete 
$('.delete-promo-images').click(function (e){
  e.preventDefault();
  const id = $(this).data('idimages');
    sendCategoryRequest(handleUrl_promoImage, { idimages: id }, 
    "Bạn có chắc muốn xóa ảnh này không?",
    "Xóa thành công!", );
})
//DELETE
const handleUrl_logo = '/fathershoes/admin/templates/layout/logomanagement/handle.php'
$('.delete-logo').click(function (e){
  e.preventDefault();
  const id = $(this).data('idlogo');
    sendCategoryRequest(handleUrl_logo, { idlogo: id }, 
    "Bạn có chắc muốn xóa ảnh này không?",
    "Xóa thành công!", );
})
//acountcustomer 
const handleUrl_acountcustomer = '/fathershoes/admin/templates/layout/acountcustomer/handle.php';
$('.delete-user').click(function (e) {
    e.preventDefault();
    const id = $(this).data('iduser');
    sendCategoryRequest(
        handleUrl_acountcustomer,
        { iduser: id },
        "Bạn có chắc muốn xóa người dùng này không?",
        "Xóa thành công!",
        "Xóa thất bại" );
});
// infor new order

function loadOrders(){
    $.get('/fathershoes/admin/templates/layout/inforneworder/get-new-orders.php', function(data){

        $("#order-badge").text("(" + data.count + ")");

        let html = "";

        if(data.orders && data.orders.length > 0){
            data.orders.forEach(order=>{
                html += `
                <div class="order-item">
                    <p><b>${order.fullname || order.email}</b> vừa đặt đơn</p>

                    <a href="#" 
                       class="view-order" 
                       data-id="${order.user_id}">
                        👉 Xem đơn hàng
                    </a>
                </div>
                `;
            });
        }else{
            html = "Không có đơn mới";
        }

        $("#order-dropdown").html(html);

    }, 'json');
}

// load lần đầu
$(document).ready(function(){
    loadOrders();
});

// hover reload
$(".order-box").mouseenter(function(){
    loadOrders();
});

// click xử lý
$(document).on("click", ".view-order", function(e){
      e.stopPropagation(); 
    e.preventDefault();

    let userId = $(this).data("id");

    $.post('/fathershoes/admin/templates/layout/inforneworder/mark-as-read.php', {
        user_id: userId
    }, function(res){

        let current = parseInt($("#order-badge").text().replace(/[()]/g, "")) || 0;
        if(current > 0){
            current--;
            $("#order-badge").text("(" + current + ")");
        }

        loadOrders();

        window.location.href = "/fathershoes/admin/index.php?action=acountcustomer&query=view&id=" + userId;

    }, 'json');
});
$(".order-box").click(function(){

    $.post('/fathershoes/admin/templates/layout/inforneworder/mark-all-read.php', function(res){

        // 🔻 reset badge về 0
        $("#order-badge").text("(0)");

        // 👉 reload lại dropdown (sẽ trống)
        loadOrders();

    }, 'json');

});
//Ẩn thanh bar trong 
  function setHideBoxAndRedirect(event, url) {
    event.preventDefault();
    localStorage.setItem("hideBox", "true");
    window.location.href = url;
  }
window.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search); 
  const query = urlParams.get("query");

  if (query === "view" && localStorage.getItem("hideBox") === "true") {
    const box = document.querySelector(".menu_management");
    if (box) box.classList.add("hidden");
  }
});

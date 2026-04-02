
var checked = document.querySelector('#light-darks')
var checkedMobile = document.querySelector('#light-darks-mobile')
var blogtitle = document.querySelectorAll('.blog-box-title-h3')
var next = document.querySelectorAll('.carousel-control-next')
var prev = document.querySelectorAll('.carousel-control-prev')
checked.addEventListener('click',function(){
    document.body.classList.toggle('dark')
   blogtitle.forEach(function(item){
     item.classList.toggle('lights')
   })
   next.forEach(function(item){
     item.classList.toggle('darks')
   })
   prev.forEach(function(item){
     item.classList.toggle('darks')
   })
   document.querySelector('.footer').classList.toggle('darks-footer')
})
// checkedMobile.addEventListener('click',function(){
//     document.body.classList.toggle('dark')
//    blogtitle.forEach(function(item){
//      item.classList.toggle('lights')
//    })
//    next.forEach(function(item){
//      item.classList.toggle('darks')
//    })
//    prev.forEach(function(item){
//      item.classList.toggle('darks')
//    })
//    document.querySelector('.footer').classList.toggle('darks-footer')
// })
// var bar = document.querySelector('.navbar-bar')
// var containersTablet = document.querySelector('.containers-tablet')
// var close = document.querySelector('.icon-close')
// var overPlay= document.querySelector('.overplay')

// if(containersTablet)
// {
 
//     bar.addEventListener('click',function(){
//      if(containersTablet)
//      {
//       containersTablet.classList.add('show')
//      }
//      if(overPlay)
//      {
//      overPlay.classList.add('show')
//      }
//   })
//   overPlay.addEventListener('click',function()
//   {
//     containersTablet.classList.remove('show')
//     if(overPlay)
//      {
//      overPlay.classList.remove('show')
//      }
//   })
//   close.addEventListener('click', function()
//   {
//     containersTablet.classList.remove('show')
//     if(overPlay)
//     {
//     overPlay.classList.remove('show')
//     }
//   })
// }
// var iconsearch = document.querySelector('.search-icon')
// var navbarsearch = document.querySelector('.searchs-icon')
// iconsearch.addEventListener('click',function(){
//    navbarsearch.classList.toggle('show')
// })
// var creatDow = document.querySelector('.creatdow')
// var navbarMobnile = document.querySelector('.navbars-icon-mobile')
// creatDow.addEventListener('click', function(){
//   navbarMobnile.classList.toggle('show')
// });
// //Scroll-return
// var btnScroll = document.querySelector('.return')
// var docEL = document.documentElement
//  document.addEventListener('scroll', function(){
//   var scrollToTal = docEL.scrollHeight - docEL.clientHeight
//   if((docEL.scrollTop / scrollToTal) >= 0.4)
//   {
//     btnScroll.style.opacity = 1
//   }
//   else
//   {
//     btnScroll.style.opacity = 0
//   }
//   btnScroll.addEventListener('click', function(){
//    docEL.scrollTo({
//     top: 0,
//     behavior: 'smooth'
//    })
//   })
//  })

// --- Xử lý chọn size ---
const sizeButtons = document.querySelectorAll('.number_size span');
const sizeInput = document.querySelector('#size');
sizeButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    sizeButtons.forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    sizeInput.value = btn.textContent;
  });
});
//-- Xử lý về ship code --
const shippingRadio = document.querySelectorAll('input[name="shipping"]');
const shippingInput = document.querySelector('#shipping_hidden');

shippingRadio.forEach(btn => {
  btn.addEventListener('change', () => {
    shippingInput.value = btn.value;
  });
});

// PAYMENT
const paymentRadio = document.querySelectorAll('input[name="payment"]');
const paymentInput = document.querySelector('#payment_hidden');

paymentRadio.forEach(btn => {
  btn.addEventListener('change', () => {
    paymentInput.value = btn.value;
  });
});
// --- Gửi AJAX thêm giỏ hàng ---
function showLoading() {
  const loading = $('#loading-add');
  loading.fadeIn(300); 
  setTimeout(() => {
    loading.fadeOut(500); 
  }, 1000);
}
function showLoadingBuy() {
  const loading = $('#loading-buy');
  loading.fadeIn(100);
  setTimeout(() => {
    loading.fadeOut(300); 
  }, 500);
}
function erorrMessage(message) {
  const error = document.querySelector('.error-messages');
  if (error) {
    // Hiển thị thông báo lỗi
    error.textContent = message || "Đã xảy ra lỗi!";
    error.classList.add("error");
    setTimeout(() => {
      error.classList.remove("error");
    }, 3000);
}
};
const handleUrl = '/fathershoes/pages/main/handle.php';

function sendRequest(data) {
  $.post(handleUrl, data, null, 'json')
  .done(res => {
    if (!res.success) return erorrMessage(res.message || "Thao tác thất bại.");
     handleResponse(res, data);
  })
  .fail((_, __, err) => {
    console.error("Lỗi khi gửi yêu cầu:", err);
    alert("Đã xảy ra lỗi khi gửi yêu cầu. Vui lòng thử lại!");
  });
}
function handleResponse(res, data) {
  switch (data.action) {
    case 'login':
      showLoading();
      setTimeout(() => {
        if (res.redirect) window.location.href = res.redirect;
        else location.reload();
      }, 1500);
      break;

    case 'register':
      showLoading();
      setTimeout(() => {
          if (!$('#size').val()) {
    if (!$('#size-warning').length) {
      $('body').append('<div id="size-warning">Đăng ký thành công !</div>');
      $('#size-warning').fadeIn(200).delay(1500).fadeOut(400, function() {
        $(this).remove();
      });
    }
    return;
  }
        if (res.redirect) window.location.href = res.redirect;
        else location.reload();
      }, 800);
      break;

    case 'buy_now':
      showLoadingBuy();
      setTimeout(() => {
        if (res.redirect) window.location.href = res.redirect;
        else location.reload();
      }, 800);
      break;
    case 'btn_buy':
      showLoadingBuy();
      setTimeout(() => {
         if (res.redirect) window.location.href = res.redirect;
        else location.reload();
      }, 800);
    default: // thêm giỏ hàng
      showLoading();
      setTimeout(() => location.reload(), 2000);
      break;
  }
}
function sendCategoryRequest(data) {
  sendRequest(data);
}

$('.add_cart').click(function(e) {
  e.preventDefault();
  handleFormSubmit(false);
});
$('.buy_now').click(function(e) {
  e.preventDefault();
  handleFormSubmit(true);
});

function handleFormSubmit(isBuyNow) {
   if (!$('#size').val()) {
    if (!$('#size-warning').length) {
      $('body').append('<div id="size-warning">Vui lòng chọn size!</div>');
      $('#size-warning').fadeIn(200).delay(1500).fadeOut(400, function() {
        $(this).remove();
      });
    }
    return;
  }
  sendCategoryRequest({
    action: isBuyNow ? 'buy_now' : 'add_cart',
    buy_now: isBuyNow,
    id: $('#id').val(),
    name: $('#name').val(),
    code: $('#code').val(),
    price: $('#price').val(),
    image: $('#image').val(),
    size: $('#size').val(),
    quantity: $('.add_quantity').val()
  });
}

 document.addEventListener('DOMContentLoaded', function() {
    var formRegister = document.querySelector("#form-register");
    if (formRegister) {
        formRegister.addEventListener('submit', function(e) {
    e.preventDefault(); 
    let isValid = true;
    // Lấy input
    const fullname = document.getElementById("fullname");
    const email = document.getElementById("emails");
    const password = document.getElementById("password");
    const confirm = document.getElementById("confirm");
    // Reset lỗi
    document.querySelectorAll(".error-message").forEach(el => el.style.display = "none");
    document.querySelectorAll("input").forEach(el => el.classList.remove("error"));
    // Kiểm tra Họ tên
    if (fullname.value.trim() === "") {
        document.getElementById("error-fullname").style.display = "block";
        fullname.classList.add("error");
        isValid = false;
    }

    // Kiểm tra email
    if (email.value.trim() === "" || !email.value.includes("@")) {
        document.getElementById("error-email").style.display = "block";
        email.classList.add("error");
        isValid = false;
    }

    // Kiểm tra mật khẩu
    if (password.value.trim() === "") {
        document.getElementById("error-password").style.display = "block";
        password.classList.add("error");
        isValid = false;
    }

    // Kiểm tra nhập lại mật khẩu
    if (confirm.value.trim() === "" || confirm.value !== password.value) {
        document.getElementById("error-confirm").style.display = "block";
        confirm.classList.add("error");
        isValid = false;
    }

    // Nếu hợp lệ thì gửi form
    // Nếu hợp lệ thì gửi request
    if (isValid) {
      sendCategoryRequest({
          action: 'register',
          register: true,
          fullname: fullname.value,
          email: email.value,
          password: password.value,
          confirm:confirm.value
        } );
    }
});
    }
  });
 document.addEventListener('DOMContentLoaded', function() {
var formLogin = document.querySelector("#form-login")
if(formLogin){
formLogin.addEventListener('submit', function(e){
  e.preventDefault();
  isValid = true;
     const email = document.getElementById("emails");
    const password = document.getElementById("password");

     document.querySelectorAll(".error-message").forEach(el => el.style.display = "none");
    document.querySelectorAll("input").forEach(el => el.classList.remove("error"));
        // Kiểm tra email
    if (email.value.trim() === "" || !email.value.includes("@")) {
        document.getElementById("error-email").style.display = "block";
        email.classList.add("error");
        isValid = false;
    }
        // Kiểm tra mật khẩu
    if (password.value.trim() === "") {
        document.getElementById("error-password").style.display = "block";
        password.classList.add("error");
        isValid = false;
    }
    if (isValid) {
      sendCategoryRequest({
           action: 'login',
          login: true,
          email: email.value,
          password: password.value,
        });
    }
})
}
 });
 document.addEventListener('DOMContentLoaded', function() {
 const btnBuy = document.querySelector('#form_add_infor')
if(btnBuy)
{
  btnBuy.addEventListener('submit', function(e)
  {
    e.preventDefault();
    sendCategoryRequest({
     action : 'btn_buy',
     btn_buy: true,
     customer_name: $('#customer_name').val(),
     phone: $('#phone').val(),
     address: $('#address').val(),
     detail_address: $('#detail_address').val(),
      shipping_checked : $('#shipping_hidden').val(),
      payment_checked: $('#payment_hidden').val()
    });
  })
}
 });
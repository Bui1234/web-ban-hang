<?php
session_start();

require_once __DIR__ . '/../../admin/config.php';
require_once __DIR__ . '/../../admin/includes/connect.php';
require_once __DIR__ . '/../../admin/includes/database.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart']) || isset($_POST['buy_now'])) {
    header('Content-Type: application/json');

    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $code = trim($_POST['code']);
    $price = (float)$_POST['price'];
    $image = trim($_POST['image']);
    $size = trim($_POST['size']);
    $quantity = max(1, (int)$_POST['quantity']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Key kết hợp id + size
    $key = $id . '-' . $size;

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$key] = [
            'id' => $id,
            'name' => $name,
            'code' => $code,
            'price' => $price,
            'image' => $image,
            'size' => $size,
            'quantity' => $quantity
        ];
    }
     if (!empty($_POST['buy_now'])) {
        echo json_encode([
            'success' => true,
            'redirect' => '/fathershoes/index.php?management=cart'
        ]);
    } else {
        echo json_encode([
            'success' => true
        ]);
    }
    exit;
}

if (isset($_POST['increase_number'])) {
    $id = $_POST['increase_number'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    }
      header("Location: ../../index.php?management=cart");
}

if (isset($_POST['reduce_number'])) {
    $id = $_POST['reduce_number'];
    if (isset($_SESSION['cart'][$id])) {
        if ($_SESSION['cart'][$id]['quantity'] > 1) {
            $_SESSION['cart'][$id]['quantity']--;
        } else {
            unset($_SESSION['cart'][$id]); // Nếu còn 1 mà bấm giảm thì xóa luôn
        }
    }
      header("Location: ../../index.php?management=cart");
      exit;
}

if (isset($_POST['removes'])) {
    $id = $_POST['removes'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
        header("Location: ../../index.php?management=cart");
}
//USER-REGSITER
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register']))
{
    header('Content-Type: application/json');
    $fullname = trim(htmlspecialchars($_POST['fullname']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
      if (empty($fullname) || empty($email) || empty($password) || empty($confirm)) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập đầy đủ thông tin!']);
    exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         echo json_encode(['status' => 'error', 'message' => 'Email không hợp lệ!']);
    exit;
    }

    if ($password !== $confirm) {
       echo json_encode(['status' => 'error', 'message' => 'Mật khẩu nhập lại không khớp!']);
    exit;
    }

    // Kiểm tra email đã tồn tại chưa
  $check = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
  $check->bindParam(':email', $email, PDO::PARAM_STR);
  $check->execute();

   if ($check->rowCount() > 0) {
   echo json_encode(['status' => 'error', 'message' => 'Email đã được sử dụng!']);
        exit;
}
    // Mã hóa mật khẩu
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $data =
    [
        'fullname' => $fullname,
        'email' => $email,
        'passwords' => $password,
        'confirm' =>$confirm
    ];
    insert('users' , $data);
   echo json_encode([
            'success' => true,
            'redirect' => '/fathershoes/index.php?management=login'
        ]);
      exit;
}
//LOGIN 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    header('Content-Type: application/json');
    $email = trim(htmlspecialchars($_POST['email']));
    $password = $_POST['password'];
    if (empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập đầy đủ thông tin!']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Email không hợp lệ!']);
        exit;
    }
    $check = $conn->prepare("SELECT id, passwords, email FROM users WHERE email = :email LIMIT 1");
    $check->bindParam(':email', $email, PDO::PARAM_STR);
    $check->execute();
    if ($check->rowCount() == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email hoặc mật khẩu không đúng!']);
        exit;
    }
    $user = $check->fetch(PDO::FETCH_ASSOC);
if ($password !== $user['passwords']) {
    echo json_encode(['status' => 'error', 'message' => 'Email hoặc mật khẩu không đúng!']);
    exit;
}
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
       echo json_encode([
            'success' => true,
            'redirect' => '/fathershoes/index.php'
        ]);
    exit;
}

//Add infor customer 
function createOrderCode() {
    return 'FAS' . date('YmdHis') . rand(100, 999);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_buy'])) {
    header('Content-Type: application/json');
    $order_code = createOrderCode(); 

    $shipping     = $_POST['shipping_checked'] ?? 'free';
    $payment      = $_POST['payment_checked'] ?? '';
    $namecustomer = trim($_POST['customer_name']);
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);
    $detailaddress= trim($_POST['detail_address']);
    if(isset($_SESSION['user_id']))
        {
            $user_id = $_SESSION['user_id'] ;
        }
    if(isset($_SESSION['user_email']))
    {
        $email = $_SESSION['user_email'];
    }
    $shipCost = ($shipping === 'fast') ? 25000 : 0;

   if($user_id){
        $stmt = $conn->prepare("SELECT id FROM user_addresses WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $exists = $stmt->fetch();
        if($exists){
            $stmt = $conn->prepare("
                UPDATE user_addresses
                SET name=?, phone=?, address=?, detail_address=?
                WHERE user_id=?
            ");
            $stmt->execute([
                $namecustomer,
                $phone,
                $address,
                $detailaddress,
                $user_id
            ]);
        }else{
            $stmt = $conn->prepare("
                INSERT INTO user_addresses(user_id,name,phone,address,detail_address)
                VALUES(?,?,?,?,?)
            ");
            $stmt->execute([
                $user_id,
                $namecustomer,
                $phone,
                $address,
                $detailaddress
            ]);
        }
    }

    $customerData = [
        'order_code'     => $order_code,
        'name'           => $namecustomer,
        'email'          => $email,
        'phone'          => $phone,
        'address'        => $address,
        'detail_address' => $detailaddress,
    ];

    insert('infor_orders', $customerData);
    
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {

            $total = $item['price'] * $item['quantity'] + $shipCost;

            $productData = [
                'order_code'      => $order_code,
                'product_name'    => $item['name'],
                'quantity'        => $item['quantity'],
                'size'            => $item['size'],
                'price'           => $item['price'],
                'payment_method'  => $payment,
                'delivery_method' => $shipping,
                'total'           => $total
            ];

            insert('order_items', $productData);
        }
    }
    $order = [
       'user_id' => $user_id,
      'total' => $total,
      'status' => 'pending'
    ];
     insert('orders',$order);
    unset($_SESSION['cart']);
    echo json_encode([
        'success' => true,
        'redirect' => '/fathershoes/index.php?management=confirm&code=' . $order_code
    ]);
    exit;
}

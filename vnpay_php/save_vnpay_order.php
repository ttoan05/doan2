<?php

// $conn = new mysqli("localhost","root","","webbanquanao");

// $data = json_decode(file_get_contents("php://input"), true);

// $user_id = $data['user_id'];
// $buyer   = $data['buyer'];
// $phone   = $data['phone'];
// $address = $data['address'];
// $note    = $data['note'];
// $total   = $data['total'];
// $items   = $data['items'];

// $sql = "INSERT INTO orders
// (user_id,buyer,phone,address,payment,note,total,status,created_at,updated_at)
// VALUES
// ('$user_id','$buyer','$phone','$address','vnpay','$note','$total',0,NOW(),NOW())";

// $conn->query($sql);

// $order_id = $conn->insert_id;

// foreach($items as $item){

//     $product_id = $item['id'];
//     $name = $item['name'];
//     $price = $item['price'];
//     $qty = $item['quantity'];
//     $subtotal = $price * $qty;

//     $sql2 = "INSERT INTO order_items
//     (order_id,product_id,name,price,quantity,subtotal,created_at,updated_at)
//     VALUES
//     ('$order_id','$product_id','$name','$price','$qty','$subtotal',NOW(),NOW())";

//     $conn->query($sql2);
// }

// echo "success";



$conn = new mysqli("localhost","root","","webbanquanao");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Kết nối DB lỗi: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

$user_id = (int)($data['user_id'] ?? 0);
$buyer   = $conn->real_escape_string($data['buyer'] ?? '');
$phone   = $conn->real_escape_string($data['phone'] ?? '');
$address = $conn->real_escape_string($data['address'] ?? '');
$note    = $conn->real_escape_string($data['note'] ?? '');
$total   = (float)($data['total'] ?? 0);
$items   = $data['items'] ?? [];

if (empty($items)) {
    die("Không có sản phẩm");
}

// ================= TRANSACTION =================
$conn->begin_transaction();

try {

    // ================= LƯU ORDER =================
    $sql = "INSERT INTO orders
    (user_id,buyer,phone,address,payment,note,total,status,created_at,updated_at)
    VALUES
    ('$user_id','$buyer','$phone','$address','vnpay','$note','$total',0,NOW(),NOW())";

    if (!$conn->query($sql)) {
        throw new Exception("Lỗi lưu orders: " . $conn->error);
    }

    $order_id = $conn->insert_id;

    // ================= LƯU ITEM + TRỪ KHO =================
    foreach($items as $item){

        $product_id = (int)($item['id'] ?? 0);
        $mausac_id  = (int)($item['mausac_id'] ?? 0);
        $name       = $conn->real_escape_string($item['name'] ?? '');
        $price      = (float)($item['price'] ?? 0);
        $qty        = (int)($item['quantity'] ?? 1);
        $subtotal   = $price * $qty;

        if ($product_id <= 0 || $qty <= 0) {
            throw new Exception("Dữ liệu sản phẩm không hợp lệ");
        }

        // ===== 1. LƯU ORDER ITEMS =====
        $sql2 = "INSERT INTO order_items
        (order_id,product_id,mausac_id,name,price,quantity,subtotal,created_at,updated_at)
        VALUES
        ('$order_id','$product_id','$mausac_id','$name','$price','$qty','$subtotal',NOW(),NOW())";

        if (!$conn->query($sql2)) {
            throw new Exception("Lỗi lưu order_items: " . $conn->error);
        }

        // ===== 2. TRỪ TỒN KHO THEO MÀU =====
        if ($mausac_id > 0) {

            // 🔥 LOCK ROW (tránh lỗi mua cùng lúc)
            $checkSql = "SELECT so_luong FROM sanpham_mausac WHERE id = '$mausac_id' FOR UPDATE";
            $checkRes = $conn->query($checkSql);

            if (!$checkRes || $checkRes->num_rows == 0) {
                throw new Exception("Không tìm thấy màu sản phẩm ID = $mausac_id");
            }

            $row = $checkRes->fetch_assoc();
            $stock = (int)$row['so_luong'];

            // ❌ Không đủ hàng
            if ($stock < $qty) {
                throw new Exception("Sản phẩm không đủ số lượng (màu ID = $mausac_id)");
            }

            // ✅ Trừ đúng màu đã chọn
            $updateSql = "UPDATE sanpham_mausac 
                          SET so_luong = so_luong - $qty,
                              updated_at = NOW()
                          WHERE id = '$mausac_id'";

            if (!$conn->query($updateSql)) {
                throw new Exception("Lỗi cập nhật tồn kho: " . $conn->error);
            }
        }
    }

    // ================= COMMIT =================
    $conn->commit();

    echo "success";

} catch (Exception $e) {

    // ❌ rollback nếu lỗi
    $conn->rollback();

    http_response_code(500);
    echo "ERROR: " . $e->getMessage();
}
?>
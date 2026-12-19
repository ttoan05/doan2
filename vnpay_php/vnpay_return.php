<?php

require_once("./config.php");
date_default_timezone_set('Asia/Ho_Chi_Minh');

$conn = new mysqli("localhost", "root", "", "webbanquanao");
if ($conn->connect_error) {
    die("Kết nối DB lỗi: " . $conn->connect_error);
}

/*
=====================
KIỂM TRA CHỮ KÝ VNPAY
=====================
*/

$vnp_SecureHash = $_GET['vnp_SecureHash'];

$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

unset($inputData['vnp_SecureHash']);
ksort($inputData);

$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

/*
=====================
XỬ LÝ THANH TOÁN
=====================
*/

if ($secureHash == $vnp_SecureHash) {

    if ($_GET['vnp_ResponseCode'] == '00') {

        $amount = $_GET['vnp_Amount'] / 100;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán thành công</title>

    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #00c853, #64dd17);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .box {
        background: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.6s ease;
    }

    .icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #00c853;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 15px;
        animation: pop 0.5s ease;
    }

    h2 {
        color: #2e7d32;
        margin: 10px 0;
    }

    .amount {
        font-size: 18px;
    }

    .amount b {
        color: red;
        font-size: 22px;
    }

    @keyframes fadeIn {
        from {
            transform: translateY(30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes pop {
        0% {
            transform: scale(0);
        }

        100% {
            transform: scale(1);
        }
    }
    </style>
</head>

<body>

    <div class="box">
        <div class="icon">✔</div>
        <h2>Thanh toán thành công</h2>
        <p class="amount">
            Số tiền: <b><?php echo number_format($amount); ?> VND</b>
        </p>
    </div>

    <script>
    var order = JSON.parse(localStorage.getItem("pendingOrder"));

    if (order) {

        fetch("save_vnpay_order.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    user_id: order.user_id,
                    buyer: order.buyer,
                    phone: order.phone,
                    address: order.address,
                    note: order.note,
                    items: order.items,
                    total: <?php echo $amount; ?>
                })
            })
            .then(res => res.text())
            .then(data => {

                console.log(data);

                localStorage.removeItem("cart");
                localStorage.removeItem("pendingOrder");

                setTimeout(() => {
                    window.location.href = "http://localhost/webbanquanao";
                }, 2000);

            });

    }
    </script>

</body>

</html>

<?php

    } else {

        echo "
        <div style='display:flex;justify-content:center;align-items:center;height:100vh;font-family:Arial'>
            <div style='text-align:center'>
                <h2 style='color:red'>Thanh toán thất bại</h2>
                <a href='http://localhost/webbanquanao'>Quay lại</a>
            </div>
        </div>
        ";

    }

} else {

    echo "Sai chữ ký VNPAY";

}
?>
<?php

error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once("./config.php");

// Lấy dữ liệu từ URL
$vnp_TxnRef    = $_GET['order_id'] ?? time();
$vnp_OrderInfo = $_GET['order_desc'] ?? "Thanh toan don hang";
$vnp_OrderType = $_GET['order_type'] ?? "billpayment";
$vnp_Amount    = ($_GET['amount'] ?? 0) * 100;
$vnp_Locale    = $_GET['language'] ?? "vn";
$vnp_BankCode  = $_GET['bank_code'] ?? "";
$vnp_IpAddr    = $_SERVER['REMOTE_ADDR'];
$vnp_ExpireDate = $_GET['txtexpire'] ?? "";

// Billing
$vnp_Bill_Mobile    = $_POST['txt_billing_mobile'] ?? "";
$vnp_Bill_Email     = $_POST['txt_billing_email'] ?? "";
$fullName           = trim($_POST['txt_billing_fullname'] ?? "");
$vnp_Bill_FirstName = "";
$vnp_Bill_LastName  = "";

if ($fullName != '') {
    $name = explode(' ', $fullName);
    $vnp_Bill_FirstName = array_shift($name);
    $vnp_Bill_LastName  = count($name) ? array_pop($name) : $vnp_Bill_FirstName;
}

$vnp_Bill_Address = $_POST['txt_billing_addr1'] ?? "";
$vnp_Bill_City    = $_POST['txt_bill_city'] ?? "";
$vnp_Bill_Country = $_POST['txt_bill_country'] ?? "VN";
$vnp_Bill_State   = $_POST['txt_bill_state'] ?? "";

// Invoice
$vnp_Inv_Phone    = $_POST['txt_inv_mobile'] ?? "";
$vnp_Inv_Email    = $_POST['txt_inv_email'] ?? "";
$vnp_Inv_Customer = $_POST['txt_inv_customer'] ?? "";
$vnp_Inv_Address  = $_POST['txt_inv_addr1'] ?? "";
$vnp_Inv_Company  = $_POST['txt_inv_company'] ?? "";
$vnp_Inv_Taxcode  = $_POST['txt_inv_taxcode'] ?? "";
$vnp_Inv_Type     = $_POST['cbo_inv_type'] ?? "I";

// Tham số gửi sang VNPAY
$inputData = array(
    "vnp_Version"    => "2.1.0",
    "vnp_TmnCode"    => $vnp_TmnCode,
    "vnp_Amount"     => $vnp_Amount,
    "vnp_Command"    => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode"   => "VND",
    "vnp_IpAddr"     => $vnp_IpAddr,
    "vnp_Locale"     => $vnp_Locale,
    "vnp_OrderInfo"  => $vnp_OrderInfo,
    "vnp_OrderType"  => $vnp_OrderType,
    "vnp_ReturnUrl"  => $vnp_Returnurl,
    "vnp_TxnRef"     => $vnp_TxnRef,
);

// Thêm field khi có dữ liệu
if (!empty($vnp_ExpireDate))     $inputData["vnp_ExpireDate"]     = $vnp_ExpireDate;
if (!empty($vnp_BankCode))       $inputData["vnp_BankCode"]       = $vnp_BankCode;
if (!empty($vnp_Bill_Mobile))    $inputData["vnp_Bill_Mobile"]    = $vnp_Bill_Mobile;
if (!empty($vnp_Bill_Email))     $inputData["vnp_Bill_Email"]     = $vnp_Bill_Email;
if (!empty($vnp_Bill_FirstName)) $inputData["vnp_Bill_FirstName"] = $vnp_Bill_FirstName;
if (!empty($vnp_Bill_LastName))  $inputData["vnp_Bill_LastName"]  = $vnp_Bill_LastName;
if (!empty($vnp_Bill_Address))   $inputData["vnp_Bill_Address"]   = $vnp_Bill_Address;
if (!empty($vnp_Bill_City))      $inputData["vnp_Bill_City"]      = $vnp_Bill_City;
if (!empty($vnp_Bill_Country))   $inputData["vnp_Bill_Country"]   = $vnp_Bill_Country;
if (!empty($vnp_Bill_State))     $inputData["vnp_Bill_State"]     = $vnp_Bill_State;
if (!empty($vnp_Inv_Phone))      $inputData["vnp_Inv_Phone"]      = $vnp_Inv_Phone;
if (!empty($vnp_Inv_Email))      $inputData["vnp_Inv_Email"]      = $vnp_Inv_Email;
if (!empty($vnp_Inv_Customer))   $inputData["vnp_Inv_Customer"]   = $vnp_Inv_Customer;
if (!empty($vnp_Inv_Address))    $inputData["vnp_Inv_Address"]    = $vnp_Inv_Address;
if (!empty($vnp_Inv_Company))    $inputData["vnp_Inv_Company"]    = $vnp_Inv_Company;
if (!empty($vnp_Inv_Taxcode))    $inputData["vnp_Inv_Taxcode"]    = $vnp_Inv_Taxcode;
if (!empty($vnp_Inv_Type))       $inputData["vnp_Inv_Type"]       = $vnp_Inv_Type;

// Sắp xếp tham số
ksort($inputData);

$query = "";
$i = 0;
$hashdata = "";

foreach ($inputData as $key => $value) {

    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }

    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url = $vnp_Url . "?" . $query;

// Tạo secure hash
if (isset($vnp_HashSecret)) {
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
}

// Redirect sang trang thanh toán VNPAY
header('Location: ' . $vnp_Url);
exit();
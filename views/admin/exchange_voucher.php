<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    die("Access denied");
}

require_once __DIR__ . "/../../config/config.php";
require_once __DIR__ . "/../../app/models/Database.php";
require_once __DIR__ . "/../../app/models/User.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";

    $userModel = new User();
    $success = $userModel->exchangeVoucherByInfo($email, $phone);

    $message = $success
        ? "✅ Đổi thưởng thành công"
        : "❌ Không tìm thấy khách hàng hoặc không đủ điểm";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đổi thưởng</title>
<style>
.container {
    width: 400px;
    margin: 80px auto;
    border: 1px solid #ccc;
    padding: 20px;
}
</style>
</head>
<body>

<div class="container">
<h3>Đổi Voucher</h3>

<form method="post">
    Email:<br>
    <input type="email" name="email" required><br><br>

    Số điện thoại:<br>
    <input type="text" name="phone" required><br><br>

    <button type="submit">Đổi thưởng</button>
</form>

<p><?= $message ?></p>

<a href="customers.php">⬅ Quay lại</a>
</div>

</body>
</html>
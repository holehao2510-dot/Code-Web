<?php
session_start();
$conn = new mysqli("localhost", "root", "", "tiemtra");
if ($conn->connect_error) die("Lỗi kết nối!");

// Nếu chưa có giỏ hàng thì tạo
if (!isset($_SESSION['order'])) $_SESSION['order'] = [];

// Nhận dữ liệu từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenmon = $_POST['TenMon'] ?? '';
    $gia = (int)($_POST['Gia'] ?? 0);
    $size = $_POST['Size'] ?? '';
    $soluong = (int)($_POST['SoLuong'] ?? 1);
    $ghichu = $_POST['GhiChu'] ?? '';
    $toppings = $_POST['topping'] ?? [];

    // Bảng giá topping
    $giaTopping = [
        'Trân châu' => 5000,
        'Kem phô mai' => 7000,
        'Thạch trái cây' => 6000,
        'Pudding' => 8000,
        'Sữa đặc' => 3000,
    ];

    // Tính tiền topping
    $tongTopping = 0;
    foreach ($toppings as $t) {
        $tongTopping += $giaTopping[$t] ?? 0;
    }

    // Tổng giá 1 phần
    $tongGia = $gia + $tongTopping;

    // Chuẩn bị lưu vào giỏ
    $mon = [
        'mon' => $tenmon,
        'size' => $size,
        'sl' => $soluong,
        'gia' => $tongGia,
        'ghichu' => $ghichu,
        'topping' => $toppings
    ];

    // Thêm vào giỏ
    $_SESSION['order'][] = $mon;

    // Quay về trang giỏ hàng
    header("Location: giohang.php");
    exit;
}
?>

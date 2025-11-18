<?php
include("Ketnoidb.php");
$tt = new KETNOI();
$dsLoai = $tt->hienThiLoaiMonAn();

//  Lấy id bàn từ QR (vd: index.php?ban=1)
$idBan = isset($_GET['ban']) ? intval($_GET['ban']) : 0;
if ($idBan <= 0) {
    die("<h3>Không xác định được bàn! Vui lòng quét đúng mã QR.</h3>");
}

//  Lưu id bàn vào session để truyền sang các trang khác
session_start();
$_SESSION['idBan'] = $idBan;

//  (Tùy chọn) lấy tên bàn nếu cần hiển thị
$tenBan = "Bàn $idBan";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý món ăn — <?= htmlspecialchars($tenBan) ?></title>
    <link rel="stylesheet" href="stylemenu.css">
</head>
<body>
    <!-- Sidebar bên trái -->
    <nav>
        <h2>Danh mục món ăn</h2>

        <?php 
        foreach ($dsLoai as $loai): 
            $tenLoai = $loai['TenLoai'];
            switch ($tenLoai) {
                case 'Trà': $file = 'tra.php'; break;
                case 'Matcha': $file = 'matcha.php'; break;
                case 'Cà Phê': $file = 'caphe.php'; break;
                case 'Trà Sữa': $file = 'trasua.php'; break;
                case 'Sữa Dừa': $file = 'suadua.php'; break;
                case 'Bánh Tráng Trộn': $file = 'bbt.php'; break;
                case 'Bánh Tráng Cuộn': $file = 'btc.php'; break;
                case 'Trứng Cút Nướng': $file = 'tcn.php'; break;
                case 'Topping': $file = 'tp.php'; break;
                case 'Lai Rai': $file = 'lairai.php'; break;
                case 'Mồi Bén': $file = 'moiben.php'; break;
                default: $file = '#'; break;
            }
        ?>
            <a href="<?php echo $file; ?>" target="content-frame">
                <?php echo $tenLoai; ?>
            </a>
        <?php endforeach; ?>

        <!--  Thêm nút Giỏ hàng và Đơn hàng -->
        <hr>
        <a href="giohang.php" target="content-frame"> Giỏ hàng</a>
        <a href="DonHang.php" target="content-frame"> Xem đơn hàng</a>
    </nav>

    <!-- Phần nội dung bên phải -->
    <iframe name="content-frame" src="gioithieu.php"></iframe>
</body>
</html>

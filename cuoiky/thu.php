<?php
session_start();

// Giỏ hàng lưu trong session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Giả sử dữ liệu món lấy từ DB
$dsMon = [
    ['id'=>1, 'ten'=>'Trà sữa trân châu', 'gia'=>25000, 'size'=>'M:0,L:5000,XL:10000', 'topping'=>'Trân châu:5000,Thạch:4000,Pudding:7000'],
    ['id'=>2, 'ten'=>'Trà đào cam sả', 'gia'=>30000, 'size'=>'M:0,L:5000', 'topping'=>'Đào lát:6000,Hạt chia:4000']
];

// Bước 1: Nếu chọn "Chọn món" → hiển thị form chọn chi tiết
$chonMon = null;
if (isset($_GET['chon'])) {
    foreach ($dsMon as $m) {
        if ($m['id'] == $_GET['chon']) $chonMon = $m;
    }
}

// Bước 2: Nếu bấm "Thêm vào giỏ"
if (isset($_POST['themvaogio'])) {
    $id = $_POST['id'];
    $ten = $_POST['ten'];
    $gia = (int)$_POST['baseprice'];
    $size = $_POST['size'];
    $topping = isset($_POST['topping']) ? $_POST['topping'] : [];
    $sl = max(1, (int)$_POST['soluong']);
    $ghichu = trim($_POST['ghichu']);

    // Tính giá
    $tong = $gia;
    if (strpos($size, ':') !== false) {
        $parts = explode(':', $size);
        $tong += (int)$parts[1];
        $size = $parts[0];
    }

    $topArr = [];
    foreach ($topping as $t) {
        if (strpos($t, ':') !== false) {
            [$name, $price] = explode(':', $t);
            $tong += (int)$price;
            $topArr[] = $name;
        }
    }

    $_SESSION['cart'][] = [
        'id'=>$id,
        'ten'=>$ten,
        'size'=>$size,
        'topping'=>$topArr,
        'soluong'=>$sl,
        'gia'=>$tong,
        'ghichu'=>$ghichu
    ];

    echo "<p style='color:green'>✅ Đã thêm $ten vào giỏ hàng!</p>";
}

// Bước 3: Nếu bấm “Đặt hàng”
if (isset($_POST['dathang'])) {
    echo "<h2>Đơn hàng đã gửi!</h2>";
    echo "<pre>";
    print_r($_SESSION['cart']);
    echo "</pre>";
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Menu Tiệm Trà</title>
<style>
body {font-family: Arial; margin: 20px;}
.mon {border:1px solid #ccc; padding:10px; margin-bottom:10px;}
</style>
</head>
<body>

<h1>🍹 MENU TIỆM TRÀ</h1>

<?php if (!$chonMon): ?>
    <?php foreach ($dsMon as $m): ?>
        <div class="mon">
            <strong><?= htmlspecialchars($m['ten']) ?></strong><br>
            Giá gốc: <?= number_format($m['gia']) ?>đ<br>
            <a href="?chon=<?= $m['id'] ?>">Chọn món</a>
        </div>
    <?php endforeach; ?>

    <hr>
    <h2>🛒 Giỏ hàng</h2>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Chưa có món nào.</p>
    <?php else: ?>
        <form method="post">
            <table border="1" cellpadding="6">
                <tr><th>Tên món</th><th>Size</th><th>Topping</th><th>SL</th><th>Thành tiền</th><th>Ghi chú</th></tr>
                <?php
                $tong = 0;
                foreach ($_SESSION['cart'] as $c):
                    $thanhtien = $c['gia'] * $c['soluong'];
                    $tong += $thanhtien;
                ?>
                <tr>
                    <td><?= htmlspecialchars($c['ten']) ?></td>
                    <td><?= htmlspecialchars($c['size']) ?></td>
                    <td><?= htmlspecialchars(implode(', ', $c['topping'])) ?></td>
                    <td><?= $c['soluong'] ?></td>
                    <td><?= number_format($thanhtien) ?>đ</td>
                    <td><?= htmlspecialchars($c['ghichu']) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr><td colspan="4" align="right"><strong>Tổng cộng:</strong></td><td colspan="2"><strong><?= number_format($tong) ?>đ</strong></td></tr>
            </table><br>
            <button name="dathang">Đặt hàng</button>
        </form>
    <?php endif; ?>

<?php else: ?>
    <!-- Form chọn chi tiết món -->
    <h2>Chọn chi tiết cho: <?= htmlspecialchars($chonMon['ten']) ?></h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $chonMon['id'] ?>">
        <input type="hidden" name="ten" value="<?= htmlspecialchars($chonMon['ten']) ?>">
        <input type="hidden" name="baseprice" value="<?= $chonMon['gia'] ?>">

        <p><strong>Giá gốc:</strong> <?= number_format($chonMon['gia']) ?>đ</p>

        <?php
        $sizes = array_map('trim', explode(',', $chonMon['size']));
        ?>
        <p><strong>Chọn size:</strong><br>
            <?php foreach ($sizes as $s): ?>
                <label><input type="radio" name="size" value="<?= $s ?>" <?= strpos($s,'M:')===0?'checked':'' ?>> <?= str_replace(':', ' (+', $s) ?>đ)</label><br>
            <?php endforeach; ?>
        </p>

        <?php
        $tops = array_map('trim', explode(',', $chonMon['topping']));
        ?>
        <p><strong>Chọn topping:</strong><br>
            <?php foreach ($tops as $t): ?>
                <label><input type="checkbox" name="topping[]" value="<?= $t ?>"> <?= str_replace(':', ' (+', $t) ?>đ)</label><br>
            <?php endforeach; ?>
        </p>

        <p><strong>Số lượng:</strong> <input type="number" name="soluong" value="1" min="1" style="width:60px"></p>
        <p><strong>Ghi chú:</strong><br><textarea name="ghichu" rows="2" cols="40"></textarea></p>
        <p>
            <button type="submit" name="themvaogio">Thêm vào giỏ</button>
            <a href="index.php">← Quay lại menu</a>
        </p>
    </form>
<?php endif; ?>

</body>
</html>

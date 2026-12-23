<?php
require __DIR__ . '/validate.php';
date_default_timezone_set('Asia/Ho_Chi_Minh');

$duLieu = array_fill_keys(TRUONG_FORM, '');
$loi = [];
$thanhCong = false;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $duLieu = chuanHoaForm($_POST);
    $loi = kiemTraForm($duLieu);
    $thanhCong = empty($loi);
}

function thuocTinhLoi(array $loi, string $truong): string
{
    return isset($loi[$truong]) ? "aria-invalid=\"true\" aria-describedby=\"loi-$truong\"" : '';
}

function hienLoi(array $loi, string $truong): void
{
    if (isset($loi[$truong])) {
        echo '<p class="loi" id="loi-' . e($truong) . '">' . e($loi[$truong]) . '</p>';
    }
}

$nhan = [
    'ho_ten' => 'Họ và tên', 'email' => 'Email', 'phong' => 'Phòng',
    'thiet_bi' => 'Tên thiết bị', 'so_luong' => 'Số lượng',
    'ngay_phat_hien' => 'Ngày phát hiện', 'mo_ta' => 'Mô tả sự cố',
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Báo hỏng thiết bị</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 560px; margin: 40px auto; padding: 0 16px; line-height: 1.5; color: #222; }
    label { display: block; margin-top: 14px; font-weight: bold; }
    input, select, textarea { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #bbb; border-radius: 6px; font: inherit; }
    [aria-invalid="true"] { border-color: #c62828; }
    .loi { color: #c62828; margin: 4px 0 0; font-size: 14px; }
    .ok { background: #e8f5e9; border: 1px solid #81c784; border-radius: 8px; padding: 12px 16px; overflow-wrap: anywhere; }
    .mo-ta { white-space: pre-line; }
    button { margin-top: 18px; padding: 10px 20px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Báo hỏng thiết bị</h1>

<?php if ($thanhCong): ?>
  <div class="ok">
    <p><strong>Dữ liệu hợp lệ.</strong> Thông tin bạn đã gửi (chưa lưu vào CSDL):</p>
    <?php foreach ($duLieu as $truong => $giaTri): ?>
      <p><strong><?= e($nhan[$truong]) ?>:</strong>
        <span class="<?= $truong === 'mo_ta' ? 'mo-ta' : '' ?>"><?= e($giaTri) ?></span></p>
    <?php endforeach; ?>
  </div>
  <p><a href="index.php">Gửi phiếu khác</a></p>
<?php else: ?>
  <form method="post" action="index.php" novalidate>
    <label for="ho_ten">Họ và tên</label>
    <input type="text" id="ho_ten" name="ho_ten" value="<?= e($duLieu['ho_ten']) ?>" <?= thuocTinhLoi($loi, 'ho_ten') ?>>
    <?php hienLoi($loi, 'ho_ten'); ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($duLieu['email']) ?>" <?= thuocTinhLoi($loi, 'email') ?>>
    <?php hienLoi($loi, 'email'); ?>

    <label for="phong">Phòng</label>
    <select id="phong" name="phong" <?= thuocTinhLoi($loi, 'phong') ?>>
      <option value="">-- Chọn phòng --</option>
      <?php foreach (DANH_SACH_PHONG as $ma => $ten): ?>
        <option value="<?= e($ma) ?>" <?= $duLieu['phong'] === $ma ? 'selected' : '' ?>><?= e($ten) ?></option>
      <?php endforeach; ?>
    </select>
    <?php hienLoi($loi, 'phong'); ?>

    <label for="thiet_bi">Tên thiết bị</label>
    <input type="text" id="thiet_bi" name="thiet_bi" value="<?= e($duLieu['thiet_bi']) ?>" <?= thuocTinhLoi($loi, 'thiet_bi') ?>>
    <?php hienLoi($loi, 'thiet_bi'); ?>

    <label for="so_luong">Số lượng (1–50)</label>
    <input type="number" id="so_luong" name="so_luong" min="1" max="50" value="<?= e($duLieu['so_luong']) ?>" <?= thuocTinhLoi($loi, 'so_luong') ?>>
    <?php hienLoi($loi, 'so_luong'); ?>

    <label for="ngay_phat_hien">Ngày phát hiện</label>
    <input type="date" id="ngay_phat_hien" name="ngay_phat_hien" value="<?= e($duLieu['ngay_phat_hien']) ?>" <?= thuocTinhLoi($loi, 'ngay_phat_hien') ?>>
    <?php hienLoi($loi, 'ngay_phat_hien'); ?>

    <label for="mo_ta">Mô tả sự cố (10–500 ký tự)</label>
    <textarea id="mo_ta" name="mo_ta" rows="5" <?= thuocTinhLoi($loi, 'mo_ta') ?>><?= e($duLieu['mo_ta']) ?></textarea>
    <?php hienLoi($loi, 'mo_ta'); ?>

    <button type="submit">Gửi báo hỏng</button>
  </form>
<?php endif; ?>
</body>
</html>

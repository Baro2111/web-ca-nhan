<?php
$students = [
    ['name' => 'Đặng Đức Anh',  'class' => 'CNTT A', 'a11' => 8.5, 'a12' => 9.0, 'a2' => 8.0],
    ['name' => 'Đỗ Gia Bảo',  'class' => 'CNTT B', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Phạm Bùi Anh Đức',  'class' => 'CNTT B', 'a11' => 5.0, 'a12' => 6.0, 'a2' => 5.5],
    ['name' => 'Nguyễn Hà Khanh',  'class' => 'CNTT A', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 9.5],
    ['name' => 'Đới Nhật Minh',   'class' => 'CNTT B', 'a11' => 4.0, 'a12' => 5.0, 'a2' => 4.0],
];
 
function tinhDiem($a11, $a12, $a2) {
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}
 
function phanLoai($diem) {
    if ($diem >= 8)   return 'Giỏi';
    if ($diem >= 6.5) return 'Khá';
    if ($diem >= 5)   return 'Trung bình';
    return 'Không đạt';
}
 
function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
 
$input = ['name' => '', 'class' => '', 'a11' => '', 'a12' => '', 'a2' => ''];
$errors = [];
$result = null;
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($input as $key => $v) {
        $raw = $_POST[$key] ?? '';
        $input[$key] = is_string($raw) ? trim($raw) : '';
    }
 
    if ($input['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    } elseif (!preg_match('/^[\p{L}\p{M} ]{2,50}$/u', $input['name'])) {
        $errors['name'] = 'Họ tên gồm 2-50 ký tự, chỉ chứa chữ cái và khoảng trắng.';
    }
 
    if ($input['class'] === '') {
        $errors['class'] = 'Vui lòng nhập lớp.';
    }
 
    foreach (['a11' => 'A11', 'a12' => 'A12', 'a2' => 'A2'] as $key => $label) {
        $input[$key] = str_replace(',', '.', $input[$key]);
        if ($input[$key] === '') {
            $errors[$key] = "Vui lòng nhập điểm $label.";
        } elseif (!is_numeric($input[$key]) || $input[$key] < 0 || $input[$key] > 10) {
            $errors[$key] = "Điểm $label phải là số từ 0 đến 10.";
        }
    }
 
    if (!$errors) {
        $tong = tinhDiem((float)$input['a11'], (float)$input['a12'], (float)$input['a2']);
        $result = ['name' => $input['name'], 'tong' => $tong, 'loai' => phanLoai($tong)];
    }
}
 
$labels = ['name' => 'Họ tên', 'class' => 'Lớp', 'a11' => 'Điểm A11', 'a12' => 'Điểm A12', 'a2' => 'Điểm A2'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body  { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        th    { background: #e8eefc; }
        label { display: inline-block; width: 100px; }
        input { padding: 5px; }
        .error  { color: #c00; margin-left: 8px; }
        .result { border: 1px solid #2a7; background: #eefaf3; padding: 10px 15px; }
    </style>
</head>
<body>
    <h2>Yêu cầu 1: Danh sách sinh viên</h2>
    <table>
        <tr>
            <th>STT</th><th>Tên</th><th>Lớp</th><th>A11</th><th>A12</th><th>A2</th><th>Tổng kết</th><th>Phân loại</th>
        </tr>
        <?php foreach ($students as $i => $sv): ?>
            <?php $tk = tinhDiem($sv['a11'], $sv['a12'], $sv['a2']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($sv['name']) ?></td>
                <td><?= e($sv['class']) ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><?= $tk ?></td>
                <td><?= phanLoai($tk) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
 
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <form method="post" novalidate>
        <?php foreach ($labels as $key => $label): ?>
            <p>
                <label for="<?= $key ?>"><?= $label ?>:</label>
                <input type="text" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($input[$key]) ?>">
                <span class="error"><?= $errors[$key] ?? '' ?></span>
            </p>
        <?php endforeach; ?>
        <button type="submit">Tính điểm</button>
    </form>
 
    <?php if ($result): ?>
        <div class="result">
            <p><b>Tên:</b> <?= e($result['name']) ?></p>
            <p><b>Điểm tổng kết:</b> <?= $result['tong'] ?></p>
            <p><b>Phân loại:</b> <?= $result['loai'] ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
<?php
// Chuẩn hóa và kiểm tra dữ liệu phía server cho form báo hỏng thiết bị.

const DANH_SACH_PHONG = [
    'P101' => 'Phòng thực hành 101',
    'P102' => 'Phòng thực hành 102',
    'P201' => 'Phòng thực hành 201',
];

const TRUONG_FORM = ['ho_ten', 'email', 'phong', 'thiet_bi', 'so_luong', 'ngay_phat_hien', 'mo_ta'];

// Mã hóa trước khi in ra HTML (chống XSS).
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Chuẩn hóa: chỉ nhận chuỗi UTF-8, bỏ ký tự điều khiển, cắt và gộp khoảng trắng.
function chuanHoa($value, bool $nhieuDong = false): string
{
    // Người dùng có thể gửi mảng (ho_ten[]=a) hoặc byte không hợp lệ.
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[^\P{Cc}\n\t]/u', '', $value);
    $value = $nhieuDong
        ? preg_replace('/[ \t]+/u', ' ', $value)
        : preg_replace('/\s+/u', ' ', $value);

    return preg_replace('/^\s+|\s+$/u', '', $value);
}

function chuanHoaForm(array $input): array
{
    $data = [];
    foreach (TRUONG_FORM as $truong) {
        $data[$truong] = chuanHoa($input[$truong] ?? '', $truong === 'mo_ta');
    }
    $data['email'] = mb_strtolower($data['email'], 'UTF-8');

    return $data;
}

function kiemTraDoDai(string $value, int $min, int $max, string $nhan): ?string
{
    if ($value === '') {
        return "Vui lòng nhập $nhan.";
    }
    $len = mb_strlen($value, 'UTF-8');
    if ($len < $min || $len > $max) {
        return ucfirst($nhan) . " phải từ $min đến $max ký tự.";
    }

    return null;
}

// Trả về mảng lỗi dạng [tên trường => thông báo].
function kiemTraForm(array $d): array
{
    $loi = [];

    if ($msg = kiemTraDoDai($d['ho_ten'], 2, 50, 'họ và tên')) {
        $loi['ho_ten'] = $msg;
    } elseif (!preg_match("/^[\p{L}\p{M} .'-]+$/u", $d['ho_ten'])) {
        $loi['ho_ten'] = 'Họ và tên chỉ được chứa chữ cái, khoảng trắng và dấu . \' -';
    }

    if ($d['email'] === '') {
        $loi['email'] = 'Vui lòng nhập email.';
    } elseif (strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $loi['email'] = 'Email không đúng định dạng (tối đa 100 ký tự).';
    }

    if ($d['phong'] === '') {
        $loi['phong'] = 'Vui lòng chọn phòng.';
    } elseif (!array_key_exists($d['phong'], DANH_SACH_PHONG)) {
        $loi['phong'] = 'Phòng đã chọn không hợp lệ.';
    }

    if ($msg = kiemTraDoDai($d['thiet_bi'], 2, 100, 'tên thiết bị')) {
        $loi['thiet_bi'] = $msg;
    }

    $khoang = ['options' => ['min_range' => 1, 'max_range' => 50]];
    if ($d['so_luong'] === '') {
        $loi['so_luong'] = 'Vui lòng nhập số lượng.';
    } elseif (filter_var($d['so_luong'], FILTER_VALIDATE_INT, $khoang) === false) {
        $loi['so_luong'] = 'Số lượng phải là số nguyên từ 1 đến 50.';
    }

    if ($d['ngay_phat_hien'] === '') {
        $loi['ngay_phat_hien'] = 'Vui lòng chọn ngày phát hiện.';
    } else {
        $ngay = DateTime::createFromFormat('!Y-m-d', $d['ngay_phat_hien']);
        // So sánh lại chuỗi để loại ngày không tồn tại, ví dụ 2026-02-30.
        if (!$ngay || $ngay->format('Y-m-d') !== $d['ngay_phat_hien']) {
            $loi['ngay_phat_hien'] = 'Ngày không hợp lệ.';
        } elseif ($d['ngay_phat_hien'] > date('Y-m-d')) {
            $loi['ngay_phat_hien'] = 'Ngày phát hiện không được ở tương lai.';
        }
    }

    if ($msg = kiemTraDoDai($d['mo_ta'], 10, 500, 'mô tả sự cố')) {
        $loi['mo_ta'] = $msg;
    }

    return $loi;
}

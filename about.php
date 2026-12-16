<?php
$profile = [
    'name'     => 'Đỗ Gia Bảo',
    'school'   => 'Đại học Thủ đô Hà Nội (HNMU)',
    'major'    => 'Công nghệ thông tin',
    'bio'      => 'Sinh viên yêu thích phát triển web, tìm hiểu về cấu trúc dữ liệu, giải thuật và xây dựng ứng dụng thực tế.',
    'projects' => [
        [
            'title' => 'Website Giới Thiệu & Bán Hàng Thời Trang Mini',
            'role'  => 'Frontend & Giao diện người dùng',
            'desc'  => 'Thiết kế giao diện trang chủ, danh sách sản phẩm và giỏ hàng cơ bản bằng HTML, CSS và JavaScript.'
        ],
        [
            'title' => 'Ứng Dụng Quản Lý Danh Bạ & Công Việc Cá Nhân',
            'role'  => 'Lập trình viên',
            'desc'  => 'Xây dựng các chức năng thêm, sửa, xóa và tìm kiếm dữ liệu cơ bản phục vụ bài tập thực hành môn học.'
        ],
        [
            'title' => 'Hệ Thống Thực Hành Lập Trình Web (PHP & MySQL)',
            'role'  => 'Fullstack Developer',
            'desc'  => 'Tổ chức cấu trúc thư mục 9 buổi học phần và phát triển trang thông tin cá nhân trên nền tảng PHP.'
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About - <?= htmlspecialchars($profile['name']) ?></title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 780px; margin: 40px auto; padding: 0 16px; line-height: 1.6; color: #222; }
    .card { border: 1px solid #ddd; border-radius: 10px; padding: 16px 20px; margin-bottom: 16px; background: #fafafa; }
    h1, h2 { margin-top: 0; color: #111; }
  </style>
</head>
<body>
  <div class="card">
    <h1><?= htmlspecialchars($profile['name']) ?></h1>
    <p><strong>Trường:</strong> <?= htmlspecialchars($profile['school']) ?></p>
    <p><strong>Ngành:</strong> <?= htmlspecialchars($profile['major']) ?></p>
    <p><?= htmlspecialchars($profile['bio']) ?></p>
  </div>

  <h2>Các dự án đã làm</h2>
  <?php foreach ($profile['projects'] as $project): ?>
    <div class="card">
      <h3><?= htmlspecialchars($project['title']) ?></h3>
      <p><strong>Vai trò:</strong> <?= htmlspecialchars($project['role']) ?></p>
      <p><?= htmlspecialchars($project['desc']) ?></p>
    </div>
  <?php endforeach; ?>
</body>
</html>


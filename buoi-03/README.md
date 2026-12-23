# Buổi 3: Form báo hỏng thiết bị (validation phía server)

Chạy: chép repo vào `C:\xampp\htdocs\`, bật Apache, mở http://localhost/web-ca-nhan/buoi-03/

## Quy tắc kiểm tra
| Trường | Quy tắc |
|---|---|
| Họ và tên | Bắt buộc, 2–50 ký tự, chỉ chữ cái, khoảng trắng, `. ' -` |
| Email | Bắt buộc, đúng định dạng, tối đa 100 ký tự |
| Phòng | Bắt buộc, thuộc danh sách phòng |
| Tên thiết bị | Bắt buộc, 2–100 ký tự |
| Số lượng | Bắt buộc, số nguyên 1–50 |
| Ngày phát hiện | Bắt buộc, ngày có thật, không ở tương lai |
| Mô tả | Bắt buộc, 10–500 ký tự |

## Kiểm thử
| Trường hợp | Dữ liệu nhập | Kết quả mong đợi |
|---|---|---|
| Đúng | Nguyễn Văn An, an@example.com, P101, Máy chiếu, 1, hôm nay, "Máy chiếu không lên hình" | Báo hợp lệ |
| Thiếu | Để trống tất cả | Lỗi ở cả 7 trường |
| Sai định dạng | Email `abc`, số lượng `-1`, ngày tương lai | Lỗi đúng trường, giữ lại dữ liệu khác |
| HTML/JS | Mô tả `<script>alert(1)</script>` | Hiện thành chữ, không chạy script |

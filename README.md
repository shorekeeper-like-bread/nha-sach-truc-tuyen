# 📚 Nhà Sách Trực Tuyến – PHP + MySQL

Website bán sách có **phân quyền Quản trị / Khách hàng**: đặt hàng, theo dõi đơn, đánh giá, trang quản trị với doanh thu và báo cáo. Viết bằng PHP thuần (mysqli + prepared statement), chạy trên XAMPP.

> Dự án học tập. Tên cửa hàng, địa chỉ, hotline, khách hàng và đơn hàng trong dữ liệu mẫu đều là **minh họa**.

| Trang chủ | Chi tiết sách |
|---|---|
| ![Trang chủ](docs/screenshots/trang-chu.webp) | ![Chi tiết sách](docs/screenshots/chi-tiet-sach.webp) |
| **Giỏ hàng** | **Đơn hàng của tôi** |
| ![Giỏ hàng](docs/screenshots/gio-hang.webp) | ![Đơn hàng của tôi](docs/screenshots/don-hang-cua-toi.webp) |
| **Quản trị · Tổng quan** | **Quản trị · Đơn hàng** |
| ![Tổng quan quản trị](docs/screenshots/quan-tri-tong-quan.webp) | ![Quản lý đơn hàng](docs/screenshots/quan-tri-don-hang.webp) |

## Chức năng

**Khách hàng**
- Đăng ký, đăng nhập (ghi nhớ 7 ngày), đăng xuất. Tài khoản bị khóa không đăng nhập được.
- Trang chủ, danh mục, sản phẩm theo loại có phân trang, tìm kiếm và sắp xếp (mới, bán chạy, giá).
- Giỏ hàng lưu trong CSDL. Đặt hàng COD hoặc chuyển khoản, miễn phí ship từ 300.000 đ, **trừ kho trong một transaction** (`SELECT … FOR UPDATE`).
- Đơn hàng của tôi: theo dõi 4 bước, hủy đơn khi đang chờ xác nhận (tự hoàn kho).
- Thông tin cá nhân, đổi mật khẩu. Đánh giá 1–5 sao, chỉ khi đã mua và đơn đã hoàn thành.

**Quản trị (`/quantri/`)**
- Tổng quan: doanh thu, biểu đồ 6 tháng, đơn mới, sách sắp hết hàng (nhập kho nhanh).
- Đơn hàng: lọc, tìm, chuyển trạng thái đúng luồng, hủy thì hoàn kho.
- Sản phẩm: thêm, sửa, upload ảnh, ẩn/hiện, nhập kho. Không xóa được sách đã có trong đơn.
- Danh mục, loại sản phẩm, đánh giá (ẩn/hiện/xóa), báo cáo doanh thu theo khoảng ngày, top bán chạy.
- Người dùng: thêm, sửa, phân quyền, khóa/mở, đặt lại mật khẩu, xóa. Admin không tự hạ quyền, tự khóa hay tự xóa mình.

**Bảo mật**
- Mật khẩu băm bằng `password_hash`. Mọi truy vấn dùng prepared statement (chống SQL Injection).
- Mọi thao tác ghi dùng POST + CSRF token. Đầu ra được escape (chống XSS).
- Mỗi lần tải trang đều đọc lại quyền trong CSDL, nên khóa hoặc hạ quyền có hiệu lực ngay.
- Khách không xem được đơn của người khác và không vào được `/quantri/`.

## Chạy thử (XAMPP)

1. Chép thư mục dự án vào `C:\xampp\htdocs\` (ví dụ `C:\xampp\htdocs\nha-sach-truc-tuyen`).
2. Mở XAMPP Control Panel, bật **Apache** và **MySQL**.
3. Vào `http://localhost/phpmyadmin` → **Import** → chọn `sql/nhasach.sql` → **Go**. File này tạo database `nhasach_web` cùng 72 sách, 12 đơn và 5 đánh giá mẫu.
4. Mở `http://localhost/nha-sach-truc-tuyen/`. Trang quản trị nằm ở `/quantri/`.

MySQL chạy cổng 3306 hoặc 3307 đều được (web tự dò). Font và icon đã lưu sẵn trong `assets/`, không cần Internet.

**Tài khoản mẫu** (chỉ dùng trên máy của bạn, đổi mật khẩu nếu đưa lên mạng):

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | admin@nhasach.vn | admin123 |
| Khách hàng | demo@nhasach.vn | 123456 |
| Khách bị khóa (để thử chặn đăng nhập) | huy@nhasach.vn | 123456 |

## Công nghệ

PHP 8 · MySQL/MariaDB · HTML/CSS/JavaScript thuần · Font Awesome và Be Vietnam Pro (tự host).

## Tác giả

[Nguyễn Phú Đạt](https://hellu-dat-ne.vercel.app) · [GitHub](https://github.com/shorekeeper-like-bread)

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

## Cấu trúc mã nguồn và luồng xử lý

```
includes/
  init.php        # include ĐẦU mọi trang: session, kết nối CSDL, khôi phục "ghi nhớ đăng nhập", hàm tiện ích, CSRF
  dbcon.php       # class dbcon: kết nối mysqli + toàn bộ truy vấn trang khách (prepared statement), DatHang()
  quantritin.php  # class quantritin extends dbcon: truy vấn trang quản trị, checkLogin()
  header.php, footer.php, card.php, menu_tk.php
process.php       # MỘT cửa xử lý mọi form POST của trang khách
quantri/
  index.php       # khung trang quản trị: index.php?p=dashboard | donhang_ds | sanpham_ds | ...
  xuly.php        # xử lý mọi thao tác ghi của quản trị (POST + CSRF)
sql/nhasach.sql   # 8 bảng + dữ liệu mẫu
```

**1. Mọi form đi qua một cửa.** Form của trang khách gửi về `process.php`. File này kiểm tra CSRF (`hash_equals`), rồi rẽ nhánh theo tên nút: `login`, `dangky`, `themgio`, `dathang`, `huydon`, `capnhat_tk`, `doimatkhau`, `danhgia`. Xử lý xong thì chuyển trang kèm thông báo một lần (Post/Redirect/Get), nên tải lại trang không gửi trùng đơn. Trang quản trị dùng `quantri/xuly.php` theo cùng cách.

**2. Đặt hàng trong một transaction** (`dbcon::DatHang()`):
1. `BEGIN`, rồi `SELECT … FROM gio_hang JOIN san_pham … FOR UPDATE` để khóa các dòng sách trong giỏ, tránh 2 người mua cùng lúc làm âm kho.
2. Kiểm tra sách còn bán (`HienThi = 1`) và đủ tồn, rồi tính tạm tính và phí ship (30.000 đ, miễn phí từ 300.000 đ).
3. `INSERT don_hang` với mã tạm, lấy `insert_id`, rồi đặt mã đẹp `DH` + `yymmdd` + số thứ tự.
4. `INSERT chi_tiet_don_hang`, lưu lại tên và giá lúc mua, để sau này đổi giá cũng không làm sai đơn cũ.
5. `UPDATE san_pham SET SoLuongTon = SoLuongTon - n, DaBan = DaBan + n WHERE … AND SoLuongTon >= n`. Điều kiện này là lớp chặn thứ hai chống bán quá tồn kho.
6. Xóa giỏ, `COMMIT`. Bước nào lỗi thì `ROLLBACK` toàn bộ và báo lỗi cho khách.

**3. Vòng đời đơn hàng.** `0 Chờ xác nhận → 1 Đã xác nhận → 2 Đang giao → 3 Hoàn thành`, hoặc `4 Đã hủy`. Admin chỉ chuyển được theo đúng luồng. Khách chỉ hủy được khi đơn ở trạng thái 0. Hủy đơn thì hoàn kho và trừ số đã bán trong cùng một transaction.

**4. Phân quyền đọc lại từ CSDL mỗi request.** `users.VaiTro` là 0 (khách) hoặc 1 (quản trị), `users.TrangThai` là 1 (hoạt động) hoặc 0 (khóa). `checkLogin()` không tin session mà đọc lại tài khoản trong CSDL, nên admin vừa khóa hay hạ quyền ai thì người đó bị đăng xuất ngay. Đăng nhập thì `session_regenerate_id(true)` để chống chiếm phiên.

**5. Ghi nhớ đăng nhập 7 ngày.** Cookie `httponly`, `SameSite=Lax` chứa `idUser:token` (32 byte ngẫu nhiên). CSDL chỉ lưu `sha256(token)`, đổi mật khẩu thì hủy token cũ.

**6. Đánh giá.** Khách chỉ được đánh giá sách nằm trong một đơn **Hoàn thành** của chính mình. `UNIQUE(idSP, idUser)` đảm bảo mỗi người một đánh giá cho mỗi sách.

**7. Chặn lỗi thường gặp.** `h()` = `htmlspecialchars` cho mọi dữ liệu in ra (chống XSS). `safe_next()` chỉ cho chuyển hướng về file `.php` nội bộ (chống open redirect). Sách đã có trong đơn thì không xóa hẳn được, chỉ ẩn bằng cột `HienThi`.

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

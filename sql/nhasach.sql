-- ============================================================
--  CSDL: nhasach_web  -  Website Nhà sách trực tuyến (bản hoàn chỉnh)
--  Cách dùng: phpMyAdmin > Import file này (tự tạo database `nhasach_web`; CẢNH BÁO: xóa và tạo lại toàn bộ bảng).
--  8 bảng: users, danh_muc, loai_san_pham, san_pham, gio_hang, don_hang, chi_tiet_don_hang, danh_gia
--  Tài khoản mẫu:  demo@nhasach.vn / 123456 (khách)  |  admin@nhasach.vn / admin123 (quản trị)
--  Khách khác: mai@nhasach.vn, bao@nhasach.vn / 123456; huy@nhasach.vn đang BỊ KHÓA
--  Lưu ý: dữ liệu sản phẩm là DỮ LIỆU MẪU, hãy sửa theo thực tế nhóm.
-- ============================================================
CREATE DATABASE IF NOT EXISTS nhasach_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nhasach_web;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS danh_gia;
DROP TABLE IF EXISTS chi_tiet_don_hang;
DROP TABLE IF EXISTS don_hang;
DROP TABLE IF EXISTS gio_hang;
DROP TABLE IF EXISTS san_pham;
DROP TABLE IF EXISTS loai_san_pham;
DROP TABLE IF EXISTS danh_muc;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  idUser        INT AUTO_INCREMENT PRIMARY KEY,
  HoTen         VARCHAR(100) NOT NULL,
  Email         VARCHAR(150) NOT NULL UNIQUE,
  SoDienThoai   VARCHAR(15)  NOT NULL,
  Password      VARCHAR(255) NOT NULL,          -- lưu băm bằng password_hash()
  DiaChi        VARCHAR(255) NULL,              -- địa chỉ giao hàng mặc định
  VaiTro        TINYINT      NOT NULL DEFAULT 0,   -- 0 = khách hàng, 1 = quản trị viên
  TrangThai     TINYINT      NOT NULL DEFAULT 1,   -- 1 = hoạt động, 0 = bị khóa
  RememberToken VARCHAR(64)  NULL,              -- băm SHA-256 của token "Ghi nhớ đăng nhập"
  NgayTao       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE danh_muc (
  idDM      INT AUTO_INCREMENT PRIMARY KEY,
  TenDM     VARCHAR(100) NOT NULL,
  BieuTuong VARCHAR(50)  NOT NULL DEFAULT 'fa-book'
) ENGINE=InnoDB;

CREATE TABLE loai_san_pham (
  idLoai  INT AUTO_INCREMENT PRIMARY KEY,
  TenLoai VARCHAR(100) NOT NULL,
  idDM    INT NOT NULL,
  CONSTRAINT fk_loai_dm FOREIGN KEY (idDM) REFERENCES danh_muc(idDM)
) ENGINE=InnoDB;

CREATE TABLE san_pham (
  idSP         INT AUTO_INCREMENT PRIMARY KEY,
  MaHang       VARCHAR(20)  NOT NULL,
  TenSP        VARCHAR(200) NOT NULL,
  TacGia       VARCHAR(150) NULL,
  NhaXuatBan   VARCHAR(100) NULL,
  NamXB        SMALLINT     NULL,
  SoTrang      SMALLINT     NULL,
  GiaGoc       INT          NOT NULL,
  PhanTramGiam TINYINT      NOT NULL DEFAULT 0,
  SoLuongTon   INT          NOT NULL DEFAULT 0,
  DaBan        INT          NOT NULL DEFAULT 0,
  UrlHinh      VARCHAR(200) NOT NULL,
  MoTa         TEXT         NULL,
  HienThi      TINYINT      NOT NULL DEFAULT 1,  -- 1 = hiện trên website, 0 = ẩn (ngừng kinh doanh)
  idLoai       INT          NOT NULL,
  CONSTRAINT fk_sp_loai FOREIGN KEY (idLoai) REFERENCES loai_san_pham(idLoai)
) ENGINE=InnoDB;

CREATE TABLE gio_hang (
  idGH    INT AUTO_INCREMENT PRIMARY KEY,
  idUser  INT NOT NULL,
  idSP    INT NOT NULL,
  SoLuong INT NOT NULL DEFAULT 1,
  NgayThem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_gh_user_sp (idUser, idSP),
  CONSTRAINT fk_gh_user FOREIGN KEY (idUser) REFERENCES users(idUser) ON DELETE CASCADE,
  CONSTRAINT fk_gh_sp   FOREIGN KEY (idSP)   REFERENCES san_pham(idSP) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE don_hang (
  idDH         INT AUTO_INCREMENT PRIMARY KEY,
  MaDH         VARCHAR(20)  NOT NULL UNIQUE,         -- mã đơn hiển thị cho khách, ví dụ DH2611270001
  idUser       INT          NOT NULL,
  HoTenNhan    VARCHAR(100) NOT NULL,
  SoDienThoai  VARCHAR(15)  NOT NULL,
  DiaChi       VARCHAR(255) NOT NULL,
  GhiChu       VARCHAR(500) NULL,
  PhuongThucTT VARCHAR(10)  NOT NULL DEFAULT 'COD',  -- COD = tiền mặt khi nhận hàng, CK = chuyển khoản
  TamTinh      INT          NOT NULL,
  PhiVC        INT          NOT NULL DEFAULT 0,
  TongTien     INT          NOT NULL,
  TrangThai    TINYINT      NOT NULL DEFAULT 0,      -- 0 Chờ xác nhận, 1 Đã xác nhận, 2 Đang giao, 3 Hoàn thành, 4 Đã hủy
  NgayDat      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  NgayCapNhat  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_dh_user FOREIGN KEY (idUser) REFERENCES users(idUser)
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_don_hang (
  idCT    INT AUTO_INCREMENT PRIMARY KEY,
  idDH    INT          NOT NULL,
  idSP    INT          NOT NULL,
  TenSP   VARCHAR(200) NOT NULL,                     -- lưu lại tên lúc mua (sau này đổi tên sách đơn cũ vẫn đúng)
  SoLuong INT          NOT NULL,
  DonGia  INT          NOT NULL,                     -- giá bán tại thời điểm đặt
  CONSTRAINT fk_ct_dh FOREIGN KEY (idDH) REFERENCES don_hang(idDH) ON DELETE CASCADE,
  CONSTRAINT fk_ct_sp FOREIGN KEY (idSP) REFERENCES san_pham(idSP)
) ENGINE=InnoDB;

CREATE TABLE danh_gia (
  idDG    INT AUTO_INCREMENT PRIMARY KEY,
  idSP    INT          NOT NULL,
  idUser  INT          NOT NULL,
  SoSao   TINYINT      NOT NULL,                     -- 1..5
  NoiDung VARCHAR(1000) NOT NULL,
  HienThi TINYINT      NOT NULL DEFAULT 1,           -- admin có thể ẩn đánh giá không phù hợp
  NgayTao DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_dg_sp_user (idSP, idUser),           -- mỗi khách đánh giá 1 sách 1 lần
  CONSTRAINT fk_dg_sp   FOREIGN KEY (idSP)   REFERENCES san_pham(idSP) ON DELETE CASCADE,
  CONSTRAINT fk_dg_user FOREIGN KEY (idUser) REFERENCES users(idUser) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO danh_muc (idDM, TenDM, BieuTuong) VALUES
(1, 'Sách trong nước', 'fa-book'),
(2, 'Foreign books', 'fa-earth-americas'),
(3, 'Văn phòng phẩm', 'fa-pen-ruler'),
(4, 'Đồ chơi', 'fa-puzzle-piece');

INSERT INTO loai_san_pham (idLoai, TenLoai, idDM) VALUES
(1, 'Văn học', 1),
(2, 'Kinh tế', 1),
(3, 'Kỹ năng sống', 1),
(4, 'Thiếu nhi', 1),
(5, 'Fiction', 2),
(6, 'Non-fiction', 2),
(7, 'Bút - Viết', 3),
(8, 'Sổ - Tập vở', 3),
(9, 'Đồ chơi giáo dục', 4),
(10, 'Xếp hình', 4);

INSERT INTO san_pham (idSP, MaHang, TenSP, TacGia, NhaXuatBan, NamXB, SoTrang, GiaGoc, PhanTramGiam, SoLuongTon, DaBan, UrlHinh, MoTa, idLoai) VALUES
(1, 'NS100037', 'Nhà Giả Kim', 'Paulo Coelho', 'NXB Văn Học', 2020, 228, 79000, 10, 25, 424, 'images/sp/sp01.svg', 'Tác phẩm văn học của Paulo Coelho, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 228 trang.', 1),
(2, 'NS100074', 'Tôi Thấy Hoa Vàng Trên Cỏ Xanh', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 2018, 378, 125000, 20, 12, 94, 'images/sp/sp02.svg', 'Tác phẩm văn học của Nguyễn Nhật Ánh, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Trẻ, dày 378 trang.', 1),
(3, 'NS100111', 'Mắt Biếc', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 2019, 300, 110000, 25, 100, 116, 'images/sp/sp03.svg', 'Tác phẩm văn học của Nguyễn Nhật Ánh, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Trẻ, dày 300 trang.', 1),
(4, 'NS100148', 'Cho Tôi Xin Một Vé Đi Tuổi Thơ', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 2018, 208, 80000, 10, 100, 79, 'images/sp/sp04.svg', 'Tác phẩm văn học của Nguyễn Nhật Ánh, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Trẻ, dày 208 trang.', 1),
(5, 'NS100185', 'Số Đỏ', 'Vũ Trọng Phụng', 'NXB Văn Học', 2017, 336, 95000, 15, 25, 58, 'images/sp/sp05.svg', 'Tác phẩm văn học của Vũ Trọng Phụng, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 336 trang.', 1),
(6, 'NS100222', 'Tắt Đèn', 'Ngô Tất Tố', 'NXB Văn Học', 2016, 208, 48000, 0, 60, 448, 'images/sp/sp06.svg', 'Tác phẩm văn học của Ngô Tất Tố, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 208 trang.', 1),
(7, 'NS100259', 'Chí Phèo', 'Nam Cao', 'NXB Văn Học', 2016, 160, 42000, 0, 25, 112, 'images/sp/sp07.svg', 'Tác phẩm văn học của Nam Cao, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 160 trang.', 1),
(8, 'NS100296', 'Lão Hạc', 'Nam Cao', 'NXB Văn Học', 2016, 152, 40000, 15, 60, 80, 'images/sp/sp08.svg', 'Tác phẩm văn học của Nam Cao, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 152 trang.', 1),
(9, 'NS100333', 'Vợ Nhặt', 'Kim Lân', 'NXB Văn Học', 2017, 144, 45000, 25, 100, 146, 'images/sp/sp09.svg', 'Tác phẩm văn học của Kim Lân, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 144 trang.', 1),
(10, 'NS100370', 'Truyện Kiều', 'Nguyễn Du', 'NXB Văn Học', 2015, 256, 68000, 10, 100, 83, 'images/sp/sp10.svg', 'Tác phẩm văn học của Nguyễn Du, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 256 trang.', 1),
(11, 'NS100407', 'Nỗi Buồn Chiến Tranh', 'Bảo Ninh', 'NXB Trẻ', 2016, 320, 98000, 15, 100, 426, 'images/sp/sp11.svg', 'Tác phẩm văn học của Bảo Ninh, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Trẻ, dày 320 trang.', 1),
(12, 'NS100444', 'Cánh Đồng Bất Tận', 'Nguyễn Ngọc Tư', 'NXB Trẻ', 2017, 200, 72000, 0, 25, 67, 'images/sp/sp12.svg', 'Tác phẩm văn học của Nguyễn Ngọc Tư, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Trẻ, dày 200 trang.', 1),
(13, 'NS100481', 'Người Lái Đò Sông Đà', 'Nguyễn Tuân', 'NXB Văn Học', 2015, 120, 38000, 15, 25, 316, 'images/sp/sp13.svg', 'Tác phẩm văn học của Nguyễn Tuân, được nhiều thế hệ độc giả yêu thích. Ấn bản của NXB Văn Học, dày 120 trang.', 1),
(14, 'NS100518', 'Cha Giàu Cha Nghèo', 'Robert T. Kiyosaki', 'NXB Trẻ', 2021, 352, 120000, 10, 25, 573, 'images/sp/sp14.svg', 'Cuốn sách kinh tế - quản trị của Robert T. Kiyosaki, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Trẻ, dày 352 trang.', 2),
(15, 'NS100555', 'Nghĩ Giàu Làm Giàu', 'Napoleon Hill', 'NXB Lao Động', 2020, 320, 98000, 0, 100, 335, 'images/sp/sp15.svg', 'Cuốn sách kinh tế - quản trị của Napoleon Hill, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Lao Động, dày 320 trang.', 2),
(16, 'NS100592', 'Khởi Nghiệp Tinh Gọn', 'Eric Ries', 'NXB Thế Giới', 2019, 368, 139000, 15, 25, 125, 'images/sp/sp16.svg', 'Cuốn sách kinh tế - quản trị của Eric Ries, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Thế Giới, dày 368 trang.', 2),
(17, 'NS100629', 'Từ Tốt Đến Vĩ Đại', 'Jim Collins', 'NXB Trẻ', 2019, 416, 169000, 15, 60, 674, 'images/sp/sp17.svg', 'Cuốn sách kinh tế - quản trị của Jim Collins, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Trẻ, dày 416 trang.', 2),
(18, 'NS100666', 'Nhà Đầu Tư Thông Minh', 'Benjamin Graham', 'NXB Thế Giới', 2020, 640, 219000, 10, 40, 119, 'images/sp/sp18.svg', 'Cuốn sách kinh tế - quản trị của Benjamin Graham, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Thế Giới, dày 640 trang.', 2),
(19, 'NS100703', 'Dạy Con Làm Giàu', 'Robert T. Kiyosaki', 'NXB Trẻ', 2019, 288, 89000, 15, 12, 597, 'images/sp/sp19.svg', 'Cuốn sách kinh tế - quản trị của Robert T. Kiyosaki, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Trẻ, dày 288 trang.', 2),
(20, 'NS100740', 'Marketing Căn Bản', 'Philip Kotler', 'NXB Lao Động', 2018, 480, 185000, 0, 100, 230, 'images/sp/sp20.svg', 'Cuốn sách kinh tế - quản trị của Philip Kotler, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Lao Động, dày 480 trang.', 2),
(21, 'NS100777', 'Chiến Tranh Tiền Tệ', 'Song Hongbing', 'NXB Lao Động', 2017, 408, 129000, 10, 100, 457, 'images/sp/sp21.svg', 'Cuốn sách kinh tế - quản trị của Song Hongbing, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Lao Động, dày 408 trang.', 2),
(22, 'NS100814', 'Từ 0 Đến 1', 'Peter Thiel', 'NXB Trẻ', 2018, 240, 99000, 25, 40, 496, 'images/sp/sp22.svg', 'Cuốn sách kinh tế - quản trị của Peter Thiel, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Trẻ, dày 240 trang.', 2),
(23, 'NS100851', 'Tuần Làm Việc 4 Giờ', 'Timothy Ferriss', 'NXB Thế Giới', 2019, 472, 149000, 15, 60, 390, 'images/sp/sp23.svg', 'Cuốn sách kinh tế - quản trị của Timothy Ferriss, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Thế Giới, dày 472 trang.', 2),
(24, 'NS100888', 'Người Giàu Có Nhất Thành Babylon', 'George S. Clason', 'NXB Lao Động', 2020, 216, 69000, 10, 25, 833, 'images/sp/sp24.svg', 'Cuốn sách kinh tế - quản trị của George S. Clason, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Lao Động, dày 216 trang.', 2),
(25, 'NS100925', 'Sapiens - Lược Sử Loài Người', 'Yuval Noah Harari', 'NXB Thế Giới', 2022, 560, 299000, 10, 25, 103, 'images/sp/sp25.svg', 'Cuốn sách kinh tế - quản trị của Yuval Noah Harari, cung cấp góc nhìn thực tế để ra quyết định tài chính và kinh doanh. Ấn bản của NXB Thế Giới, dày 560 trang.', 2),
(26, 'NS100962', 'Đắc Nhân Tâm', 'Dale Carnegie', 'NXB Tổng Hợp TP.HCM', 2021, 320, 86000, 15, 40, 557, 'images/sp/sp26.svg', 'Sách kỹ năng sống của Dale Carnegie, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Tổng Hợp TP.HCM, dày 320 trang.', 3),
(27, 'NS100999', 'Tuổi Trẻ Đáng Giá Bao Nhiêu', 'Rosie Nguyễn', 'NXB Hội Nhà Văn', 2018, 285, 80000, 10, 40, 766, 'images/sp/sp27.svg', 'Sách kỹ năng sống của Rosie Nguyễn, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Hội Nhà Văn, dày 285 trang.', 3),
(28, 'NS101036', 'Đời Ngắn Đừng Ngủ Dài', 'Robin Sharma', 'NXB Trẻ', 2019, 276, 76000, 10, 40, 643, 'images/sp/sp28.svg', 'Sách kỹ năng sống của Robin Sharma, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Trẻ, dày 276 trang.', 3),
(29, 'NS101073', 'Sức Mạnh Của Thói Quen', 'Charles Duhigg', 'NXB Thế Giới', 2018, 404, 119000, 0, 12, 544, 'images/sp/sp29.svg', 'Sách kỹ năng sống của Charles Duhigg, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Thế Giới, dày 404 trang.', 3),
(30, 'NS101110', 'Thói Quen Nguyên Tử', 'James Clear', 'NXB Thế Giới', 2020, 336, 139000, 10, 25, 795, 'images/sp/sp30.svg', 'Sách kỹ năng sống của James Clear, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Thế Giới, dày 336 trang.', 3),
(31, 'NS101147', '7 Thói Quen Hiệu Quả', 'Stephen R. Covey', 'NXB Tổng Hợp TP.HCM', 2019, 464, 155000, 10, 25, 520, 'images/sp/sp31.svg', 'Sách kỹ năng sống của Stephen R. Covey, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Tổng Hợp TP.HCM, dày 464 trang.', 3),
(32, 'NS101184', 'Quẳng Gánh Lo Đi Và Vui Sống', 'Dale Carnegie', 'NXB Tổng Hợp TP.HCM', 2020, 380, 98000, 10, 12, 704, 'images/sp/sp32.svg', 'Sách kỹ năng sống của Dale Carnegie, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Tổng Hợp TP.HCM, dày 380 trang.', 3),
(33, 'NS101221', 'Nghệ Thuật Tinh Tế Của Việc Đếch Quan Tâm', 'Mark Manson', 'NXB Lao Động', 2019, 224, 99000, 0, 100, 606, 'images/sp/sp33.svg', 'Sách kỹ năng sống của Mark Manson, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Lao Động, dày 224 trang.', 3),
(34, 'NS101258', 'Dám Bị Ghét', 'Kishimi Ichiro, Koga Fumitake', 'NXB Lao Động', 2019, 336, 109000, 25, 25, 368, 'images/sp/sp34.svg', 'Sách kỹ năng sống của Kishimi Ichiro, Koga Fumitake, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Lao Động, dày 336 trang.', 3),
(35, 'NS101295', 'Đừng Bao Giờ Đi Ăn Một Mình', 'Keith Ferrazzi', 'NXB Lao Động', 2018, 408, 119000, 20, 40, 628, 'images/sp/sp35.svg', 'Sách kỹ năng sống của Keith Ferrazzi, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Lao Động, dày 408 trang.', 3),
(36, 'NS101332', 'Khéo Ăn Nói Sẽ Có Được Thiên Hạ', 'Trác Nhã', 'NXB Văn Học', 2017, 320, 88000, 10, 100, 836, 'images/sp/sp36.svg', 'Sách kỹ năng sống của Trác Nhã, giúp bạn rèn luyện tư duy, thói quen và cách giao tiếp tốt hơn mỗi ngày. Ấn bản của NXB Văn Học, dày 320 trang.', 3),
(37, 'NS101369', 'Dế Mèn Phiêu Lưu Ký', 'Tô Hoài', 'NXB Kim Đồng', 2020, 164, 65000, 10, 12, 880, 'images/sp/sp37.svg', 'Sách dành cho thiếu nhi của Tô Hoài, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Kim Đồng, dày 164 trang.', 4),
(38, 'NS101406', 'Hoàng Tử Bé', 'Antoine de Saint-Exupéry', 'NXB Hội Nhà Văn', 2019, 120, 58000, 0, 40, 505, 'images/sp/sp38.svg', 'Sách dành cho thiếu nhi của Antoine de Saint-Exupéry, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Hội Nhà Văn, dày 120 trang.', 4),
(39, 'NS101443', 'Doraemon - Tập 1', 'Fujiko F. Fujio', 'NXB Kim Đồng', 2021, 192, 22000, 0, 12, 82, 'images/sp/sp39.svg', 'Sách dành cho thiếu nhi của Fujiko F. Fujio, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Kim Đồng, dày 192 trang.', 4),
(40, 'NS101480', 'Truyện Cổ Andersen', 'H. C. Andersen', 'NXB Kim Đồng', 2018, 260, 85000, 20, 40, 682, 'images/sp/sp40.svg', 'Sách dành cho thiếu nhi của H. C. Andersen, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Kim Đồng, dày 260 trang.', 4),
(41, 'NS101517', 'Những Cuộc Phiêu Lưu Của Tom Sawyer', 'Mark Twain', 'NXB Văn Học', 2017, 340, 92000, 15, 60, 311, 'images/sp/sp41.svg', 'Sách dành cho thiếu nhi của Mark Twain, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Văn Học, dày 340 trang.', 4),
(42, 'NS101554', 'Totto-chan Bên Cửa Sổ', 'Tetsuko Kuroyanagi', 'NXB Hội Nhà Văn', 2019, 272, 81000, 20, 60, 704, 'images/sp/sp42.svg', 'Sách dành cho thiếu nhi của Tetsuko Kuroyanagi, nội dung gần gũi, giàu tính giáo dục. Ấn bản của NXB Hội Nhà Văn, dày 272 trang.', 4),
(43, 'NS101591', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Penguin Classics', 2019, 208, 165000, 10, 12, 492, 'images/sp/sp43.svg', 'Tác phẩm kinh điển tiếng Anh của F. Scott Fitzgerald, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Penguin Classics, dày 208 trang.', 5),
(44, 'NS101628', '1984', 'George Orwell', 'Penguin Classics', 2018, 336, 175000, 10, 25, 645, 'images/sp/sp44.svg', 'Tác phẩm kinh điển tiếng Anh của George Orwell, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Penguin Classics, dày 336 trang.', 5),
(45, 'NS101665', 'To Kill a Mockingbird', 'Harper Lee', 'Harper Perennial', 2020, 376, 189000, 0, 60, 80, 'images/sp/sp45.svg', 'Tác phẩm kinh điển tiếng Anh của Harper Lee, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Harper Perennial, dày 376 trang.', 5),
(46, 'NS101702', 'Pride and Prejudice', 'Jane Austen', 'Penguin Classics', 2019, 432, 155000, 10, 40, 152, 'images/sp/sp46.svg', 'Tác phẩm kinh điển tiếng Anh của Jane Austen, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Penguin Classics, dày 432 trang.', 5),
(47, 'NS101739', 'The Catcher in the Rye', 'J. D. Salinger', 'Little, Brown', 2018, 277, 179000, 20, 25, 427, 'images/sp/sp47.svg', 'Tác phẩm kinh điển tiếng Anh của J. D. Salinger, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Little, Brown, dày 277 trang.', 5),
(48, 'NS101776', 'Animal Farm', 'George Orwell', 'Penguin Classics', 2018, 144, 129000, 10, 60, 102, 'images/sp/sp48.svg', 'Tác phẩm kinh điển tiếng Anh của George Orwell, phù hợp luyện đọc và mở rộng vốn từ. Ấn bản của Penguin Classics, dày 144 trang.', 5),
(49, 'NS101813', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2013, 512, 450000, 10, 60, 431, 'images/sp/sp49.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của Daniel Kahneman, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Farrar, Straus and Giroux, dày 512 trang.', 6),
(50, 'NS101850', 'Atomic Habits', 'James Clear', 'Avery', 2018, 320, 299000, 15, 40, 160, 'images/sp/sp50.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của James Clear, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Avery, dày 320 trang.', 6),
(51, 'NS101887', 'Educated', 'Tara Westover', 'Random House', 2018, 352, 259000, 25, 40, 583, 'images/sp/sp51.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của Tara Westover, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Random House, dày 352 trang.', 6),
(52, 'NS101924', 'The Psychology of Money', 'Morgan Housel', 'Harriman House', 2020, 256, 239000, 10, 60, 387, 'images/sp/sp52.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của Morgan Housel, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Harriman House, dày 256 trang.', 6),
(53, 'NS101961', 'Deep Work', 'Cal Newport', 'Grand Central', 2016, 304, 279000, 20, 60, 256, 'images/sp/sp53.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của Cal Newport, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Grand Central, dày 304 trang.', 6),
(54, 'NS101998', 'Man\'s Search for Meaning', 'Viktor E. Frankl', 'Beacon Press', 2006, 184, 189000, 10, 12, 200, 'images/sp/sp54.svg', 'Sách tiếng Anh thuộc thể loại phi hư cấu của Viktor E. Frankl, nhiều ý tưởng đáng suy ngẫm. Ấn bản của Beacon Press, dày 184 trang.', 6),
(55, 'NS102035', 'Bút bi Thiên Long TL-027 (hộp 20 cây)', NULL, 'Thiên Long', NULL, NULL, 68000, 10, 25, 694, 'images/sp/sp55.svg', 'Dụng cụ viết chính hãng, nét viết êm, bền và phù hợp học sinh, sinh viên, nhân viên văn phòng.', 7),
(56, 'NS102072', 'Bút gel Thiên Long GEL-08 (hộp 12 cây)', NULL, 'Thiên Long', NULL, NULL, 96000, 10, 12, 516, 'images/sp/sp56.svg', 'Dụng cụ viết chính hãng, nét viết êm, bền và phù hợp học sinh, sinh viên, nhân viên văn phòng.', 7),
(57, 'NS102109', 'Bút chì gỗ 2B Staedtler (hộp 12 cây)', NULL, 'Staedtler', NULL, NULL, 85000, 25, 100, 206, 'images/sp/sp57.svg', 'Dụng cụ viết chính hãng, nét viết êm, bền và phù hợp học sinh, sinh viên, nhân viên văn phòng.', 7),
(58, 'NS102146', 'Bút dạ quang Stabilo Boss (bộ 4 màu)', NULL, 'Stabilo', NULL, NULL, 115000, 10, 40, 24, 'images/sp/sp58.svg', 'Dụng cụ viết chính hãng, nét viết êm, bền và phù hợp học sinh, sinh viên, nhân viên văn phòng.', 7),
(59, 'NS102183', 'Bút lông bảng Thiên Long WB-03 (hộp 10 cây)', NULL, 'Thiên Long', NULL, NULL, 120000, 10, 60, 567, 'images/sp/sp59.svg', 'Dụng cụ viết chính hãng, nét viết êm, bền và phù hợp học sinh, sinh viên, nhân viên văn phòng.', 7),
(60, 'NS102220', 'Sổ tay bìa da A5', NULL, 'Hồng Hà', NULL, 200, 89000, 10, 100, 599, 'images/sp/sp60.svg', 'Sản phẩm giấy - tập vở chất lượng tốt, dùng cho ghi chép học tập và công việc hằng ngày.', 8),
(61, 'NS102257', 'Tập sinh viên Campus 200 trang (lốc 5 quyển)', NULL, 'Campus', NULL, 200, 110000, 10, 25, 727, 'images/sp/sp61.svg', 'Sản phẩm giấy - tập vở chất lượng tốt, dùng cho ghi chép học tập và công việc hằng ngày.', 8),
(62, 'NS102294', 'Sổ lò xo A4 kẻ ngang', NULL, 'Hồng Hà', NULL, 160, 54000, 25, 100, 652, 'images/sp/sp62.svg', 'Sản phẩm giấy - tập vở chất lượng tốt, dùng cho ghi chép học tập và công việc hằng ngày.', 8),
(63, 'NS102331', 'Giấy note 3x3 (bộ 5 màu)', NULL, 'Pronoti', NULL, NULL, 35000, 20, 12, 487, 'images/sp/sp63.svg', 'Sản phẩm giấy - tập vở chất lượng tốt, dùng cho ghi chép học tập và công việc hằng ngày.', 8),
(64, 'NS102368', 'Sổ planner 2027', NULL, 'Kokuyo', NULL, 180, 139000, 25, 100, 421, 'images/sp/sp64.svg', 'Sản phẩm giấy - tập vở chất lượng tốt, dùng cho ghi chép học tập và công việc hằng ngày.', 8),
(65, 'NS102405', 'Bộ ghép chữ cái tiếng Việt bằng gỗ', NULL, 'Winwintoys', NULL, NULL, 129000, 10, 60, 423, 'images/sp/sp65.svg', 'Đồ chơi giáo dục an toàn, giúp trẻ phát triển tư duy, trí nhớ và khả năng quan sát.', 9),
(66, 'NS102442', 'Bảng vẽ ma thuật mini', NULL, 'Toyshouse', NULL, NULL, 79000, 0, 60, 669, 'images/sp/sp66.svg', 'Đồ chơi giáo dục an toàn, giúp trẻ phát triển tư duy, trí nhớ và khả năng quan sát.', 9),
(67, 'NS102479', 'Bộ khối gỗ nhận biết hình học', NULL, 'Winwintoys', NULL, NULL, 159000, 10, 12, 215, 'images/sp/sp67.svg', 'Đồ chơi giáo dục an toàn, giúp trẻ phát triển tư duy, trí nhớ và khả năng quan sát.', 9),
(68, 'NS102516', 'Rubik 3x3 tốc độ', NULL, 'MoYu', NULL, NULL, 95000, 0, 12, 471, 'images/sp/sp68.svg', 'Đồ chơi giáo dục an toàn, giúp trẻ phát triển tư duy, trí nhớ và khả năng quan sát.', 9),
(69, 'NS102553', 'Bộ xếp hình thành phố 500 chi tiết', NULL, 'Bela', NULL, NULL, 320000, 10, 12, 368, 'images/sp/sp69.svg', 'Bộ xếp hình giúp trẻ rèn luyện sự khéo léo, trí tưởng tượng và tính kiên nhẫn.', 10),
(70, 'NS102590', 'Bộ xếp hình xe cứu hỏa 200 chi tiết', NULL, 'Bela', NULL, NULL, 189000, 15, 12, 124, 'images/sp/sp70.svg', 'Bộ xếp hình giúp trẻ rèn luyện sự khéo léo, trí tưởng tượng và tính kiên nhẫn.', 10),
(71, 'NS102627', 'Xếp hình robot biến hình 150 chi tiết', NULL, 'Bela', NULL, NULL, 149000, 0, 100, 174, 'images/sp/sp71.svg', 'Bộ xếp hình giúp trẻ rèn luyện sự khéo léo, trí tưởng tượng và tính kiên nhẫn.', 10),
(72, 'NS102664', 'Puzzle 1000 mảnh phong cảnh', NULL, 'Tomy', NULL, NULL, 175000, 15, 12, 392, 'images/sp/sp72.svg', 'Bộ xếp hình giúp trẻ rèn luyện sự khéo léo, trí tưởng tượng và tính kiên nhẫn.', 10);

-- Tài khoản mẫu (mật khẩu 123456)
INSERT INTO users (HoTen, Email, SoDienThoai, Password, VaiTro) VALUES
('Lê Văn Tèo', 'demo@nhasach.vn', '0901234567', '$2y$12$UpfXhIx0hJE6EbjkxgezR.qyL1BSJhGRzNxtmF0EsIQvAFAjy2mQi', 0),
('Quản trị viên', 'admin@nhasach.vn', '0900000000', '$2y$12$puF/be94EV9XK/iIFTWreecN8II/yO000B2qdYc.p1k4LCwHdZ3wO', 1);   -- admin@nhasach.vn / admin123 (đổi mật khẩu khi dùng thật)

-- Thêm khách hàng mẫu (mật khẩu đều là 123456)
INSERT INTO users (HoTen, Email, SoDienThoai, Password, DiaChi, VaiTro, TrangThai, NgayTao) VALUES
('Nguyễn Thị Mai', 'mai@nhasach.vn', '0912345678', '$2y$12$UpfXhIx0hJE6EbjkxgezR.qyL1BSJhGRzNxtmF0EsIQvAFAjy2mQi', '12 Nguyễn Trãi, Q.5, TP.HCM', 0, 1, '2026-06-02 09:15:00'),
('Trần Quốc Bảo', 'bao@nhasach.vn', '0987654321', '$2y$12$UpfXhIx0hJE6EbjkxgezR.qyL1BSJhGRzNxtmF0EsIQvAFAjy2mQi', '45 Hai Bà Trưng, Q.1, TP.HCM', 0, 1, '2026-07-10 14:20:00'),
('Phạm Gia Huy', 'huy@nhasach.vn', '0938111222', '$2y$12$UpfXhIx0hJE6EbjkxgezR.qyL1BSJhGRzNxtmF0EsIQvAFAjy2mQi', '8 Lê Văn Sỹ, Q.3, TP.HCM', 0, 0, '2026-08-21 19:40:00');
UPDATE users SET DiaChi = '60 Lê Lợi, Q.1, TP.HCM' WHERE Email = 'demo@nhasach.vn';

-- Đơn hàng mẫu (để trang quản trị có số liệu doanh thu). Miễn phí vận chuyển cho đơn từ 300.000 đ
INSERT INTO don_hang (idDH, MaDH, idUser, HoTenNhan, SoDienThoai, DiaChi, GhiChu, PhuongThucTT, TamTinh, PhiVC, TongTien, TrangThai, NgayDat, NgayCapNhat) VALUES
(1, 'DH2606150001', 3, 'Nguyễn Thị Mai', '0912345678', '12 Nguyễn Trãi, Q.5, TP.HCM', NULL, 'COD', 217300, 30000, 247300, 3, '2026-06-15 10:20:00', '2026-06-15 10:20:00'),
(2, 'DH2607030002', 1, 'Lê Văn Tèo', '0901234567', '60 Lê Lợi, Q.1, TP.HCM', NULL, 'CK', 233100, 30000, 263100, 3, '2026-07-03 20:05:00', '2026-07-03 20:05:00'),
(3, 'DH2607220003', 4, 'Trần Quốc Bảo', '0987654321', '45 Hai Bà Trưng, Q.1, TP.HCM', NULL, 'COD', 212000, 30000, 242000, 3, '2026-07-22 08:45:00', '2026-07-22 08:45:00'),
(4, 'DH2608090004', 3, 'Nguyễn Thị Mai', '0912345678', '12 Nguyễn Trãi, Q.5, TP.HCM', NULL, 'COD', 269100, 30000, 299100, 3, '2026-08-09 16:30:00', '2026-08-09 16:30:00'),
(5, 'DH2608280005', 1, 'Lê Văn Tèo', '0901234567', '60 Lê Lợi, Q.1, TP.HCM', NULL, 'COD', 157500, 30000, 187500, 4, '2026-08-28 11:10:00', '2026-08-28 11:10:00'),
(6, 'DH2609120006', 4, 'Trần Quốc Bảo', '0987654321', '45 Hai Bà Trưng, Q.1, TP.HCM', NULL, 'CK', 391150, 0, 391150, 3, '2026-09-12 21:00:00', '2026-09-12 21:00:00'),
(7, 'DH2610050007', 1, 'Lê Văn Tèo', '0901234567', '60 Lê Lợi, Q.1, TP.HCM', NULL, 'COD', 254500, 30000, 284500, 3, '2026-10-05 09:30:00', '2026-10-05 09:30:00'),
(8, 'DH2610200008', 3, 'Nguyễn Thị Mai', '0912345678', '12 Nguyễn Trãi, Q.5, TP.HCM', NULL, 'CK', 469250, 0, 469250, 3, '2026-10-20 13:45:00', '2026-10-20 13:45:00'),
(9, 'DH2611080009', 4, 'Trần Quốc Bảo', '0987654321', '45 Hai Bà Trưng, Q.1, TP.HCM', NULL, 'COD', 201600, 30000, 231600, 3, '2026-11-08 18:15:00', '2026-11-08 18:15:00'),
(10, 'DH2611200010', 1, 'Lê Văn Tèo', '0901234567', '60 Lê Lợi, Q.1, TP.HCM', NULL, 'COD', 139500, 30000, 169500, 2, '2026-11-20 15:00:00', '2026-11-20 15:00:00'),
(11, 'DH2611250011', 3, 'Nguyễn Thị Mai', '0912345678', '12 Nguyễn Trãi, Q.5, TP.HCM', NULL, 'CK', 288000, 30000, 318000, 1, '2026-11-25 10:40:00', '2026-11-25 10:40:00'),
(12, 'DH2611260012', 4, 'Trần Quốc Bảo', '0987654321', '45 Hai Bà Trưng, Q.1, TP.HCM', NULL, 'COD', 194000, 30000, 224000, 0, '2026-11-26 19:25:00', '2026-11-26 19:25:00');

INSERT INTO chi_tiet_don_hang (idDH, idSP, TenSP, SoLuong, DonGia) VALUES
(1, 1, 'Nhà Giả Kim', 1, 71100),
(1, 26, 'Đắc Nhân Tâm', 2, 73100),
(2, 30, 'Thói Quen Nguyên Tử', 1, 125100),
(2, 14, 'Cha Giàu Cha Nghèo', 1, 108000),
(3, 37, 'Dế Mèn Phiêu Lưu Ký', 2, 58500),
(3, 68, 'Rubik 3x3 tốc độ', 1, 95000),
(4, 25, 'Sapiens - Lược Sử Loài Người', 1, 269100),
(5, 44, '1984', 1, 157500),
(6, 17, 'Từ Tốt Đến Vĩ Đại', 1, 143650),
(6, 22, 'Từ 0 Đến 1', 2, 74250),
(6, 61, 'Tập sinh viên Campus 200 trang (lốc 5 quyển)', 1, 99000),
(7, 2, 'Tôi Thấy Hoa Vàng Trên Cỏ Xanh', 1, 100000),
(7, 3, 'Mắt Biếc', 1, 82500),
(7, 4, 'Cho Tôi Xin Một Vé Đi Tuổi Thơ', 1, 72000),
(8, 50, 'Atomic Habits', 1, 254150),
(8, 52, 'The Psychology of Money', 1, 215100),
(9, 27, 'Tuổi Trẻ Đáng Giá Bao Nhiêu', 1, 72000),
(9, 28, 'Đời Ngắn Đừng Ngủ Dài', 1, 68400),
(9, 55, 'Bút bi Thiên Long TL-027 (hộp 20 cây)', 1, 61200),
(10, 31, '7 Thói Quen Hiệu Quả', 1, 139500),
(11, 69, 'Bộ xếp hình thành phố 500 chi tiết', 1, 288000),
(12, 40, 'Truyện Cổ Andersen', 2, 68000),
(12, 38, 'Hoàng Tử Bé', 1, 58000);

-- Đánh giá mẫu (chỉ khách đã mua và đơn đã Hoàn thành)
INSERT INTO danh_gia (idSP, idUser, SoSao, NoiDung, HienThi, NgayTao) VALUES
(1, 3, 5, 'Sách hay, giấy đẹp, giao hàng nhanh. Rất đáng đọc!', 1, '2026-06-20 08:00:00'),
(26, 3, 4, 'Nội dung bổ ích, bìa hơi móp một chút.', 1, '2026-06-20 08:05:00'),
(30, 1, 5, 'Cuốn sách thay đổi thói quen của mình. Đóng gói cẩn thận.', 1, '2026-07-08 21:00:00'),
(37, 4, 5, 'Mua cho con, bé rất thích.', 1, '2026-07-26 10:00:00'),
(17, 4, 3, 'Sách ổn nhưng giao hơi lâu.', 1, '2026-09-18 09:00:00');

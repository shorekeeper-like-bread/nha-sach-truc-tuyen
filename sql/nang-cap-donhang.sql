-- ============================================================
--  NÂNG CẤP CSDL CŨ lên bản hoàn chỉnh MÀ KHÔNG MẤT DỮ LIỆU
--  Chỉ dùng khi bạn ĐÃ import nhasach.sql bản cũ và đã nhập thêm dữ liệu muốn giữ lại.
--  Nếu không cần giữ dữ liệu: import lại nhasach.sql là đủ (KHÔNG cần chạy file này).
--  Yêu cầu: MariaDB của XAMPP (hỗ trợ "ADD COLUMN IF NOT EXISTS").
-- ============================================================
USE nhasach_web;
SET NAMES utf8mb4;

ALTER TABLE users     ADD COLUMN IF NOT EXISTS VaiTro    TINYINT      NOT NULL DEFAULT 0 AFTER Password;
ALTER TABLE users     ADD COLUMN IF NOT EXISTS DiaChi    VARCHAR(255) NULL AFTER Password;
ALTER TABLE users     ADD COLUMN IF NOT EXISTS TrangThai TINYINT      NOT NULL DEFAULT 1 AFTER VaiTro;
ALTER TABLE san_pham  ADD COLUMN IF NOT EXISTS HienThi   TINYINT      NOT NULL DEFAULT 1 AFTER MoTa;

CREATE TABLE IF NOT EXISTS don_hang (
  idDH         INT AUTO_INCREMENT PRIMARY KEY,
  MaDH         VARCHAR(20)  NOT NULL UNIQUE,
  idUser       INT          NOT NULL,
  HoTenNhan    VARCHAR(100) NOT NULL,
  SoDienThoai  VARCHAR(15)  NOT NULL,
  DiaChi       VARCHAR(255) NOT NULL,
  GhiChu       VARCHAR(500) NULL,
  PhuongThucTT VARCHAR(10)  NOT NULL DEFAULT 'COD',
  TamTinh      INT          NOT NULL,
  PhiVC        INT          NOT NULL DEFAULT 0,
  TongTien     INT          NOT NULL,
  TrangThai    TINYINT      NOT NULL DEFAULT 0,
  NgayDat      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  NgayCapNhat  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_dh_user FOREIGN KEY (idUser) REFERENCES users(idUser)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS chi_tiet_don_hang (
  idCT    INT AUTO_INCREMENT PRIMARY KEY,
  idDH    INT          NOT NULL,
  idSP    INT          NOT NULL,
  TenSP   VARCHAR(200) NOT NULL,
  SoLuong INT          NOT NULL,
  DonGia  INT          NOT NULL,
  CONSTRAINT fk_ct_dh FOREIGN KEY (idDH) REFERENCES don_hang(idDH) ON DELETE CASCADE,
  CONSTRAINT fk_ct_sp FOREIGN KEY (idSP) REFERENCES san_pham(idSP)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS danh_gia (
  idDG    INT AUTO_INCREMENT PRIMARY KEY,
  idSP    INT          NOT NULL,
  idUser  INT          NOT NULL,
  SoSao   TINYINT      NOT NULL,
  NoiDung VARCHAR(1000) NOT NULL,
  HienThi TINYINT      NOT NULL DEFAULT 1,
  NgayTao DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_dg_sp_user (idSP, idUser),
  CONSTRAINT fk_dg_sp   FOREIGN KEY (idSP)   REFERENCES san_pham(idSP) ON DELETE CASCADE,
  CONSTRAINT fk_dg_user FOREIGN KEY (idUser) REFERENCES users(idUser) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tài khoản quản trị (bỏ qua nếu đã có): admin@nhasach.vn / admin123
INSERT IGNORE INTO users (HoTen, Email, SoDienThoai, Password, VaiTro) VALUES
('Quản trị viên', 'admin@nhasach.vn', '0900000000', '$2y$12$puF/be94EV9XK/iIFTWreecN8II/yO000B2qdYc.p1k4LCwHdZ3wO', 1);

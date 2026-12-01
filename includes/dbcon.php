<?php
/*
 * dbcon.php - Lớp kết nối CSDL + toàn bộ phương thức truy vấn của website.
 * Làm theo cấu trúc bài lab của thầy (class dbcon, dùng mysqli),
 * nhưng dùng prepared statement để tránh SQL Injection.
 */
class dbcon {
    public $host   = "localhost";
    public $user   = "root";
    public $pass   = "";
    public $dbname = "nhasach_web";
    public $port   = 3306;                              // cổng MySQL mặc định của XAMPP; nếu không kết nối được sẽ thử thêm 3307
    protected $db;

    function __construct() {
        mysqli_report(MYSQLI_REPORT_OFF);               // tự kiểm tra lỗi, không ném exception
        $dsPort = array_unique(array($this->port, 3306, 3307));
        $loi = "";
        foreach ($dsPort as $port) {
            $c = @new mysqli($this->host, $this->user, $this->pass, $this->dbname, $port);
            if (!$c->connect_errno) { $this->db = $c; break; }
            $loi = $c->connect_error;
            if ($c->connect_errno == 1049) break;       // 1049 = chưa có database -> đổi cổng cũng vô ích
        }
        if (!$this->db) {
            die("Không kết nối được CSDL: " . $loi .
                "<br>Hãy bật MySQL trong XAMPP Control Panel và import file sql/nhasach.sql bằng phpMyAdmin.");
        }
        $this->db->set_charset("utf8mb4");
    }

    /* ---------- Hàm dùng chung ---------- */

    // Chạy 1 câu SQL có tham số (?), trả về mysqli_stmt hoặc false nếu lỗi
    protected function run($sql, $types = "", $params = array()) {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        if ($types !== "") $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) { $stmt->close(); return false; }
        return $stmt;
    }

    // SELECT nhiều dòng -> mảng các record (rỗng nếu lỗi / không có)
    protected function fetchAll($sql, $types = "", $params = array()) {
        $stmt = $this->run($sql, $types, $params);
        if (!$stmt) return array();
        $kq = $stmt->get_result();
        $rows = $kq ? $kq->fetch_all(MYSQLI_ASSOC) : array();
        $stmt->close();
        return $rows;
    }

    // SELECT 1 dòng -> record hoặc null
    protected function fetchOne($sql, $types = "", $params = array()) {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows ? $rows[0] : null;
    }

    // INSERT / UPDATE / DELETE -> số dòng bị ảnh hưởng, -1 nếu lỗi
    protected function execute($sql, $types = "", $params = array()) {
        $stmt = $this->run($sql, $types, $params);
        if (!$stmt) return -1;
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    /* ======================================================
       1. ĐĂNG KÝ / ĐĂNG NHẬP / GHI NHỚ ĐĂNG NHẬP
       ====================================================== */

    // Kiểm tra email đã tồn tại chưa
    function KiemTraEmail($email) {
        $r = $this->fetchOne("SELECT idUser FROM users WHERE Email = ?", "s", array($email));
        return $r !== null;
    }

    // Thêm user mới, trả về idUser (0 nếu lỗi)
    function DangKy($hoTen, $email, $sdt, $matKhauBam) {
        $sql = "INSERT INTO users (HoTen, Email, SoDienThoai, Password, VaiTro, TrangThai) VALUES (?, ?, ?, ?, 0, 1)";
        $n = $this->execute($sql, "ssss", array($hoTen, $email, $sdt, $matKhauBam));
        return $n > 0 ? (int)$this->db->insert_id : 0;
    }

    // Lấy user theo email (so khớp mật khẩu bằng password_verify ở process.php)
    function XuLyDangNhap($email) {
        return $this->fetchOne("SELECT * FROM users WHERE Email = ?", "s", array($email));
    }

    function LuuRememberToken($idUser, $tokenBam) {
        return $this->execute("UPDATE users SET RememberToken = ? WHERE idUser = ?", "si", array($tokenBam, $idUser));
    }

    function GetUserByRemember($idUser, $tokenBam) {
        return $this->fetchOne("SELECT * FROM users WHERE idUser = ? AND RememberToken = ? AND TrangThai = 1", "is", array($idUser, $tokenBam));
    }

    function XoaRememberToken($idUser) {
        return $this->execute("UPDATE users SET RememberToken = NULL WHERE idUser = ?", "i", array($idUser));
    }

    /* ======================================================
       2. DANH MỤC - LOẠI SẢN PHẨM
       ====================================================== */

    // Danh sách danh mục + số sản phẩm của từng danh mục
    function ListDanhMuc() {
        $sql = "SELECT dm.*,
                  (SELECT COUNT(*) FROM san_pham sp
                     JOIN loai_san_pham l ON sp.idLoai = l.idLoai
                    WHERE l.idDM = dm.idDM AND sp.HienThi = 1) AS SoSP
                FROM danh_muc dm ORDER BY dm.idDM";
        return $this->fetchAll($sql);
    }

    function GetDanhMuc($idDM) {
        return $this->fetchOne("SELECT * FROM danh_muc WHERE idDM = ?", "i", array($idDM));
    }

    // Các loại thuộc 1 danh mục + số sản phẩm mỗi loại
    function ListLoaiTheoDanhMuc($idDM) {
        $sql = "SELECT l.*, COUNT(sp.idSP) AS SoSP
                FROM loai_san_pham l LEFT JOIN san_pham sp ON sp.idLoai = l.idLoai AND sp.HienThi = 1
                WHERE l.idDM = ? GROUP BY l.idLoai ORDER BY l.idLoai";
        return $this->fetchAll($sql, "i", array($idDM));
    }

    // Tất cả loại (kèm tên danh mục) - dùng cho menu bên trái trang sản phẩm
    function ListLoai() {
        $sql = "SELECT l.*, dm.TenDM, COUNT(sp.idSP) AS SoSP
                FROM loai_san_pham l
                JOIN danh_muc dm ON l.idDM = dm.idDM
                LEFT JOIN san_pham sp ON sp.idLoai = l.idLoai AND sp.HienThi = 1
                GROUP BY l.idLoai ORDER BY l.idDM, l.idLoai";
        return $this->fetchAll($sql);
    }

    function GetLoai($idLoai) {
        $sql = "SELECT l.*, dm.TenDM FROM loai_san_pham l
                JOIN danh_muc dm ON l.idDM = dm.idDM WHERE l.idLoai = ?";
        return $this->fetchOne($sql, "i", array($idLoai));
    }

    /* ======================================================
       3. SẢN PHẨM (trang chủ, theo loại + phân trang, chi tiết)
       ====================================================== */

    // Trang chủ: sản phẩm bán chạy nhất
    function ListSanPhamBanChay($soLuong) {
        return $this->fetchAll("SELECT * FROM san_pham WHERE HienThi = 1 ORDER BY DaBan DESC, idSP LIMIT ?", "i", array($soLuong));
    }

    // Trang chủ: gợi ý ngẫu nhiên
    function ListSanPhamNgauNhien($soLuong) {
        return $this->fetchAll("SELECT * FROM san_pham WHERE HienThi = 1 ORDER BY RAND() LIMIT ?", "i", array($soLuong));
    }

    // Trang danh mục: sản phẩm nổi bật (bán chạy) trong 1 danh mục
    function ListSanPhamNoiBatTheoDM($idDM, $soLuong) {
        $sql = "SELECT sp.* FROM san_pham sp
                JOIN loai_san_pham l ON sp.idLoai = l.idLoai
                WHERE l.idDM = ? AND sp.HienThi = 1 ORDER BY sp.DaBan DESC, sp.idSP LIMIT ?";
        return $this->fetchAll($sql, "ii", array($idDM, $soLuong));
    }

    // Tạo điều kiện lọc (theo loại / danh mục / từ khóa) dùng chung cho đếm và lấy danh sách
    private function dieuKienLoc($idLoai, $idDM, $tuKhoa) {
        $where = array("sp.HienThi = 1"); $types = ""; $params = array();
        if ($idLoai > 0) {
            $where[] = "sp.idLoai = ?"; $types .= "i"; $params[] = $idLoai;
        } elseif ($idDM > 0) {
            $where[] = "l.idDM = ?"; $types .= "i"; $params[] = $idDM;
        }
        if ($tuKhoa !== "") {
            $like = "%" . addcslashes($tuKhoa, "%_\\") . "%";
            $where[] = "(sp.TenSP LIKE ? OR sp.TacGia LIKE ?)";
            $types .= "ss"; $params[] = $like; $params[] = $like;
        }
        return array(implode(" AND ", $where), $types, $params);
    }

    // Tổng số sản phẩm thỏa điều kiện (để tính tổng số trang)
    function DemSanPham($idLoai = 0, $idDM = 0, $tuKhoa = "") {
        list($where, $types, $params) = $this->dieuKienLoc($idLoai, $idDM, $tuKhoa);
        $sql = "SELECT COUNT(*) AS tong FROM san_pham sp
                JOIN loai_san_pham l ON sp.idLoai = l.idLoai WHERE $where";
        $r = $this->fetchOne($sql, $types, $params);
        return $r ? (int)$r['tong'] : 0;
    }

    // PHÂN TRANG: lấy $sp sản phẩm bắt đầu từ vị trí $vitri
    function ListSanPhamTheoViTri($vitri, $sp, $idLoai = 0, $idDM = 0, $tuKhoa = "", $sapXep = "") {
        list($where, $types, $params) = $this->dieuKienLoc($idLoai, $idDM, $tuKhoa);
        // Sắp xếp: chỉ nhận các giá trị có sẵn trong mảng (không ghép chuỗi người dùng nhập vào SQL)
        $dsSapXep = array("moi" => "sp.idSP DESC", "banchay" => "sp.DaBan DESC, sp.idSP",
                          "giatang" => "(sp.GiaGoc * (100 - sp.PhanTramGiam)) ASC, sp.idSP",
                          "giagiam" => "(sp.GiaGoc * (100 - sp.PhanTramGiam)) DESC, sp.idSP");
        $orderBy = $dsSapXep[$sapXep] ?? "sp.idSP";
        $sql = "SELECT sp.* FROM san_pham sp
                JOIN loai_san_pham l ON sp.idLoai = l.idLoai
                WHERE $where ORDER BY $orderBy LIMIT ?, ?";
        $types .= "ii"; $params[] = $vitri; $params[] = $sp;
        return $this->fetchAll($sql, $types, $params);
    }

    // Chi tiết 1 sản phẩm (kèm tên loại, danh mục)
    function GetSanPham($idSP) {
        $sql = "SELECT sp.*, l.TenLoai, l.idDM, dm.TenDM
                FROM san_pham sp
                JOIN loai_san_pham l ON sp.idLoai = l.idLoai
                JOIN danh_muc dm ON l.idDM = dm.idDM
                WHERE sp.idSP = ?";
        return $this->fetchOne($sql, "i", array($idSP));
    }

    // Sản phẩm cùng loại (trừ sản phẩm đang xem)
    function ListSanPhamLienQuan($idLoai, $idSP, $soLuong) {
        $sql = "SELECT * FROM san_pham WHERE idLoai = ? AND idSP <> ? AND HienThi = 1 ORDER BY DaBan DESC LIMIT ?";
        return $this->fetchAll($sql, "iii", array($idLoai, $idSP, $soLuong));
    }

    /* ======================================================
       4. GIỎ HÀNG (lưu theo từng user trong bảng gio_hang)
       ====================================================== */

    // Thêm vào giỏ; nếu sản phẩm đã có thì cộng dồn số lượng (tối đa $toiDa)
    function ThemGioHang($idUser, $idSP, $soLuong, $toiDa) {
        $sql = "INSERT INTO gio_hang (idUser, idSP, SoLuong) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE SoLuong = LEAST(SoLuong + ?, ?)";
        return $this->execute($sql, "iiiii", array($idUser, $idSP, $soLuong, $soLuong, $toiDa));
    }

    // Danh sách sản phẩm trong giỏ của user
    function ListGioHang($idUser) {
        $sql = "SELECT gh.idGH, gh.SoLuong, sp.*
                FROM gio_hang gh JOIN san_pham sp ON gh.idSP = sp.idSP
                WHERE gh.idUser = ? ORDER BY gh.NgayThem DESC, gh.idGH DESC";
        return $this->fetchAll($sql, "i", array($idUser));
    }

    // Tổng số lượng hàng trong giỏ (hiển thị trên biểu tượng giỏ hàng)
    function DemGioHang($idUser) {
        $r = $this->fetchOne("SELECT COALESCE(SUM(SoLuong), 0) AS tong FROM gio_hang WHERE idUser = ?", "i", array($idUser));
        return $r ? (int)$r['tong'] : 0;
    }

    // Đổi số lượng (giới hạn 1..tồn kho..99)
    function CapNhatGioHang($idGH, $idUser, $soLuong) {
        $sql = "UPDATE gio_hang gh JOIN san_pham sp ON gh.idSP = sp.idSP
                SET gh.SoLuong = GREATEST(1, LEAST(?, sp.SoLuongTon, 99))
                WHERE gh.idGH = ? AND gh.idUser = ?";
        return $this->execute($sql, "iii", array($soLuong, $idGH, $idUser));
    }

    function XoaGioHang($idGH, $idUser) {
        return $this->execute("DELETE FROM gio_hang WHERE idGH = ? AND idUser = ?", "ii", array($idGH, $idUser));
    }

    function XoaTatCaGioHang($idUser) {
        return $this->execute("DELETE FROM gio_hang WHERE idUser = ?", "i", array($idUser));
    }


    /* ======================================================
       5. TÀI KHOẢN KHÁCH HÀNG
       ====================================================== */

    function GetUser($idUser) {
        return $this->fetchOne("SELECT * FROM users WHERE idUser = ?", "i", array($idUser));
    }

    function CapNhatThongTin($idUser, $hoTen, $sdt, $diaChi) {
        return $this->execute("UPDATE users SET HoTen = ?, SoDienThoai = ?, DiaChi = ? WHERE idUser = ?",
                              "sssi", array($hoTen, $sdt, $diaChi, $idUser));
    }

    function DoiMatKhau($idUser, $matKhauBam) {
        // Đổi mật khẩu thì hủy luôn token "Ghi nhớ" cũ
        return $this->execute("UPDATE users SET Password = ?, RememberToken = NULL WHERE idUser = ?", "si", array($matKhauBam, $idUser));
    }

    /* ======================================================
       6. ĐẶT HÀNG (dùng TRANSACTION: hoặc làm hết, hoặc không làm gì)
       ====================================================== */

    // Trả về array("ok" => true, "idDH" => .., "MaDH" => ..) hoặc array("ok" => false, "loi" => "...")
    function DatHang($idUser, $hoTen, $sdt, $diaChi, $ghiChu, $ptThanhToan) {
        $c = $this->db;
        $c->begin_transaction();
        try {
            // 1. Khóa các dòng sản phẩm trong giỏ (FOR UPDATE) để 2 người mua cùng lúc không làm âm tồn kho
            $gio = $this->fetchAll("SELECT gh.idSP, gh.SoLuong, sp.TenSP, sp.GiaGoc, sp.PhanTramGiam, sp.SoLuongTon, sp.HienThi
                                    FROM gio_hang gh JOIN san_pham sp ON gh.idSP = sp.idSP
                                    WHERE gh.idUser = ? FOR UPDATE", "i", array($idUser));
            if (!$gio) throw new Exception("Giỏ hàng đang trống.");
            $tamTinh = 0;
            foreach ($gio as $g) {
                if ((int)$g["HienThi"] !== 1) throw new Exception("\"" . $g["TenSP"] . "\" đã ngừng kinh doanh, hãy xóa khỏi giỏ.");
                if ((int)$g["SoLuong"] > (int)$g["SoLuongTon"])
                    throw new Exception("\"" . $g["TenSP"] . "\" chỉ còn " . (int)$g["SoLuongTon"] . " sản phẩm.");
                $tamTinh += giaBan($g) * (int)$g["SoLuong"];
            }
            $phiVC = phi_van_chuyen($tamTinh);
            $tong  = $tamTinh + $phiVC;

            // 2. Tạo đơn hàng (mã tạm, có idDH rồi mới đặt mã đẹp DH + ngày + số thứ tự: DH2611270014)
            $maDH = "TMP" . bin2hex(random_bytes(8));
            $n = $this->execute("INSERT INTO don_hang (MaDH, idUser, HoTenNhan, SoDienThoai, DiaChi, GhiChu, PhuongThucTT, TamTinh, PhiVC, TongTien, TrangThai)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)", "sisssssiii",
                                 array($maDH, $idUser, $hoTen, $sdt, $diaChi, $ghiChu, $ptThanhToan, $tamTinh, $phiVC, $tong));
            if ($n <= 0) throw new Exception("Không tạo được đơn hàng.");
            $idDH = (int)$c->insert_id;
            $maDH = "DH" . date("ymd") . str_pad((string)$idDH, 4, "0", STR_PAD_LEFT);
            $this->execute("UPDATE don_hang SET MaDH = ? WHERE idDH = ?", "si", array($maDH, $idDH));

            // 3. Chi tiết đơn + trừ tồn kho + cộng số đã bán
            foreach ($gio as $g) {
                $sl = (int)$g["SoLuong"];
                if ($this->execute("INSERT INTO chi_tiet_don_hang (idDH, idSP, TenSP, SoLuong, DonGia) VALUES (?, ?, ?, ?, ?)",
                                   "iisii", array($idDH, $g["idSP"], $g["TenSP"], $sl, giaBan($g))) <= 0)
                    throw new Exception("Không lưu được chi tiết đơn.");
                if ($this->execute("UPDATE san_pham SET SoLuongTon = SoLuongTon - ?, DaBan = DaBan + ? WHERE idSP = ? AND SoLuongTon >= ?",
                                   "iiii", array($sl, $sl, $g["idSP"], $sl)) <= 0)
                    throw new Exception("\"" . $g["TenSP"] . "\" không đủ hàng.");
            }

            // 4. Xóa giỏ
            $this->execute("DELETE FROM gio_hang WHERE idUser = ?", "i", array($idUser));
            $c->commit();
            return array("ok" => true, "idDH" => $idDH, "MaDH" => $maDH);
        } catch (Exception $e) {
            $c->rollback();
            return array("ok" => false, "loi" => $e->getMessage());
        }
    }

    // Đơn hàng của 1 khách (lọc theo trạng thái, -1 = tất cả)
    function ListDonHangUser($idUser, $trangThai = -1) {
        $sql = "SELECT dh.*, (SELECT COALESCE(SUM(SoLuong),0) FROM chi_tiet_don_hang WHERE idDH = dh.idDH) AS SoSP
                FROM don_hang dh WHERE dh.idUser = ?";
        $types = "i"; $params = array($idUser);
        if ($trangThai >= 0) { $sql .= " AND dh.TrangThai = ?"; $types .= "i"; $params[] = $trangThai; }
        return $this->fetchAll($sql . " ORDER BY dh.NgayDat DESC, dh.idDH DESC", $types, $params);
    }

    // Lấy 1 đơn. Nếu truyền $idUser thì chỉ lấy khi đơn thuộc về user đó (khách không xem được đơn người khác)
    function GetDonHang($idDH, $idUser = 0) {
        $sql = "SELECT dh.*, u.Email, u.HoTen AS TenTaiKhoan FROM don_hang dh JOIN users u ON dh.idUser = u.idUser WHERE dh.idDH = ?";
        if ($idUser > 0) return $this->fetchOne($sql . " AND dh.idUser = ?", "ii", array($idDH, $idUser));
        return $this->fetchOne($sql, "i", array($idDH));
    }

    function ListChiTietDon($idDH) {
        $sql = "SELECT ct.*, sp.UrlHinh FROM chi_tiet_don_hang ct JOIN san_pham sp ON ct.idSP = sp.idSP
                WHERE ct.idDH = ? ORDER BY ct.idCT";
        return $this->fetchAll($sql, "i", array($idDH));
    }

    // Hoàn kho khi hủy đơn (dùng chung cho khách và admin) - gọi bên trong transaction
    protected function hoanKho($idDH) {
        foreach ($this->ListChiTietDon($idDH) as $ct) {
            $this->execute("UPDATE san_pham SET SoLuongTon = SoLuongTon + ?, DaBan = GREATEST(DaBan - ?, 0) WHERE idSP = ?",
                           "iii", array($ct["SoLuong"], $ct["SoLuong"], $ct["idSP"]));
        }
    }

    // Khách tự hủy: chỉ khi đơn của mình và còn "Chờ xác nhận"
    function HuyDonHangKhach($idDH, $idUser) {
        $c = $this->db;
        $c->begin_transaction();
        $n = $this->execute("UPDATE don_hang SET TrangThai = 4 WHERE idDH = ? AND idUser = ? AND TrangThai = 0", "ii", array($idDH, $idUser));
        if ($n <= 0) { $c->rollback(); return false; }
        $this->hoanKho($idDH);
        $c->commit();
        return true;
    }

    /* ======================================================
       7. ĐÁNH GIÁ SẢN PHẨM
       ====================================================== */

    function ListDanhGia($idSP) {
        $sql = "SELECT dg.*, u.HoTen FROM danh_gia dg JOIN users u ON dg.idUser = u.idUser
                WHERE dg.idSP = ? AND dg.HienThi = 1 ORDER BY dg.NgayTao DESC";
        return $this->fetchAll($sql, "i", array($idSP));
    }

    function DiemDanhGia($idSP) {
        $r = $this->fetchOne("SELECT COUNT(*) AS SoLuot, COALESCE(AVG(SoSao),0) AS TB FROM danh_gia WHERE idSP = ? AND HienThi = 1", "i", array($idSP));
        return $r ?: array("SoLuot" => 0, "TB" => 0);
    }

    // Đã mua sách này trong 1 đơn "Hoàn thành" chưa?
    function DaMuaSanPham($idUser, $idSP) {
        $r = $this->fetchOne("SELECT 1 AS x FROM chi_tiet_don_hang ct JOIN don_hang dh ON ct.idDH = dh.idDH
                              WHERE dh.idUser = ? AND ct.idSP = ? AND dh.TrangThai = 3 LIMIT 1", "ii", array($idUser, $idSP));
        return $r !== null;
    }

    function DaDanhGia($idUser, $idSP) {
        return $this->fetchOne("SELECT idDG FROM danh_gia WHERE idUser = ? AND idSP = ?", "ii", array($idUser, $idSP)) !== null;
    }

    function ThemDanhGia($idUser, $idSP, $soSao, $noiDung) {
        return $this->execute("INSERT INTO danh_gia (idSP, idUser, SoSao, NoiDung) VALUES (?, ?, ?, ?)",
                              "iiis", array($idSP, $idUser, $soSao, $noiDung));
    }
}

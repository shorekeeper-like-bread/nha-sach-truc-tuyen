<?php
/*
 * quantritin.php - class QUẢN TRỊ, kế thừa class dbcon (giống "class quantritin extends goc" trong bài của thầy).
 * Chứa các hàm: đăng nhập admin, kiểm tra quyền, thống kê, thêm/sửa/xóa danh mục - loại - sản phẩm.
 */
require_once __DIR__ . "/dbcon.php";

class quantritin extends dbcon {

    /* ===== ĐĂNG NHẬP QUẢN TRỊ ===== */

    // Trả về record user nếu đúng email + mật khẩu VÀ là quản trị viên (VaiTro = 1), ngược lại FALSE
    function thongtinuser($email, $pass) {
        $u = $this->XuLyDangNhap(trim($email));
        if ($u && (int)($u["VaiTro"] ?? 0) === 1 && (int)($u["TrangThai"] ?? 1) === 1 && password_verify($pass, $u["Password"])) return $u;
        return FALSE;
    }

    // Chuyển qua login.php nếu chưa đăng nhập hoặc không phải admin.
    // Kiểm tra lại trong CSDL mỗi lần: admin bị hạ quyền / bị khóa thì mất quyền ngay.
    function checkLogin() {
        if (isset($_SESSION["login_id"])) {
            $u = $this->GetUser((int)$_SESSION["login_id"]);
            if (!$u || (int)$u["VaiTro"] !== 1 || (int)$u["TrangThai"] !== 1) {
                xoa_dang_nhap();
                $_SESSION["login_level"] = 0;
                $_SESSION["login_id"] = 0;
            } else {
                $_SESSION["login_hoten"] = $u["HoTen"];
            }
        }
        if (empty($_SESSION["login_id"])) {
            flash_set("error", "Bạn chưa đăng nhập");
            $_SESSION["back"] = $_SERVER["REQUEST_URI"];
            header("location:login.php");
            exit();
        } elseif ($_SESSION["login_level"] != 1) {
            flash_set("error", "Bạn không có quyền xem trang này");
            $_SESSION["back"] = $_SERVER["REQUEST_URI"];
            header("location:login.php");
            exit();
        }
    }

    /* ===== THỐNG KÊ (trang tổng quan) ===== */
    function ThongKe() {
        $sql = "SELECT (SELECT COUNT(*) FROM users WHERE VaiTro = 0) AS users,
                       (SELECT COUNT(*) FROM don_hang) AS tongdon,
                       (SELECT COUNT(*) FROM don_hang WHERE TrangThai = 0) AS donmoi,
                       (SELECT COUNT(*) FROM don_hang WHERE TrangThai IN (1,2)) AS dangxuly,
                       (SELECT COALESCE(SUM(TongTien),0) FROM don_hang WHERE TrangThai = 3) AS doanhthu,
                       (SELECT COALESCE(SUM(TongTien),0) FROM don_hang WHERE TrangThai = 3
                           AND DATE_FORMAT(NgayDat,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')) AS doanhthuthang,
                       (SELECT COUNT(*) FROM danh_gia) AS danhgia,
                       (SELECT COUNT(*) FROM danh_muc) AS dm,
                       (SELECT COUNT(*) FROM loai_san_pham) AS loai,
                       (SELECT COUNT(*) FROM san_pham) AS sp,
                       (SELECT COALESCE(SUM(DaBan),0) FROM san_pham) AS daban,
                       (SELECT COALESCE(SUM(SoLuong),0) FROM gio_hang) AS giohang";
        return $this->fetchOne($sql);
    }

    function ListSanPhamSapHet($soLuong) {
        return $this->fetchAll("SELECT idSP, TenSP, SoLuongTon FROM san_pham WHERE SoLuongTon <= 10 AND HienThi = 1 ORDER BY SoLuongTon, idSP LIMIT ?", "i", array($soLuong));
    }

    /* ===== DANH MỤC ===== */
    function ThemDanhMuc($ten, $icon) {
        return $this->execute("INSERT INTO danh_muc (TenDM, BieuTuong) VALUES (?, ?)", "ss", array($ten, $icon));
    }
    function SuaDanhMuc($id, $ten, $icon) {
        return $this->execute("UPDATE danh_muc SET TenDM = ?, BieuTuong = ? WHERE idDM = ?", "ssi", array($ten, $icon, $id));
    }
    // -2: còn loại thuộc danh mục; -1: lỗi; 0: không có; >0: đã xóa
    function XoaDanhMuc($id) {
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM loai_san_pham WHERE idDM = ?", "i", array($id));
        if ($r && (int)$r["n"] > 0) return -2;
        return $this->execute("DELETE FROM danh_muc WHERE idDM = ?", "i", array($id));
    }

    /* ===== LOẠI SẢN PHẨM ===== */
    function ThemLoai($ten, $idDM) {
        return $this->execute("INSERT INTO loai_san_pham (TenLoai, idDM) VALUES (?, ?)", "si", array($ten, $idDM));
    }
    function SuaLoai($id, $ten, $idDM) {
        return $this->execute("UPDATE loai_san_pham SET TenLoai = ?, idDM = ? WHERE idLoai = ?", "sii", array($ten, $idDM, $id));
    }
    function XoaLoai($id) {
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM san_pham WHERE idLoai = ?", "i", array($id));
        if ($r && (int)$r["n"] > 0) return -2;
        return $this->execute("DELETE FROM loai_san_pham WHERE idLoai = ?", "i", array($id));
    }

    /* ===== SẢN PHẨM ===== */
    // Lọc sản phẩm trang quản trị: từ khóa, loại, trạng thái hiển thị (-1 = tất cả), sắp hết hàng
    private function locSanPham($tuKhoa, $idLoai = 0, $hienThi = -1, $sapHet = false) {
        $w = array("1=1"); $types = ""; $params = array();
        if ($tuKhoa !== "") {
            $like = "%" . addcslashes($tuKhoa, "%_\\") . "%";
            $w[] = "(sp.TenSP LIKE ? OR sp.TacGia LIKE ? OR sp.MaHang LIKE ?)"; $types .= "sss"; array_push($params, $like, $like, $like);
        }
        if ($idLoai > 0)   { $w[] = "sp.idLoai = ?";  $types .= "i"; $params[] = $idLoai; }
        if ($hienThi >= 0) { $w[] = "sp.HienThi = ?"; $types .= "i"; $params[] = $hienThi; }
        if ($sapHet)       { $w[] = "sp.SoLuongTon <= 10"; }
        return array(implode(" AND ", $w), $types, $params);
    }
    function DemSanPhamQuanTri($tuKhoa = "", $idLoai = 0, $hienThi = -1, $sapHet = false) {
        list($where, $types, $params) = $this->locSanPham($tuKhoa, $idLoai, $hienThi, $sapHet);
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM san_pham sp WHERE $where", $types, $params);
        return $r ? (int)$r["n"] : 0;
    }
    function ListSanPhamQuanTri($vitri, $soLuong, $tuKhoa = "", $idLoai = 0, $hienThi = -1, $sapHet = false) {
        list($where, $types, $params) = $this->locSanPham($tuKhoa, $idLoai, $hienThi, $sapHet);
        $sql = "SELECT sp.idSP, sp.MaHang, sp.TenSP, sp.GiaGoc, sp.PhanTramGiam, sp.SoLuongTon, sp.DaBan, sp.UrlHinh, sp.HienThi, l.TenLoai
                FROM san_pham sp JOIN loai_san_pham l ON sp.idLoai = l.idLoai
                WHERE $where ORDER BY sp.idSP DESC LIMIT ?, ?";
        $types .= "ii"; $params[] = $vitri; $params[] = $soLuong;
        return $this->fetchAll($sql, $types, $params);
    }

    function ThemSanPham($d) {
        $sql = "INSERT INTO san_pham (MaHang, TenSP, TacGia, NhaXuatBan, NamXB, SoTrang, GiaGoc, PhanTramGiam, SoLuongTon, UrlHinh, MoTa, idLoai)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        return $this->execute($sql, "ssssiiiiissi", array($d["MaHang"], $d["TenSP"], $d["TacGia"], $d["NhaXuatBan"], $d["NamXB"],
            $d["SoTrang"], $d["GiaGoc"], $d["PhanTramGiam"], $d["SoLuongTon"], $d["UrlHinh"], $d["MoTa"], $d["idLoai"]));
    }
    function SuaSanPham($id, $d) {
        $sql = "UPDATE san_pham SET MaHang=?, TenSP=?, TacGia=?, NhaXuatBan=?, NamXB=?, SoTrang=?, GiaGoc=?, PhanTramGiam=?,
                SoLuongTon=?, UrlHinh=?, MoTa=?, idLoai=? WHERE idSP=?";
        return $this->execute($sql, "ssssiiiiissii", array($d["MaHang"], $d["TenSP"], $d["TacGia"], $d["NhaXuatBan"], $d["NamXB"],
            $d["SoTrang"], $d["GiaGoc"], $d["PhanTramGiam"], $d["SoLuongTon"], $d["UrlHinh"], $d["MoTa"], $d["idLoai"], $id));
    }
    // -3: sách đã nằm trong đơn hàng (giữ lại để đơn cũ còn đúng) -> chỉ được ẩn
    function XoaSanPham($id) {
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM chi_tiet_don_hang WHERE idSP = ?", "i", array($id));
        if ($r && (int)$r["n"] > 0) return -3;
        return $this->execute("DELETE FROM san_pham WHERE idSP = ?", "i", array($id));
    }
    function DoiHienThiSanPham($id) {
        return $this->execute("UPDATE san_pham SET HienThi = 1 - HienThi WHERE idSP = ?", "i", array($id));
    }
    function NhapKho($id, $soLuong) {
        return $this->execute("UPDATE san_pham SET SoLuongTon = LEAST(SoLuongTon + ?, 100000) WHERE idSP = ?", "ii", array($soLuong, $id));
    }

    // Kiểm tra + chuẩn hóa dữ liệu form sản phẩm. Lỗi được thêm vào mảng $loi. $hinhCu: ảnh hiện tại khi sửa.
    function ChuanHoaSanPham($in, &$loi, $hinhCu = "") {
        $loi = array();
        $d = array();
        $d["MaHang"] = trim($in["MaHang"] ?? "");
        if ($d["MaHang"] === "") $d["MaHang"] = "NS" . date("ymdHis") . random_int(10, 99);
        if (!preg_match('/^[A-Za-z0-9_-]{1,20}$/', $d["MaHang"])) $loi[] = "Mã hàng chỉ gồm chữ, số, dấu - hoặc _ (tối đa 20 ký tự).";

        $d["TenSP"] = trim($in["TenSP"] ?? "");
        if ($d["TenSP"] === "" || mb_strlen($d["TenSP"]) > 200) $loi[] = "Tên sản phẩm bắt buộc, tối đa 200 ký tự.";
        $d["TacGia"] = trim($in["TacGia"] ?? "");
        if (mb_strlen($d["TacGia"]) > 150) $loi[] = "Tác giả tối đa 150 ký tự.";
        $d["NhaXuatBan"] = trim($in["NhaXuatBan"] ?? "");
        if (mb_strlen($d["NhaXuatBan"]) > 100) $loi[] = "Nhà xuất bản tối đa 100 ký tự.";

        $nam = trim($in["NamXB"] ?? "");
        $d["NamXB"] = ($nam === "") ? null : (int)$nam;
        if ($d["NamXB"] !== null && ($d["NamXB"] < 1900 || $d["NamXB"] > 2100)) $loi[] = "Năm xuất bản phải từ 1900 đến 2100.";
        $trang = trim($in["SoTrang"] ?? "");
        $d["SoTrang"] = ($trang === "") ? null : (int)$trang;
        if ($d["SoTrang"] !== null && ($d["SoTrang"] < 1 || $d["SoTrang"] > 10000)) $loi[] = "Số trang phải từ 1 đến 10000.";

        $d["GiaGoc"] = (int)($in["GiaGoc"] ?? 0);
        if ($d["GiaGoc"] < 1 || $d["GiaGoc"] > 100000000) $loi[] = "Giá gốc phải từ 1 đến 100.000.000 đ.";
        $d["PhanTramGiam"] = (int)($in["PhanTramGiam"] ?? 0);
        if ($d["PhanTramGiam"] < 0 || $d["PhanTramGiam"] > 90) $loi[] = "Phần trăm giảm phải từ 0 đến 90.";
        $d["SoLuongTon"] = (int)($in["SoLuongTon"] ?? 0);
        if ($d["SoLuongTon"] < 0 || $d["SoLuongTon"] > 100000) $loi[] = "Số lượng tồn phải từ 0 đến 100000.";

        $d["idLoai"] = (int)($in["idLoai"] ?? 0);
        if ($d["idLoai"] <= 0 || !$this->GetLoai($d["idLoai"])) $loi[] = "Hãy chọn loại sản phẩm hợp lệ.";
        $d["MoTa"] = trim($in["MoTa"] ?? "");
        if (mb_strlen($d["MoTa"]) > 5000) $loi[] = "Mô tả tối đa 5000 ký tự.";

        // Ảnh bìa: ưu tiên file tải lên, sau đó đường dẫn nhập tay (chỉ nhận images/sp/...), cuối cùng là ảnh cũ
        $d["UrlHinh"] = $hinhCu;
        $url = trim($in["UrlHinh"] ?? "");
        if ($url !== "") {
            if (!preg_match('#^images/sp/[A-Za-z0-9_.-]+$#', $url)) $loi[] = "Đường dẫn ảnh phải có dạng images/sp/ten-file.jpg";
            else $d["UrlHinh"] = $url;
        }
        if (!$loi) {
            $up = $this->UploadHinh("hinhfile", $e);
            if ($up === false) $loi[] = $e;
            elseif ($up !== "") $d["UrlHinh"] = $up;
        }
        if (!$loi && $d["UrlHinh"] === "") $loi[] = "Hãy nhập đường dẫn hoặc tải lên ảnh bìa.";
        return $d;
    }

    // Tải ảnh lên images/sp/. Trả về "" nếu không chọn file, đường dẫn nếu thành công, FALSE nếu lỗi ($loi chứa lý do)
    function UploadHinh($key, &$loi) {
        $loi = "";
        if (empty($_FILES[$key]) || $_FILES[$key]["error"] === UPLOAD_ERR_NO_FILE) return "";
        $f = $_FILES[$key];
        if ($f["error"] !== UPLOAD_ERR_OK) { $loi = "Tải ảnh lên thất bại (mã lỗi " . (int)$f["error"] . ")."; return false; }
        if ($f["size"] > 2 * 1024 * 1024) { $loi = "Ảnh tối đa 2 MB."; return false; }
        $info = @getimagesize($f["tmp_name"]);
        $ds = array(IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp");
        if (!$info || !isset($ds[$info[2]])) { $loi = "Chỉ nhận ảnh JPG, PNG hoặc WEBP."; return false; }
        $ten = "up_" . bin2hex(random_bytes(8)) . "." . $ds[$info[2]];
        $dir = dirname(__DIR__) . "/images/sp/";
        if (!move_uploaded_file($f["tmp_name"], $dir . $ten)) { $loi = "Không lưu được ảnh vào thư mục images/sp/."; return false; }
        return "images/sp/" . $ten;
    }

    /* ===== NGƯỜI DÙNG (phân quyền + khóa tài khoản) ===== */
    // $vaiTro / $trangThai = -1 nghĩa là không lọc
    function ListUsers($tuKhoa = "", $vaiTro = -1, $trangThai = -1) {
        $w = array("1=1"); $types = ""; $params = array();
        if ($tuKhoa !== "") {
            $like = "%" . addcslashes($tuKhoa, "%_\\") . "%";
            $w[] = "(u.HoTen LIKE ? OR u.Email LIKE ? OR u.SoDienThoai LIKE ?)"; $types .= "sss"; array_push($params, $like, $like, $like);
        }
        if ($vaiTro >= 0)    { $w[] = "u.VaiTro = ?";    $types .= "i"; $params[] = $vaiTro; }
        if ($trangThai >= 0) { $w[] = "u.TrangThai = ?"; $types .= "i"; $params[] = $trangThai; }
        $sql = "SELECT u.idUser, u.HoTen, u.Email, u.SoDienThoai, u.DiaChi, u.VaiTro, u.TrangThai, u.NgayTao,
                       COUNT(dh.idDH) AS SoDon,
                       COALESCE(SUM(CASE WHEN dh.TrangThai = 3 THEN dh.TongTien ELSE 0 END), 0) AS TongChi
                FROM users u LEFT JOIN don_hang dh ON dh.idUser = u.idUser
                WHERE " . implode(" AND ", $w) . " GROUP BY u.idUser ORDER BY u.VaiTro DESC, u.idUser";
        return $this->fetchAll($sql, $types, $params);
    }

    function ThemUser($hoTen, $email, $sdt, $diaChi, $matKhauBam, $vaiTro, $trangThai) {
        $n = $this->execute("INSERT INTO users (HoTen, Email, SoDienThoai, DiaChi, Password, VaiTro, TrangThai) VALUES (?, ?, ?, ?, ?, ?, ?)",
                            "sssssii", array($hoTen, $email, $sdt, $diaChi, $matKhauBam, $vaiTro, $trangThai));
        return $n > 0 ? (int)$this->db->insert_id : 0;
    }
    function SuaUser($id, $hoTen, $sdt, $diaChi, $vaiTro, $trangThai) {
        return $this->execute("UPDATE users SET HoTen = ?, SoDienThoai = ?, DiaChi = ?, VaiTro = ?, TrangThai = ? WHERE idUser = ?",
                              "sssiii", array($hoTen, $sdt, $diaChi, $vaiTro, $trangThai, $id));
    }
    function DoiTrangThaiUser($id) {
        return $this->execute("UPDATE users SET TrangThai = 1 - TrangThai, RememberToken = NULL WHERE idUser = ?", "i", array($id));
    }
    function DemAdminHoatDong() {
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM users WHERE VaiTro = 1 AND TrangThai = 1");
        return $r ? (int)$r["n"] : 0;
    }
    // -3: khách đã có đơn hàng (giữ lại lịch sử) -> chỉ nên khóa
    function XoaUser($id) {
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM don_hang WHERE idUser = ?", "i", array($id));
        if ($r && (int)$r["n"] > 0) return -3;
        return $this->execute("DELETE FROM users WHERE idUser = ?", "i", array($id));
    }

    /* ===== ĐƠN HÀNG ===== */
    private function locDonHang($trangThai, $tuKhoa) {
        $w = array("1=1"); $types = ""; $params = array();
        if ($trangThai >= 0) { $w[] = "dh.TrangThai = ?"; $types .= "i"; $params[] = $trangThai; }
        if ($tuKhoa !== "") {
            $like = "%" . addcslashes($tuKhoa, "%_\\") . "%";
            $w[] = "(dh.MaDH LIKE ? OR dh.HoTenNhan LIKE ? OR dh.SoDienThoai LIKE ?)"; $types .= "sss"; array_push($params, $like, $like, $like);
        }
        return array(implode(" AND ", $w), $types, $params);
    }
    function DemDonHang($trangThai = -1, $tuKhoa = "") {
        list($where, $types, $params) = $this->locDonHang($trangThai, $tuKhoa);
        $r = $this->fetchOne("SELECT COUNT(*) AS n FROM don_hang dh WHERE $where", $types, $params);
        return $r ? (int)$r["n"] : 0;
    }
    function ListDonHangQT($vitri, $soLuong, $trangThai = -1, $tuKhoa = "") {
        list($where, $types, $params) = $this->locDonHang($trangThai, $tuKhoa);
        $sql = "SELECT dh.*, u.Email, (SELECT COALESCE(SUM(SoLuong),0) FROM chi_tiet_don_hang WHERE idDH = dh.idDH) AS SoSP
                FROM don_hang dh JOIN users u ON dh.idUser = u.idUser
                WHERE $where ORDER BY dh.NgayDat DESC, dh.idDH DESC LIMIT ?, ?";
        $types .= "ii"; $params[] = $vitri; $params[] = $soLuong;
        return $this->fetchAll($sql, $types, $params);
    }
    // Số đơn theo từng trạng thái: array(0 => n, 1 => n, ...)
    function DemDonTheoTrangThai() {
        $kq = array(0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0);
        foreach ($this->fetchAll("SELECT TrangThai, COUNT(*) AS n FROM don_hang GROUP BY TrangThai") as $r) $kq[(int)$r["TrangThai"]] = (int)$r["n"];
        return $kq;
    }
    function ListDonHangMoi($soLuong) { return $this->ListDonHangQT(0, $soLuong); }

    // Luồng trạng thái hợp lệ: Chờ xác nhận -> Đã xác nhận -> Đang giao -> Hoàn thành; hủy được khi chưa hoàn thành
    static function TrangThaiKeTiep($tt) {
        $luong = array(0 => array(1, 4), 1 => array(2, 4), 2 => array(3, 4), 3 => array(), 4 => array());
        return $luong[(int)$tt] ?? array();
    }
    // Trả về true nếu đổi được. Hủy đơn thì hoàn lại tồn kho (trong transaction)
    function CapNhatTrangThaiDon($idDH, $moi) {
        $don = $this->GetDonHang($idDH);
        if (!$don || !in_array((int)$moi, self::TrangThaiKeTiep($don["TrangThai"]), true)) return false;
        $c = $this->db;
        $c->begin_transaction();
        $n = $this->execute("UPDATE don_hang SET TrangThai = ? WHERE idDH = ? AND TrangThai = ?", "iii", array($moi, $idDH, $don["TrangThai"]));
        if ($n <= 0) { $c->rollback(); return false; }
        if ((int)$moi === 4) $this->hoanKho($idDH);
        $c->commit();
        return true;
    }

    /* ===== ĐÁNH GIÁ ===== */
    function ListDanhGiaQT($hienThi = -1) {
        $sql = "SELECT dg.*, u.HoTen, u.Email, sp.TenSP FROM danh_gia dg
                JOIN users u ON dg.idUser = u.idUser JOIN san_pham sp ON dg.idSP = sp.idSP";
        if ($hienThi >= 0) return $this->fetchAll($sql . " WHERE dg.HienThi = ? ORDER BY dg.NgayTao DESC", "i", array($hienThi));
        return $this->fetchAll($sql . " ORDER BY dg.NgayTao DESC");
    }
    function DoiHienThiDanhGia($id) { return $this->execute("UPDATE danh_gia SET HienThi = 1 - HienThi WHERE idDG = ?", "i", array($id)); }
    function XoaDanhGia($id)        { return $this->execute("DELETE FROM danh_gia WHERE idDG = ?", "i", array($id)); }

    /* ===== BÁO CÁO DOANH THU (chỉ tính đơn Hoàn thành) ===== */
    function DoanhThuTheoThang($soThang) {
        $sql = "SELECT DATE_FORMAT(NgayDat, '%Y-%m') AS Thang, COUNT(*) AS SoDon, SUM(TongTien) AS DoanhThu
                FROM don_hang WHERE TrangThai = 3 AND NgayDat >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL ? MONTH)
                GROUP BY Thang ORDER BY Thang";
        $dl = array();
        foreach ($this->fetchAll($sql, "i", array($soThang - 1)) as $r) $dl[$r["Thang"]] = $r;
        $kq = array();                                     // đủ $soThang tháng, tháng không có đơn = 0
        for ($i = $soThang - 1; $i >= 0; $i--) {
            $t = date("Y-m", strtotime(date("Y-m-01") . " -$i month"));
            $kq[] = array("Thang" => $t, "SoDon" => (int)($dl[$t]["SoDon"] ?? 0), "DoanhThu" => (int)($dl[$t]["DoanhThu"] ?? 0));
        }
        return $kq;
    }
    function TongHopDoanhThu($tu, $den) {
        $sql = "SELECT COUNT(*) AS SoDon, COALESCE(SUM(TongTien),0) AS DoanhThu, COALESCE(SUM(PhiVC),0) AS PhiVC
                FROM don_hang WHERE TrangThai = 3 AND DATE(NgayDat) BETWEEN ? AND ?";
        $r = $this->fetchOne($sql, "ss", array($tu, $den));
        $h = $this->fetchOne("SELECT COUNT(*) AS n FROM don_hang WHERE TrangThai = 4 AND DATE(NgayDat) BETWEEN ? AND ?", "ss", array($tu, $den));
        $r["DonHuy"] = $h ? (int)$h["n"] : 0;
        $sl = $this->fetchOne("SELECT COALESCE(SUM(ct.SoLuong),0) AS n FROM chi_tiet_don_hang ct JOIN don_hang dh ON ct.idDH = dh.idDH
                               WHERE dh.TrangThai = 3 AND DATE(dh.NgayDat) BETWEEN ? AND ?", "ss", array($tu, $den));
        $r["SoSach"] = $sl ? (int)$sl["n"] : 0;
        return $r;
    }
    function TopBanChay($tu, $den, $soLuong) {
        $sql = "SELECT ct.idSP, ct.TenSP, SUM(ct.SoLuong) AS SL, SUM(ct.SoLuong * ct.DonGia) AS DoanhThu
                FROM chi_tiet_don_hang ct JOIN don_hang dh ON ct.idDH = dh.idDH
                WHERE dh.TrangThai = 3 AND DATE(dh.NgayDat) BETWEEN ? AND ?
                GROUP BY ct.idSP, ct.TenSP ORDER BY SL DESC, DoanhThu DESC LIMIT ?";
        return $this->fetchAll($sql, "ssi", array($tu, $den, $soLuong));
    }
    function DoanhThuTheoDanhMuc($tu, $den) {
        $sql = "SELECT dm.TenDM, SUM(ct.SoLuong) AS SL, SUM(ct.SoLuong * ct.DonGia) AS DoanhThu
                FROM chi_tiet_don_hang ct JOIN don_hang dh ON ct.idDH = dh.idDH
                JOIN san_pham sp ON ct.idSP = sp.idSP JOIN loai_san_pham l ON sp.idLoai = l.idLoai JOIN danh_muc dm ON l.idDM = dm.idDM
                WHERE dh.TrangThai = 3 AND DATE(dh.NgayDat) BETWEEN ? AND ?
                GROUP BY dm.idDM ORDER BY DoanhThu DESC";
        return $this->fetchAll($sql, "ss", array($tu, $den));
    }
}//class quantritin

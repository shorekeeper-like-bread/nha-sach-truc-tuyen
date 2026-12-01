<?php
/*
 * process.php - NƠI XỬ LÝ MỌI FORM POST của website (giống process.php trong bài đăng nhập của thầy):
 *   login | dangky | thoat | themgio / muangay | cap_nhat | xoa | xoa_tat_ca
 *   dathang | huydon | capnhat_tk | doimatkhau | danhgia
 * Các trang chỉ HIỂN THỊ; mọi thao tác ghi dữ liệu / session / cookie đều làm ở đây rồi header("location:...").
 */
ob_start();
require_once "includes/init.php";      // session_start() + $db = new dbcon + các hàm tiện ích

// Chỉ nhận POST + phải đúng CSRF token
if ($_SERVER["REQUEST_METHOD"] !== "POST") chuyen_trang("index.php");
if (!csrf_ok()) {
    flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    chuyen_trang("index.php");
}

/* ======================================================
   1. XỬ LÝ ĐĂNG NHẬP
   ====================================================== */
if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";
    $next  = safe_next($_POST["next"] ?? "");
    $dich  = "dangnhap.php" . ($next !== "index.php" ? "?next=" . urlencode($next) : "");

    $row = ($email !== "" && $pass !== "") ? $db->XuLyDangNhap($email) : null;   // lấy user theo email

    if ($row && password_verify($pass, $row["Password"]) && (int)$row["TrangThai"] !== 1) {
        flash_set("error", "Tài khoản này đã bị khóa. Vui lòng liên hệ cửa hàng để được hỗ trợ.");
        chuyen_trang($dich);
    }
    if ($row && password_verify($pass, $row["Password"])) {
        luu_dang_nhap($row);                               // lưu session (chống chiếm phiên bằng session_regenerate_id)

        // Ghi nhớ đăng nhập 7 ngày (cookie) nếu tick "Ghi nhớ"
        if (isset($_POST["rem"]) && $_POST["rem"] == "on") {
            $token = bin2hex(random_bytes(32));
            $db->LuuRememberToken($row["idUser"], hash("sha256", $token));
            set_remember_cookie($row["idUser"] . ":" . $token, time() + 60 * 60 * 24 * 7);
        }
        flash_set("success", "Đăng nhập thành công. Xin chào " . $row["HoTen"] . "!");
        chuyen_trang($next);
    }
    flash_set("error", "Email hoặc mật khẩu không đúng.");
    chuyen_trang($dich);
}

/* ======================================================
   2. XỬ LÝ ĐĂNG KÝ
   ====================================================== */
if (isset($_POST["dangky"])) {
    $hoTen = trim($_POST["hoten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $sdt   = trim($_POST["sdt"] ?? "");
    $mk    = $_POST["matkhau"] ?? "";
    $nl    = $_POST["nhaplai"] ?? "";
    $loi   = array();

    if (mb_strlen($hoTen) < 2 || mb_strlen($hoTen) > 100) $loi[] = "Họ tên phải từ 2 đến 100 ký tự.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $loi[] = "Email không hợp lệ.";
    elseif ($db->KiemTraEmail($email))                     $loi[] = "Email này đã được đăng ký.";
    if (!preg_match('/^0\d{9}$/', $sdt))                   $loi[] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    if (strlen($mk) < 6)                                   $loi[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    elseif ($mk !== $nl)                                   $loi[] = "Mật khẩu nhập lại không khớp.";

    if ($loi) {
        $_SESSION["old_dk"] = array("hoten" => $hoTen, "email" => $email, "sdt" => $sdt);
        flash_set("error", implode(" ", $loi));
        chuyen_trang("dangky.php");
    }
    $id = $db->DangKy($hoTen, $email, $sdt, password_hash($mk, PASSWORD_DEFAULT));
    if ($id > 0) {
        unset($_SESSION["old_dk"]);
        flash_set("success", "Đăng ký thành công! Vui lòng đăng nhập.");
        chuyen_trang("dangnhap.php");
    }
    flash_set("error", "Không thể tạo tài khoản, vui lòng thử lại.");
    chuyen_trang("dangky.php");
}

/* ======================================================
   3. XỬ LÝ ĐĂNG XUẤT (nút "Thoát")
   ====================================================== */
if (isset($_POST["thoat"])) {
    if (da_dang_nhap()) $db->XoaRememberToken($_SESSION["id"]);
    set_remember_cookie("", time() - 3600);                // xóa cookie ghi nhớ
    xoa_dang_nhap();
    session_regenerate_id(true);
    flash_set("success", "Bạn đã đăng xuất.");
    chuyen_trang("index.php");
}

/* ======================================================
   Từ đây trở xuống: GIỎ HÀNG, ĐẶT HÀNG, TÀI KHOẢN - bắt buộc đăng nhập
   ====================================================== */
$themGio = isset($_POST["themgio"]) || isset($_POST["muangay"]);
$hanhDong = $_POST["hanh_dong"] ?? "";

if (!da_dang_nhap()) {
    $idSP = (int)($_POST["idSP"] ?? 0);
    $next = $themGio && $idSP > 0 ? "chitiet.php?id=" . $idSP : "giohang.php";
    flash_set("warn", "Vui lòng đăng nhập để tiếp tục.");
    chuyen_trang("dangnhap.php?next=" . urlencode($next));
}
$idUser = (int)$_SESSION["id"];

/* ---- 4. THÊM VÀO GIỎ / MUA NGAY (từ trang chi tiết) ---- */
if ($themGio) {
    $idSP    = (int)($_POST["idSP"] ?? 0);
    $soLuong = (int)($_POST["soluong"] ?? 1);
    $sp = $idSP > 0 ? $db->GetSanPham($idSP) : null;

    if (!$sp || (int)$sp["HienThi"] !== 1) { flash_set("error", "Sản phẩm không tồn tại hoặc đã ngừng kinh doanh."); chuyen_trang("sanpham.php"); }
    if ((int)$sp["SoLuongTon"] <= 0)  { flash_set("error", "Sản phẩm đã hết hàng."); chuyen_trang("chitiet.php?id=" . $idSP); }

    $toiDa   = max(1, min(99, (int)$sp["SoLuongTon"]));
    $soLuong = max(1, min($soLuong, $toiDa));
    $db->ThemGioHang($idUser, $idSP, $soLuong, $toiDa);

    if (isset($_POST["muangay"])) chuyen_trang("giohang.php");
    flash_set("success", "Đã thêm \"" . $sp["TenSP"] . "\" vào giỏ hàng.");
    chuyen_trang("chitiet.php?id=" . $idSP);
}

/* ---- 5. GIỎ HÀNG: cập nhật số lượng / xóa 1 dòng / xóa tất cả ---- */
if ($hanhDong === "cap_nhat") {
    $db->CapNhatGioHang((int)($_POST["idGH"] ?? 0), $idUser, (int)($_POST["soluong"] ?? 1));
    chuyen_trang("giohang.php");
}
if ($hanhDong === "xoa") {
    $db->XoaGioHang((int)($_POST["idGH"] ?? 0), $idUser);
    flash_set("success", "Đã xóa sản phẩm khỏi giỏ hàng.");
    chuyen_trang("giohang.php");
}
if ($hanhDong === "xoa_tat_ca") {
    $db->XoaTatCaGioHang($idUser);
    flash_set("success", "Đã xóa toàn bộ giỏ hàng.");
    chuyen_trang("giohang.php");
}

/* ======================================================
   6. ĐẶT HÀNG (từ trang thanhtoan.php)
   ====================================================== */
if (isset($_POST["dathang"])) {
    $hoTen  = trim($_POST["hoten"] ?? "");
    $sdt    = trim($_POST["sdt"] ?? "");
    $diaChi = trim($_POST["diachi"] ?? "");
    $ghiChu = mb_substr(trim($_POST["ghichu"] ?? ""), 0, 500);
    $pt     = ($_POST["pttt"] ?? "COD") === "CK" ? "CK" : "COD";
    $loi = array();
    if (mb_strlen($hoTen) < 2 || mb_strlen($hoTen) > 100) $loi[] = "Họ tên người nhận phải từ 2 đến 100 ký tự.";
    if (!preg_match('/^0\d{9}$/', $sdt))                  $loi[] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    if (mb_strlen($diaChi) < 10 || mb_strlen($diaChi) > 255) $loi[] = "Địa chỉ nhận hàng phải từ 10 đến 255 ký tự.";
    if ($loi) {
        $_SESSION["old_tt"] = array("hoten" => $hoTen, "sdt" => $sdt, "diachi" => $diaChi, "ghichu" => $ghiChu, "pttt" => $pt);
        flash_set("error", implode(" ", $loi));
        chuyen_trang("thanhtoan.php");
    }
    $kq = $db->DatHang($idUser, $hoTen, $sdt, $diaChi, $ghiChu === "" ? null : $ghiChu, $pt);
    if (!$kq["ok"]) {
        $_SESSION["old_tt"] = array("hoten" => $hoTen, "sdt" => $sdt, "diachi" => $diaChi, "ghichu" => $ghiChu, "pttt" => $pt);
        flash_set("error", "Đặt hàng không thành công: " . $kq["loi"]);
        chuyen_trang("giohang.php");
    }
    unset($_SESSION["old_tt"]);
    flash_set("success", "Đặt hàng thành công! Mã đơn của bạn là " . $kq["MaDH"] . ".");
    chuyen_trang("donhang_ct.php?id=" . $kq["idDH"] . "&moi=1");
}

/* ---- 7. KHÁCH HỦY ĐƠN (chỉ khi còn Chờ xác nhận) ---- */
if (isset($_POST["huydon"])) {
    $idDH = (int)($_POST["idDH"] ?? 0);
    if ($db->HuyDonHangKhach($idDH, $idUser)) flash_set("success", "Đã hủy đơn hàng.");
    else flash_set("error", "Không hủy được: đơn đã được cửa hàng xác nhận hoặc không tồn tại.");
    chuyen_trang("donhang_ct.php?id=" . $idDH);
}

/* ---- 8. CẬP NHẬT THÔNG TIN CÁ NHÂN ---- */
if (isset($_POST["capnhat_tk"])) {
    $hoTen  = trim($_POST["hoten"] ?? "");
    $sdt    = trim($_POST["sdt"] ?? "");
    $diaChi = trim($_POST["diachi"] ?? "");
    $loi = array();
    if (mb_strlen($hoTen) < 2 || mb_strlen($hoTen) > 100) $loi[] = "Họ tên phải từ 2 đến 100 ký tự.";
    if (!preg_match('/^0\d{9}$/', $sdt))                  $loi[] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    if (mb_strlen($diaChi) > 255)                         $loi[] = "Địa chỉ tối đa 255 ký tự.";
    if ($loi) { flash_set("error", implode(" ", $loi)); chuyen_trang("taikhoan.php"); }
    $db->CapNhatThongTin($idUser, $hoTen, $sdt, $diaChi === "" ? null : $diaChi);
    $_SESSION["hoten"] = $hoTen;
    flash_set("success", "Đã cập nhật thông tin cá nhân.");
    chuyen_trang("taikhoan.php");
}

/* ---- 9. ĐỔI MẬT KHẨU ---- */
if (isset($_POST["doimatkhau"])) {
    $cu = $_POST["mkcu"] ?? ""; $moi = $_POST["mkmoi"] ?? ""; $nl = $_POST["nhaplai"] ?? "";
    $u = $db->GetUser($idUser);
    if (!$u || !password_verify($cu, $u["Password"])) flash_set("error", "Mật khẩu hiện tại không đúng.");
    elseif (strlen($moi) < 6)                         flash_set("error", "Mật khẩu mới phải có ít nhất 6 ký tự.");
    elseif ($moi !== $nl)                             flash_set("error", "Mật khẩu nhập lại không khớp.");
    else {
        $db->DoiMatKhau($idUser, password_hash($moi, PASSWORD_DEFAULT));
        set_remember_cookie("", time() - 3600);
        session_regenerate_id(true);
        flash_set("success", "Đã đổi mật khẩu.");
    }
    chuyen_trang("taikhoan.php#doimk");
}

/* ---- 10. ĐÁNH GIÁ SẢN PHẨM (chỉ khách đã nhận hàng) ---- */
if (isset($_POST["danhgia"])) {
    $idSP    = (int)($_POST["idSP"] ?? 0);
    $soSao   = (int)($_POST["sosao"] ?? 0);
    $noiDung = trim($_POST["noidung"] ?? "");
    $quayLai = "chitiet.php?id=" . $idSP . "#danhgia";
    if (!$db->DaMuaSanPham($idUser, $idSP))          flash_set("error", "Bạn chỉ có thể đánh giá sản phẩm đã mua và đã nhận hàng.");
    elseif ($db->DaDanhGia($idUser, $idSP))          flash_set("warn", "Bạn đã đánh giá sản phẩm này rồi.");
    elseif ($soSao < 1 || $soSao > 5)                flash_set("error", "Hãy chọn từ 1 đến 5 sao.");
    elseif (mb_strlen($noiDung) < 5 || mb_strlen($noiDung) > 1000) flash_set("error", "Nội dung đánh giá từ 5 đến 1000 ký tự.");
    elseif ($db->ThemDanhGia($idUser, $idSP, $soSao, $noiDung) > 0) flash_set("success", "Cảm ơn bạn đã đánh giá!");
    else flash_set("error", "Không gửi được đánh giá.");
    chuyen_trang($quayLai);
}

chuyen_trang("index.php");

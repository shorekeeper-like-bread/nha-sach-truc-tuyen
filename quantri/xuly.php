<?php
/* quantri/xuly.php - xử lý các THAO TÁC NHANH của admin (POST + CSRF), xong quay về trang trước:
   don_trangthai | user_khoa | sp_hienthi | sp_nhapkho | dg_hienthi */
ob_start();
$dung_quantri = true;
require_once "../includes/init.php";
$qt = $db;
$qt->checkLogin();

$back = "index.php?p=" . (preg_match('/^[a-z_]+$/', $_POST["back"] ?? "") ? $_POST["back"] : "dashboard");
if (!empty($_POST["back_id"])) $back .= "&id=" . (int)$_POST["back_id"];
// Giữ nguyên bộ lọc / trang đang xem (chỉ nhận chuỗi query an toàn bắt đầu bằng p=...)
$qs = $_POST["back_qs"] ?? "";
if (is_string($qs) && preg_match('/^p=[a-z_]+(&[A-Za-z0-9_]+=[A-Za-z0-9_%.+\-]*)*$/', $qs)) $back = "index.php?" . $qs;

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_ok()) {
    flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    chuyen_trang($back);
}
$viec = $_POST["viec"] ?? "";
$id   = (int)($_POST["id"] ?? 0);
$toi  = (int)$_SESSION["login_id"];

switch ($viec) {
    /* --- Đổi trạng thái đơn hàng theo đúng luồng --- */
    case "don_trangthai":
        $moi = (int)($_POST["trangthai"] ?? -1);
        if ($qt->CapNhatTrangThaiDon($id, $moi)) {
            $t = trang_thai_don($moi);
            flash_set("success", "Đã chuyển đơn sang \"" . $t[0] . "\"" . ($moi === 4 ? " và hoàn lại tồn kho." : "."));
        } else flash_set("error", "Không đổi được trạng thái (đơn không tồn tại hoặc chuyển trạng thái không hợp lệ).");
        break;

    /* --- Khóa / mở khóa tài khoản --- */
    case "user_khoa":
        $u = $qt->GetUser($id);
        if (!$u)                 flash_set("error", "Không tìm thấy người dùng.");
        elseif ($id === $toi)    flash_set("error", "Bạn không thể tự khóa tài khoản của chính mình.");
        elseif ((int)$u["VaiTro"] === 1 && (int)$u["TrangThai"] === 1 && $qt->DemAdminHoatDong() <= 1)
                                 flash_set("error", "Phải còn ít nhất 1 quản trị viên đang hoạt động.");
        else {
            $qt->DoiTrangThaiUser($id);
            flash_set("success", ((int)$u["TrangThai"] === 1 ? "Đã khóa" : "Đã mở khóa") . " tài khoản " . $u["Email"] . ".");
        }
        break;

    /* --- Ẩn / hiện sản phẩm trên website --- */
    case "sp_hienthi":
        if ($qt->DoiHienThiSanPham($id) > 0) flash_set("success", "Đã đổi trạng thái hiển thị của sản phẩm #" . $id . ".");
        else flash_set("error", "Không tìm thấy sản phẩm.");
        break;

    /* --- Nhập thêm hàng vào kho --- */
    case "sp_nhapkho":
        $sl = (int)($_POST["soluong"] ?? 0);
        if ($sl < 1 || $sl > 10000)          flash_set("error", "Số lượng nhập phải từ 1 đến 10000.");
        elseif ($qt->NhapKho($id, $sl) > 0)  flash_set("success", "Đã nhập thêm " . $sl . " sản phẩm vào kho (sản phẩm #" . $id . ").");
        else                                 flash_set("error", "Không nhập kho được.");
        break;

    /* --- Ẩn / hiện đánh giá --- */
    case "dg_hienthi":
        if ($qt->DoiHienThiDanhGia($id) > 0) flash_set("success", "Đã đổi trạng thái hiển thị của đánh giá.");
        else flash_set("error", "Không tìm thấy đánh giá.");
        break;

    default:
        flash_set("error", "Thao tác không hợp lệ.");
}
chuyen_trang($back);

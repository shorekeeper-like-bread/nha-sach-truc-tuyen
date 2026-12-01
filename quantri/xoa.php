<?php
/* quantri/xoa.php - xử lý XÓA danh mục / loại / sản phẩm / người dùng / đánh giá (gửi bằng POST + CSRF, không dùng link GET) */
ob_start();
$dung_quantri = true;
require_once "../includes/init.php";
$qt = $db;
$qt->checkLogin();

$back = "dashboard";
if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_ok()) {
    $kieu = $_POST["kieu"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $r = 0;
    if ($kieu === "danhmuc")      { $r = $qt->XoaDanhMuc($id); $back = "danhmuc_ds"; }
    elseif ($kieu === "loai")     { $r = $qt->XoaLoai($id);    $back = "loai_ds"; }
    elseif ($kieu === "sanpham")  { $r = $qt->XoaSanPham($id); $back = "sanpham_ds"; }
    elseif ($kieu === "danhgia")  { $r = $qt->XoaDanhGia($id); $back = "danhgia_ds"; }
    elseif ($kieu === "nguoidung") {
        $back = "nguoidung_ds";
        $u = $qt->GetUser($id);
        if ($id === (int)$_SESSION["login_id"]) $r = -4;
        elseif ($u && (int)$u["VaiTro"] === 1 && (int)$u["TrangThai"] === 1 && $qt->DemAdminHoatDong() <= 1) $r = -5;
        else $r = $qt->XoaUser($id);
    }
    else $r = -1;

    if ($r > 0)        flash_set("success", "Đã xóa thành công.");
    elseif ($r == -2)  flash_set("error", "Không xóa được vì vẫn còn dữ liệu thuộc mục này (loại / sản phẩm). Hãy xóa hoặc chuyển chúng trước.");
    elseif ($r == -3)  flash_set("error", $kieu === "sanpham"
                           ? "Không xóa được vì sản phẩm đã có trong đơn hàng. Hãy dùng nút \"Ẩn\" để ngừng bán."
                           : "Không xóa được vì tài khoản đã có đơn hàng. Hãy khóa tài khoản thay vì xóa.");
    elseif ($r == -4)  flash_set("error", "Bạn không thể tự xóa tài khoản đang đăng nhập.");
    elseif ($r == -5)  flash_set("error", "Phải còn ít nhất 1 quản trị viên đang hoạt động.");
    elseif ($r == 0)   flash_set("warn", "Không tìm thấy mục cần xóa.");
    else               flash_set("error", "Không xóa được, vui lòng thử lại.");
} else {
    flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
}
chuyen_trang("index.php?p=" . $back);

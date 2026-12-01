<?php /* loai_them.php - THÊM LOẠI SẢN PHẨM */
$dsDMChon = $qt->ListDanhMuc();
$v = array("TenLoai" => "", "idDM" => 0);
if (isset($_POST["TenLoai"])) {
    $v = array("TenLoai" => trim($_POST["TenLoai"]), "idDM" => (int)($_POST["idDM"] ?? 0));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    elseif (mb_strlen($v["TenLoai"]) < 2 || mb_strlen($v["TenLoai"]) > 100) flash_set("error", "Tên loại phải từ 2 đến 100 ký tự.");
    elseif ($v["idDM"] <= 0 || !$qt->GetDanhMuc($v["idDM"])) flash_set("error", "Hãy chọn danh mục hợp lệ.");
    elseif ($qt->ThemLoai($v["TenLoai"], $v["idDM"]) > 0) { flash_set("success", "Đã thêm loại sản phẩm."); chuyen_trang("index.php?p=loai_ds"); }
    else flash_set("error", "Không thêm được loại sản phẩm.");
    flash_show();
}
$tieuForm = "Thêm loại sản phẩm"; $nutLuu = "THÊM LOẠI";
require "_loai_form.php";

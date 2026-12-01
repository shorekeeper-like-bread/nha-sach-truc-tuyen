<?php /* danhmuc_them.php - THÊM DANH MỤC (xử lý POST ở đầu file) */
$v = array("TenDM" => "", "BieuTuong" => "fa-book");
if (isset($_POST["TenDM"])) {
    $v = array("TenDM" => trim($_POST["TenDM"]), "BieuTuong" => trim($_POST["BieuTuong"] ?? ""));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    elseif (mb_strlen($v["TenDM"]) < 2 || mb_strlen($v["TenDM"]) > 100) flash_set("error", "Tên danh mục phải từ 2 đến 100 ký tự.");
    elseif (!preg_match('/^fa-[a-z0-9-]{2,40}$/', $v["BieuTuong"])) flash_set("error", "Biểu tượng phải có dạng fa-ten-icon.");
    elseif ($qt->ThemDanhMuc($v["TenDM"], $v["BieuTuong"]) > 0) { flash_set("success", "Đã thêm danh mục."); chuyen_trang("index.php?p=danhmuc_ds"); }
    else flash_set("error", "Không thêm được danh mục.");
    flash_show();
}
$tieuForm = "Thêm danh mục"; $nutLuu = "THÊM DANH MỤC";
require "_danhmuc_form.php";

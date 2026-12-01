<?php /* danhmuc_sua.php - SỬA DANH MỤC (?p=danhmuc_sua&id=...) */
$id = (int)($_GET["id"] ?? 0);
$dm = $id > 0 ? $qt->GetDanhMuc($id) : null;
if (!$dm) { flash_set("error", "Không tìm thấy danh mục."); chuyen_trang("index.php?p=danhmuc_ds"); }
$v = array("TenDM" => $dm["TenDM"], "BieuTuong" => $dm["BieuTuong"]);
if (isset($_POST["TenDM"])) {
    $v = array("TenDM" => trim($_POST["TenDM"]), "BieuTuong" => trim($_POST["BieuTuong"] ?? ""));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    elseif (mb_strlen($v["TenDM"]) < 2 || mb_strlen($v["TenDM"]) > 100) flash_set("error", "Tên danh mục phải từ 2 đến 100 ký tự.");
    elseif (!preg_match('/^fa-[a-z0-9-]{2,40}$/', $v["BieuTuong"])) flash_set("error", "Biểu tượng phải có dạng fa-ten-icon.");
    elseif ($qt->SuaDanhMuc($id, $v["TenDM"], $v["BieuTuong"]) >= 0) { flash_set("success", "Đã cập nhật danh mục."); chuyen_trang("index.php?p=danhmuc_ds"); }
    else flash_set("error", "Không cập nhật được danh mục.");
    flash_show();
}
$tieuForm = "Sửa danh mục #" . $id; $nutLuu = "LƯU THAY ĐỔI";
require "_danhmuc_form.php";

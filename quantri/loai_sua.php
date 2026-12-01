<?php /* loai_sua.php - SỬA LOẠI SẢN PHẨM (?p=loai_sua&id=...) */
$id = (int)($_GET["id"] ?? 0);
$loai = $id > 0 ? $qt->GetLoai($id) : null;
if (!$loai) { flash_set("error", "Không tìm thấy loại sản phẩm."); chuyen_trang("index.php?p=loai_ds"); }
$dsDMChon = $qt->ListDanhMuc();
$v = array("TenLoai" => $loai["TenLoai"], "idDM" => (int)$loai["idDM"]);
if (isset($_POST["TenLoai"])) {
    $v = array("TenLoai" => trim($_POST["TenLoai"]), "idDM" => (int)($_POST["idDM"] ?? 0));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    elseif (mb_strlen($v["TenLoai"]) < 2 || mb_strlen($v["TenLoai"]) > 100) flash_set("error", "Tên loại phải từ 2 đến 100 ký tự.");
    elseif ($v["idDM"] <= 0 || !$qt->GetDanhMuc($v["idDM"])) flash_set("error", "Hãy chọn danh mục hợp lệ.");
    elseif ($qt->SuaLoai($id, $v["TenLoai"], $v["idDM"]) >= 0) { flash_set("success", "Đã cập nhật loại sản phẩm."); chuyen_trang("index.php?p=loai_ds"); }
    else flash_set("error", "Không cập nhật được loại sản phẩm.");
    flash_show();
}
$tieuForm = "Sửa loại sản phẩm #" . $id; $nutLuu = "LƯU THAY ĐỔI";
require "_loai_form.php";

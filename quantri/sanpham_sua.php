<?php /* sanpham_sua.php - SỬA SẢN PHẨM (?p=sanpham_sua&id=...) */
$id = (int)($_GET["id"] ?? 0);
$sp = $id > 0 ? $qt->GetSanPham($id) : null;
if (!$sp) { flash_set("error", "Không tìm thấy sản phẩm."); chuyen_trang("index.php?p=sanpham_ds"); }
$dsLoaiChon = $qt->ListLoai();
$v = array("TenSP" => $sp["TenSP"], "MaHang" => $sp["MaHang"], "idLoai" => (int)$sp["idLoai"], "TacGia" => (string)$sp["TacGia"],
           "NhaXuatBan" => (string)$sp["NhaXuatBan"], "NamXB" => (string)$sp["NamXB"], "SoTrang" => (string)$sp["SoTrang"],
           "GiaGoc" => $sp["GiaGoc"], "PhanTramGiam" => $sp["PhanTramGiam"], "SoLuongTon" => $sp["SoLuongTon"],
           "UrlHinh" => $sp["UrlHinh"], "MoTa" => (string)$sp["MoTa"]);
if (isset($_POST["TenSP"])) {
    $v = array_merge($v, array_map("trim", array_map("strval", array_intersect_key($_POST, $v))));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    else {
        // Ô "đường dẫn ảnh" đang chứa ảnh cũ nên coi như không đổi nếu giống ảnh cũ
        $d = $qt->ChuanHoaSanPham($_POST, $loi, $sp["UrlHinh"]);
        if ($loi) flash_set("error", implode(" ", $loi));
        elseif ($qt->SuaSanPham($id, $d) >= 0) { flash_set("success", "Đã cập nhật sản phẩm."); chuyen_trang("index.php?p=sanpham_ds"); }
        else flash_set("error", "Không cập nhật được sản phẩm.");
    }
    flash_show();
}
$tieuForm = "Sửa sản phẩm #" . $id; $nutLuu = "LƯU THAY ĐỔI";
require "_sanpham_form.php";

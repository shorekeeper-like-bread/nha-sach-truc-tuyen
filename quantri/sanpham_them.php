<?php /* sanpham_them.php - THÊM SẢN PHẨM */
$dsLoaiChon = $qt->ListLoai();
$v = array("TenSP" => "", "MaHang" => "", "idLoai" => 0, "TacGia" => "", "NhaXuatBan" => "", "NamXB" => "", "SoTrang" => "",
           "GiaGoc" => "", "PhanTramGiam" => 0, "SoLuongTon" => 10, "UrlHinh" => "", "MoTa" => "");
if (isset($_POST["TenSP"])) {
    $v = array_merge($v, array_map("trim", array_map("strval", array_intersect_key($_POST, $v))));
    if (!csrf_ok()) flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
    else {
        $d = $qt->ChuanHoaSanPham($_POST, $loi, "");
        if ($loi) flash_set("error", implode(" ", $loi));
        elseif ($qt->ThemSanPham($d) > 0) { flash_set("success", "Đã thêm sản phẩm."); chuyen_trang("index.php?p=sanpham_ds"); }
        else flash_set("error", "Không thêm được sản phẩm.");
    }
    flash_show();
}
$tieuForm = "Thêm sản phẩm"; $nutLuu = "THÊM SẢN PHẨM";
require "_sanpham_form.php";

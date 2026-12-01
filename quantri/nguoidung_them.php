<?php /* nguoidung_them.php - THÊM NGƯỜI DÙNG (admin tạo tài khoản khách hoặc quản trị viên) */
$v = array("HoTen" => "", "Email" => "", "SoDienThoai" => "", "DiaChi" => "", "VaiTro" => 0, "TrangThai" => 1);
if (isset($_POST["HoTen"])) {
    foreach ($v as $k => $x) if (isset($_POST[$k])) $v[$k] = trim((string)$_POST[$k]);
    $mk = $_POST["MatKhau"] ?? "";
    $loi = array();
    if (!csrf_ok())                                               $loi[] = "Phiên làm việc đã hết hạn, vui lòng thử lại.";
    if (mb_strlen($v["HoTen"]) < 2 || mb_strlen($v["HoTen"]) > 100) $loi[] = "Họ tên phải từ 2 đến 100 ký tự.";
    if (!filter_var($v["Email"], FILTER_VALIDATE_EMAIL))         $loi[] = "Email không hợp lệ.";
    elseif ($qt->KiemTraEmail($v["Email"]))                       $loi[] = "Email này đã được dùng.";
    if (!preg_match('/^0\d{9}$/', $v["SoDienThoai"]))             $loi[] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    if (mb_strlen($v["DiaChi"]) > 255)                            $loi[] = "Địa chỉ tối đa 255 ký tự.";
    if (strlen($mk) < 6)                                          $loi[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    $vaiTro = (int)$v["VaiTro"] === 1 ? 1 : 0;
    $trangThai = (int)$v["TrangThai"] === 0 ? 0 : 1;
    if ($loi) flash_set("error", implode(" ", $loi));
    else {
        $id = $qt->ThemUser($v["HoTen"], $v["Email"], $v["SoDienThoai"], $v["DiaChi"] === "" ? null : $v["DiaChi"],
                            password_hash($mk, PASSWORD_DEFAULT), $vaiTro, $trangThai);
        if ($id > 0) { flash_set("success", "Đã thêm người dùng " . $v["Email"] . "."); chuyen_trang("index.php?p=nguoidung_ds"); }
        flash_set("error", "Không thêm được người dùng.");
    }
    flash_show();
}
$laThem = true; $laToi = false; $tieuForm = "Thêm người dùng";
require "_nguoidung_form.php";

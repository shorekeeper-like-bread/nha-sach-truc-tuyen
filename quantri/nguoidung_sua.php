<?php /* nguoidung_sua.php - SỬA NGƯỜI DÙNG: thông tin, PHÂN QUYỀN (vai trò), khóa/mở, đặt lại mật khẩu */
$id = (int)($_GET["id"] ?? 0);
$u  = $id > 0 ? $qt->GetUser($id) : null;
if (!$u) { flash_set("error", "Không tìm thấy người dùng."); chuyen_trang("index.php?p=nguoidung_ds"); }
$laToi = ($id === (int)$_SESSION["login_id"]);
$v = array("HoTen" => $u["HoTen"], "Email" => $u["Email"], "SoDienThoai" => $u["SoDienThoai"], "DiaChi" => (string)$u["DiaChi"],
           "VaiTro" => (int)$u["VaiTro"], "TrangThai" => (int)$u["TrangThai"]);
if (isset($_POST["HoTen"])) {
    foreach (array("HoTen", "SoDienThoai", "DiaChi", "VaiTro", "TrangThai") as $k) if (isset($_POST[$k])) $v[$k] = trim((string)$_POST[$k]);
    if ($laToi) { $v["VaiTro"] = 1; $v["TrangThai"] = 1; }               // không cho tự hạ quyền / tự khóa
    $vaiTro = (int)$v["VaiTro"] === 1 ? 1 : 0;
    $trangThai = (int)$v["TrangThai"] === 0 ? 0 : 1;
    $mk = $_POST["MatKhau"] ?? "";
    $loi = array();
    if (!csrf_ok())                                               $loi[] = "Phiên làm việc đã hết hạn, vui lòng thử lại.";
    if (mb_strlen($v["HoTen"]) < 2 || mb_strlen($v["HoTen"]) > 100) $loi[] = "Họ tên phải từ 2 đến 100 ký tự.";
    if (!preg_match('/^0\d{9}$/', $v["SoDienThoai"]))             $loi[] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    if (mb_strlen($v["DiaChi"]) > 255)                            $loi[] = "Địa chỉ tối đa 255 ký tự.";
    if ($mk !== "" && strlen($mk) < 6)                            $loi[] = "Mật khẩu mới phải có ít nhất 6 ký tự.";
    // Hạ quyền / khóa admin cuối cùng đang hoạt động thì hệ thống sẽ không còn ai quản trị
    $dangLaAdminHD = (int)$u["VaiTro"] === 1 && (int)$u["TrangThai"] === 1;
    if ($dangLaAdminHD && ($vaiTro !== 1 || $trangThai !== 1) && $qt->DemAdminHoatDong() <= 1)
        $loi[] = "Phải còn ít nhất 1 quản trị viên đang hoạt động.";
    if ($loi) flash_set("error", implode(" ", $loi));
    elseif ($qt->SuaUser($id, $v["HoTen"], $v["SoDienThoai"], $v["DiaChi"] === "" ? null : $v["DiaChi"], $vaiTro, $trangThai) >= 0) {
        if ($mk !== "") $qt->DoiMatKhau($id, password_hash($mk, PASSWORD_DEFAULT));
        flash_set("success", "Đã cập nhật người dùng " . $u["Email"] . ($mk !== "" ? " (đã đặt lại mật khẩu)" : "") . ".");
        chuyen_trang("index.php?p=nguoidung_ds");
    } else flash_set("error", "Không cập nhật được người dùng.");
    flash_show();
}
$laThem = false; $tieuForm = "Sửa người dùng #" . $id;
require "_nguoidung_form.php";

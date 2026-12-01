<?php
/* quantri/thoat.php - ĐĂNG XUẤT (nhận POST + CSRF để trang khác không tự đăng xuất admin được bằng 1 đường link) */
ob_start();
$dung_quantri = true;
require_once "../includes/init.php";
if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_ok()) {
    xoa_dang_nhap();
    set_remember_cookie("", time() - 3600);
    unset($_SESSION["back"]);
    session_regenerate_id(true);
    flash_set("success", "Bạn đã đăng xuất.");
}
chuyen_trang("login.php");

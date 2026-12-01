<?php
/* quantri/login.php - ĐĂNG NHẬP QUẢN TRỊ (xử lý POST ngay ở đầu trang, giống login.php của thầy) */
ob_start();
$dung_quantri = true;
require_once "../includes/init.php";
$qt = $db;

if (!empty($_SESSION["login_id"]) && ($_SESSION["login_level"] ?? 0) == 1) chuyen_trang("index.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_ok()) {
        flash_set("error", "Phiên làm việc đã hết hạn, vui lòng thử lại.");
        chuyen_trang("login.php");
    }
    $kq = $qt->thongtinuser($_POST["email"] ?? "", $_POST["password"] ?? "");
    if ($kq) {                                              // Thành công
        luu_dang_nhap($kq);          // lưu cả phiên quản trị (login_*) và phiên mua hàng (id, hoten) - xem includes/init.php
        $back = $_SESSION["back"] ?? "";
        unset($_SESSION["back"]);
        if (preg_match('#^/[^/\\\\\r\n][^\r\n]*$#', $back)) chuyen_trang($back);
        chuyen_trang("index.php");
    }
    flash_set("error", "Sai email hoặc mật khẩu, tài khoản bị khóa, hoặc không có quyền quản trị.");   // Thất bại
    chuyen_trang("login.php");
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng nhập quản trị - Nhà Sách</title>
<link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
<link rel="stylesheet" href="../assets/fonts.css">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="wrap" style="padding-top:60px">
  <?php flash_show(); ?>
  <div class="card auth">
    <div class="side">
      <i class="fa-solid fa-book-open-reader"></i>
      <h2>Quản trị Nhà Sách</h2>
      <p>Khu vực dành cho quản trị viên.</p>
    </div>
    <form method="post" action="login.php">
      <h3>Đăng nhập</h3>
      <?php echo csrf_field(); ?>
      <div class="fg"><label for="email">Email</label><input type="email" id="email" name="email" required autocomplete="username"></div>
      <div class="fg"><label for="password">Mật khẩu</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
      <button type="submit" class="btn p w">Đăng nhập</button>
      <p class="sw"><a href="../index.php">&laquo; Về website</a></p>
    </form>
  </div>
</main>
</body>
</html>

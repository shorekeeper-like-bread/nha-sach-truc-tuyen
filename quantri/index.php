<?php
/*
 * quantri/index.php - TRANG LAYOUT của phần quản trị (giống quantri/index.php?p=... trong bài của thầy).
 * Vùng nội dung được quyết định bởi tham số ?p= ; menu nằm ở menu.php.
 */
ob_start();                                   // để các trang con còn dùng header() chuyển trang được
$dung_quantri = true;                         // init.php sẽ tạo $db = new quantritin
require_once "../includes/init.php";
$qt = $db;
$qt->checkLogin();                            // chuyển qua login.php nếu chưa đăng nhập hoặc không là admin

$cacTrang = array(                            // p => array(file nhúng, tiêu đề)
    "dashboard"    => array("dashboard.php",    "Tổng quan"),
    "danhmuc_ds"   => array("danhmuc_ds.php",   "Danh sách danh mục"),
    "danhmuc_them" => array("danhmuc_them.php", "Thêm danh mục"),
    "danhmuc_sua"  => array("danhmuc_sua.php",  "Sửa danh mục"),
    "loai_ds"      => array("loai_ds.php",      "Danh sách loại sản phẩm"),
    "loai_them"    => array("loai_them.php",    "Thêm loại sản phẩm"),
    "loai_sua"     => array("loai_sua.php",     "Sửa loại sản phẩm"),
    "sanpham_ds"   => array("sanpham_ds.php",   "Danh sách sản phẩm"),
    "sanpham_them" => array("sanpham_them.php", "Thêm sản phẩm"),
    "sanpham_sua"  => array("sanpham_sua.php",  "Sửa sản phẩm"),
    "donhang_ds"   => array("donhang_ds.php",   "Quản lý đơn hàng"),
    "donhang_ct"   => array("donhang_ct.php",   "Chi tiết đơn hàng"),
    "nguoidung_ds"   => array("nguoidung_ds.php",   "Người dùng & phân quyền"),
    "nguoidung_them" => array("nguoidung_them.php", "Thêm người dùng"),
    "nguoidung_sua"  => array("nguoidung_sua.php",  "Sửa người dùng"),
    "danhgia_ds"   => array("danhgia_ds.php",   "Đánh giá sản phẩm"),
    "baocao"       => array("baocao.php",       "Báo cáo doanh thu"),
);
$p = $_GET["p"] ?? "dashboard";
if (!isset($cacTrang[$p])) $p = "dashboard";
$tieuTrang = $cacTrang[$p][1];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo h($tieuTrang); ?> - Quản trị Nhà Sách</title>
<link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
<link rel="stylesheet" href="../assets/fonts.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="ad">
  <aside class="ad-side">
    <div class="ad-brand"><i class="fa-solid fa-book-open-reader"></i> QUẢN TRỊ NHÀ SÁCH</div>
    <div class="ad-user"><b><?php echo h($_SESSION["login_hoten"]); ?></b><?php echo h($_SESSION["login_email"]); ?></div>
    <?php require "menu.php"; ?>
  </aside>
  <div class="ad-main">
    <div class="ad-top"><span><?php echo h($tieuTrang); ?></span><a href="../index.php"><i class="fa-solid fa-arrow-up-right-from-square"></i> Xem website</a></div>
    <div class="ad-body">
      <?php flash_show(); ?>
      <?php require $cacTrang[$p][0]; ?>
    </div>
  </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>

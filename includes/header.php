<?php
/* header.php - phần đầu dùng chung. Trước khi include cần có: require "includes/init.php"; $tieuDe = "..."; */
$dsDM = $db->ListDanhMuc();                       // danh mục cho thanh menu
$tuKhoaHeader = isset($_GET["q"]) ? trim($_GET["q"]) : "";
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo h($tieuDe); ?> - Nhà Sách</title>
<link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
<link rel="stylesheet" href="assets/fonts.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="hd"><div class="wrap hd-in">
  <a class="logo" href="index.php"><i class="fa-solid fa-book-open-reader"></i><span>Nhà Sách<small>trực tuyến</small></span></a>
  <form class="search" action="sanpham.php" method="get">
    <input type="text" name="q" value="<?php echo h($tuKhoaHeader); ?>" placeholder="Tìm sách, tác giả, văn phòng phẩm" maxlength="100">
    <button aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass"></i></button>
  </form>
  <nav class="hd-act">
    <?php if (da_dang_nhap()) { ?>
      <div class="acc">
        <button type="button" class="acc-btn" aria-haspopup="true"><i class="fa-regular fa-user"></i> Xin chào, <b><?php echo h($_SESSION["hoten"]); ?></b> <i class="fa-solid fa-angle-down"></i></button>
        <div class="acc-menu">
          <a href="taikhoan.php"><i class="fa-regular fa-id-card"></i> Tài khoản của tôi</a>
          <a href="donhang.php"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a>
          <?php if (la_admin()) { ?><a href="quantri/index.php" class="adm"><i class="fa-solid fa-gauge"></i> Trang quản trị</a><?php } ?>
        </div>
      </div>
      <form action="process.php" method="post" class="inline">
        <?php echo csrf_field(); ?>
        <button type="submit" name="thoat" class="linkbtn"><i class="fa-solid fa-right-from-bracket"></i> Thoát</button>
      </form>
    <?php } else { ?>
      <a href="dangnhap.php"><i class="fa-regular fa-user"></i> Đăng nhập</a>
      <a href="dangky.php">Đăng ký</a>
    <?php } ?>
    <a class="cart" href="giohang.php" aria-label="Giỏ hàng"><i class="fa-solid fa-cart-shopping"></i><?php if ($soGioHang > 0) { ?><b><?php echo (int)$soGioHang; ?></b><?php } ?></a>
  </nav>
</div></header>
<div class="sub"><div class="wrap">
  <a href="index.php" class="<?php echo ($trang ?? "") === "home" ? "on" : ""; ?>">Trang chủ</a>
  <?php foreach ($dsDM as $dm) { ?>
    <a href="danhmuc.php?id=<?php echo (int)$dm["idDM"]; ?>" class="<?php echo (($trang ?? "") === "dm" && (int)($idDMDangXem ?? 0) === (int)$dm["idDM"]) ? "on" : ""; ?>"><?php echo h($dm["TenDM"]); ?></a>
  <?php } ?>
  <a href="sanpham.php" class="<?php echo ($trang ?? "") === "sp" ? "on" : ""; ?>">Tất cả sản phẩm</a>
</div></div>
<main class="wrap">
<?php flash_show(); ?>

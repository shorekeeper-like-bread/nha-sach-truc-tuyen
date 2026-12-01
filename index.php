<?php
/* index.php - TRANG CHỦ (công khai, không bắt buộc đăng nhập).
   Trình bày theo kiểu Lab 2: mỗi danh mục hiện 5 sản phẩm nổi bật. */
require_once "includes/init.php";

$dsBanChay  = $db->ListSanPhamBanChay(10);
$dsGoiY     = $db->ListSanPhamNgauNhien(5);

$tieuDe = "Trang chủ";
$trang = "home";
$idDMDangXem = 0;
include "includes/header.php";
?>
<div class="home">
  <aside class="card cats">
    <h3>Danh mục</h3>
    <ul>
      <?php foreach ($dsDM as $dm) { ?>
        <li><a href="danhmuc.php?id=<?php echo (int)$dm["idDM"]; ?>"><i class="fa-solid <?php echo h($dm["BieuTuong"]); ?>"></i> <?php echo h($dm["TenDM"]); ?> <small>(<?php echo (int)$dm["SoSP"]; ?>)</small></a></li>
      <?php } ?>
      <li><a href="sanpham.php"><i class="fa-solid fa-layer-group"></i> Tất cả sản phẩm</a></li>
    </ul>
  </aside>
  <section class="hero">
    <h1>Mỗi cuốn sách là một chuyến đi</h1>
    <p>Hàng nghìn đầu sách giảm đến 40%, giao nhanh trong ngày tại TP.HCM.</p>
    <a class="btn p" href="sanpham.php">Mua sắm ngay</a>
    <i class="fa-solid fa-book-open"></i>
  </section>
</div>

<section class="card sec">
  <div class="sec-h"><i class="fa-solid fa-chart-line"></i><h2>Xu hướng mua sắm</h2><a class="more" href="sanpham.php">Xem tất cả <i class="fa-solid fa-angle-right"></i></a></div>
  <div class="grid">
    <?php foreach ($dsBanChay as $row) { $badge = "Bán chạy"; include "includes/card.php"; } ?>
  </div>
</section>

<?php foreach ($dsDM as $dm) {
    $dsNoiBat = $db->ListSanPhamNoiBatTheoDM($dm["idDM"], 5);
    if (count($dsNoiBat) == 0) continue;
?>
<section class="card sec">
  <div class="sec-h"><i class="fa-solid <?php echo h($dm["BieuTuong"]); ?>"></i><h2><?php echo h($dm["TenDM"]); ?></h2>
    <a class="more" href="danhmuc.php?id=<?php echo (int)$dm["idDM"]; ?>">Xem tất cả <i class="fa-solid fa-angle-right"></i></a></div>
  <div class="grid">
    <?php foreach ($dsNoiBat as $row) { $badge = ""; include "includes/card.php"; } ?>
  </div>
</section>
<?php } ?>

<section class="card sec">
  <div class="sec-h g"><i class="fa-solid fa-wand-magic-sparkles"></i><h2>Gợi ý cho bạn</h2></div>
  <div class="grid">
    <?php foreach ($dsGoiY as $row) { $badge = ""; include "includes/card.php"; } ?>
  </div>
</section>
<?php include "includes/footer.php"; ?>

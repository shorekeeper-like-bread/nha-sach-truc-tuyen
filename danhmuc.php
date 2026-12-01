<?php
/* danhmuc.php - TRANG DANH MỤC (xem tất cả hoặc ?id=<idDM>) */
require_once "includes/init.php";

$idDM = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$dmChon = null;
if ($idDM > 0) {
    $dmChon = $db->GetDanhMuc($idDM);
    if (!$dmChon) { http_response_code(404); }
}
$tieuDe = $dmChon ? $dmChon["TenDM"] : "Danh mục sản phẩm";
$trang = "dm";
$idDMDangXem = $dmChon ? $idDM : 0;

include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / <?php echo $dmChon ? '<a href="danhmuc.php">Danh mục</a> / ' . h($dmChon["TenDM"]) : "Danh mục"; ?></nav>

<?php if ($idDM > 0 && !$dmChon) { ?>
  <div class="card pad empty"><i class="fa-regular fa-face-frown"></i><p>Không tìm thấy danh mục này.</p><a class="btn p" href="danhmuc.php">Xem tất cả danh mục</a></div>
<?php } else { ?>
  <h1 class="t"><?php echo h($tieuDe); ?></h1>
  <?php
  foreach ($dsDM as $dm) {
      if ($dmChon && (int)$dm["idDM"] !== $idDM) continue;     // đang xem 1 danh mục thì bỏ qua các danh mục khác
      $dsLoai = $db->ListLoaiTheoDanhMuc($dm["idDM"]);
  ?>
    <section class="card sec">
      <div class="sec-h">
        <i class="fa-solid <?php echo h($dm["BieuTuong"]); ?>"></i>
        <h2><?php echo h($dm["TenDM"]); ?></h2>
        <span class="count"><?php echo (int)$dm["SoSP"]; ?> sản phẩm</span>
        <a class="more" href="sanpham.php?dm=<?php echo (int)$dm["idDM"]; ?>">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
      </div>
      <div class="loai-grid">
        <?php foreach ($dsLoai as $loai) { ?>
          <a class="loai" href="sanpham.php?loai=<?php echo (int)$loai["idLoai"]; ?>">
            <b><?php echo h($loai["TenLoai"]); ?></b>
            <span><?php echo (int)$loai["SoSP"]; ?> sản phẩm</span>
          </a>
        <?php } ?>
      </div>
    </section>
  <?php } ?>

  <?php if ($dmChon) { $dsNoiBat = $db->ListSanPhamNoiBatTheoDM($idDM, 5); ?>
    <section class="card sec">
      <div class="sec-h g"><i class="fa-solid fa-fire"></i><h2>Nổi bật trong <?php echo h($dmChon["TenDM"]); ?></h2></div>
      <div class="grid">
        <?php foreach ($dsNoiBat as $row) { $badge = ""; include "includes/card.php"; } ?>
      </div>
    </section>
  <?php } ?>
<?php } ?>
<?php include "includes/footer.php"; ?>

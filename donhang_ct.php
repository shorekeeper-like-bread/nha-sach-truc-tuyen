<?php
/* donhang_ct.php - CHI TIẾT 1 ĐƠN HÀNG (?id=<idDH>).
   Chỉ hiện khi đơn thuộc về người đang đăng nhập (GetDonHang có điều kiện idUser) -> không xem được đơn của người khác. */
require_once "includes/init.php";
if (!da_dang_nhap()) {
    flash_set("warn", "Vui lòng đăng nhập để xem đơn hàng.");
    chuyen_trang("dangnhap.php?next=" . urlencode("donhang.php"));
}

$idDH = (int)($_GET["id"] ?? 0);
$don = $idDH > 0 ? $db->GetDonHang($idDH, $_SESSION["id"]) : null;
if (!$don) http_response_code(404);
$dsCT = $don ? $db->ListChiTietDon($idDH) : array();

$tieuDe = $don ? "Đơn hàng " . $don["MaDH"] : "Không tìm thấy đơn hàng";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / <a href="donhang.php">Đơn hàng của tôi</a> / Chi tiết</nav>
<?php if (!$don) { ?>
  <div class="card pad empty"><i class="fa-regular fa-face-frown"></i><p>Không tìm thấy đơn hàng.</p><a class="btn p" href="donhang.php">Về danh sách đơn</a></div>
<?php } else { $tt = (int)$don["TrangThai"]; ?>
<div class="ad-head2">
  <h1 class="t">Đơn hàng <?php echo h($don["MaDH"]); ?> <?php echo badge_don($tt); ?></h1>
  <?php if ($tt === 0) { ?>
    <form action="process.php" method="post" data-confirm="Bạn chắc chắn muốn hủy đơn hàng này?">
      <?php echo csrf_field(); ?><input type="hidden" name="idDH" value="<?php echo (int)$don["idDH"]; ?>">
      <button type="submit" name="huydon" class="btn"><i class="fa-solid fa-xmark"></i> Hủy đơn</button>
    </form>
  <?php } ?>
</div>

<?php if ($tt !== 4) { ?>
<div class="card pad steps">
  <?php $buoc = array("Đặt hàng", "Xác nhận", "Đang giao", "Hoàn thành");
  foreach ($buoc as $i => $ten) { ?>
    <div class="step <?php echo $tt >= $i ? "done" : ""; ?>"><span><?php echo $i + 1; ?></span><?php echo h($ten); ?></div>
  <?php } ?>
</div>
<?php } ?>

<div class="cl">
  <section class="card pad">
    <h2 class="ct">Sản phẩm</h2>
    <?php foreach ($dsCT as $ct) { ?>
      <div class="mini big">
        <img src="<?php echo h($ct["UrlHinh"]); ?>" alt="">
        <span><a href="chitiet.php?id=<?php echo (int)$ct["idSP"]; ?>"><?php echo h($ct["TenSP"]); ?></a>
          <small><?php echo money($ct["DonGia"]); ?> x <?php echo (int)$ct["SoLuong"]; ?></small></span>
        <b><?php echo money($ct["DonGia"] * $ct["SoLuong"]); ?></b>
      </div>
    <?php } ?>
    <?php if ($tt === 3) { ?><p class="hint" style="margin-top:12px"><i class="fa-regular fa-star"></i> Đơn đã hoàn thành, bạn có thể vào trang sản phẩm để viết đánh giá.</p><?php } ?>
  </section>
  <aside class="card pad sum">
    <h2 class="ct">Thông tin giao hàng</h2>
    <p><b><?php echo h($don["HoTenNhan"]); ?></b> · <?php echo h($don["SoDienThoai"]); ?></p>
    <p class="hint"><?php echo h($don["DiaChi"]); ?></p>
    <?php if (!empty($don["GhiChu"])) { ?><p class="hint">Ghi chú: <?php echo h($don["GhiChu"]); ?></p><?php } ?>
    <p class="hint">Đặt lúc: <?php echo date("d/m/Y H:i", strtotime($don["NgayDat"])); ?></p>
    <p class="hint">Thanh toán: <?php echo $don["PhuongThucTT"] === "CK" ? "Chuyển khoản" : "Khi nhận hàng (COD)"; ?></p>
    <?php if ($don["PhuongThucTT"] === "CK" && $tt === 0) { ?>
      <div class="alert warn" style="margin-top:10px">Chuyển khoản <b><?php echo money($don["TongTien"]); ?></b> tới STK 0123 456 789 (Vietcombank - NHA SACH TRUC TUYEN), nội dung: <b><?php echo h($don["MaDH"]); ?></b></div>
    <?php } ?>
    <div class="r" style="margin-top:14px"><span>Tạm tính</span><span><?php echo money($don["TamTinh"]); ?></span></div>
    <div class="r"><span>Phí vận chuyển</span><span><?php echo (int)$don["PhiVC"] > 0 ? money($don["PhiVC"]) : "Miễn phí"; ?></span></div>
    <div class="r tot"><span>Tổng cộng</span><b><?php echo money($don["TongTien"]); ?></b></div>
    <a class="btn w" href="donhang.php">&laquo; Danh sách đơn hàng</a>
  </aside>
</div>
<?php } ?>
<?php include "includes/footer.php"; ?>

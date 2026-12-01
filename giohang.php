<?php
/* giohang.php - TRANG GIỎ HÀNG (dữ liệu lấy từ bảng gio_hang theo user đang đăng nhập;
   các nút +/-/xóa gửi sang process.php với hanh_dong = cap_nhat | xoa | xoa_tat_ca) */
require_once "includes/init.php";
if (!da_dang_nhap()) {
    flash_set("warn", "Vui lòng đăng nhập để xem giỏ hàng.");
    chuyen_trang("dangnhap.php?next=" . urlencode("giohang.php"));
}

$dsGio = $db->ListGioHang($_SESSION["id"]);
$tamTinh = 0;
foreach ($dsGio as $r) $tamTinh += giaBan($r) * (int)$r["SoLuong"];
$phiVC   = phi_van_chuyen($tamTinh);
$tongCong = $tamTinh + $phiVC;

$tieuDe = "Giỏ hàng";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / Giỏ hàng</nav>
<h1 class="t">Giỏ hàng của bạn</h1>

<div class="cl">
  <section class="card pad">
  <?php if (count($dsGio) == 0) { ?>
    <div class="empty"><i class="fa-solid fa-cart-shopping"></i><p>Giỏ hàng đang trống.</p><a class="btn p" href="sanpham.php">Tiếp tục mua sắm</a></div>
  <?php } else { ?>
    <?php foreach ($dsGio as $r) {
        $toiDa = max(1, min(99, (int)$r["SoLuongTon"]));
    ?>
    <div class="ci">
      <a class="cov" href="chitiet.php?id=<?php echo (int)$r["idSP"]; ?>"><img src="<?php echo h($r["UrlHinh"]); ?>" alt="<?php echo h($r["TenSP"]); ?>"></a>
      <div>
        <a href="chitiet.php?id=<?php echo (int)$r["idSP"]; ?>"><b><?php echo h($r["TenSP"]); ?></b></a><br>
        <?php if (!empty($r["TacGia"])) { ?><small><?php echo h($r["TacGia"]); ?></small><br><?php } ?>
        <span class="now"><?php echo money(giaBan($r)); ?></span>
        <?php if ($r["PhanTramGiam"] > 0) { ?><span class="old"><?php echo money($r["GiaGoc"]); ?></span><?php } ?>
        <?php if ((int)$r["HienThi"] !== 1) { ?><br><span class="warn-txt"><i class="fa-solid fa-triangle-exclamation"></i> Sản phẩm đã ngừng kinh doanh</span>
        <?php } elseif ((int)$r["SoLuong"] > (int)$r["SoLuongTon"]) { ?><br><span class="warn-txt"><i class="fa-solid fa-triangle-exclamation"></i> Chỉ còn <?php echo (int)$r["SoLuongTon"]; ?> sản phẩm</span><?php } ?>
      </div>
      <form action="process.php" method="post">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="hanh_dong" value="cap_nhat">
        <input type="hidden" name="idGH" value="<?php echo (int)$r["idGH"]; ?>">
        <div class="qty">
          <button type="button" data-step="-1" aria-label="Giảm">−</button>
          <input type="number" name="soluong" value="<?php echo (int)$r["SoLuong"]; ?>" min="1" max="<?php echo $toiDa; ?>" data-auto="1">
          <button type="button" data-step="1" aria-label="Tăng">+</button>
        </div>
      </form>
      <b class="now tt"><?php echo money(giaBan($r) * (int)$r["SoLuong"]); ?></b>
      <form action="process.php" method="post" data-confirm="Xóa sản phẩm này khỏi giỏ hàng?">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="hanh_dong" value="xoa">
        <input type="hidden" name="idGH" value="<?php echo (int)$r["idGH"]; ?>">
        <button class="del" type="submit" aria-label="Xóa"><i class="fa-regular fa-trash-can"></i></button>
      </form>
    </div>
    <?php } ?>
    <div class="cart-foot">
      <form action="process.php" method="post" data-confirm="Xóa toàn bộ giỏ hàng?">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="hanh_dong" value="xoa_tat_ca">
        <button class="btn" type="submit"><i class="fa-regular fa-trash-can"></i> Xóa tất cả</button>
      </form>
      <a class="back" href="sanpham.php">Tiếp tục mua sắm</a>
    </div>
  <?php } ?>
  </section>

  <aside class="card pad sum">
    <h2 class="ct">Tổng đơn hàng</h2>
    <div class="r"><span>Tạm tính</span><span><?php echo money($tamTinh); ?></span></div>
    <div class="r"><span>Phí vận chuyển</span><span><?php echo money($phiVC); ?></span></div>
    <div class="r tot"><span>Tổng cộng</span><b><?php echo money($tongCong); ?></b></div>
    <?php if ($tamTinh > 0 && $tamTinh < MIEN_PHI_TU) { ?>
      <p class="hint">Mua thêm <b><?php echo money(MIEN_PHI_TU - $tamTinh); ?></b> để được miễn phí vận chuyển.</p>
    <?php } ?>
    <?php if ($tamTinh > 0) { ?>
      <a class="btn p w" href="thanhtoan.php"><i class="fa-solid fa-lock"></i> Tiến hành đặt hàng</a>
    <?php } else { ?>
      <button class="btn p w" type="button" disabled><i class="fa-solid fa-lock"></i> Tiến hành đặt hàng</button>
    <?php } ?>
  </aside>
</div>
<?php include "includes/footer.php"; ?>

<?php
/* donhang.php - LỊCH SỬ ĐƠN HÀNG của khách đang đăng nhập (?tt=<trạng thái> để lọc) */
require_once "includes/init.php";
if (!da_dang_nhap()) {
    flash_set("warn", "Vui lòng đăng nhập để xem đơn hàng.");
    chuyen_trang("dangnhap.php?next=" . urlencode("donhang.php"));
}

$tt = isset($_GET["tt"]) && $_GET["tt"] !== "" ? (int)$_GET["tt"] : -1;
if ($tt < -1 || $tt > 4) $tt = -1;
$dsDon = $db->ListDonHangUser($_SESSION["id"], $tt);

$tieuDe = "Đơn hàng của tôi";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / Đơn hàng của tôi</nav>
<div class="acc-page">
  <?php $mucTK = "donhang"; include "includes/menu_tk.php"; ?>
  <section>
    <h1 class="t">Đơn hàng của tôi</h1>
    <div class="tabs">
      <a href="donhang.php" class="<?php echo $tt === -1 ? "on" : ""; ?>">Tất cả</a>
      <?php for ($i = 0; $i <= 4; $i++) { $t = trang_thai_don($i); ?>
        <a href="donhang.php?tt=<?php echo $i; ?>" class="<?php echo $tt === $i ? "on" : ""; ?>"><?php echo h($t[0]); ?></a>
      <?php } ?>
    </div>
    <?php if (count($dsDon) == 0) { ?>
      <div class="card pad empty"><i class="fa-solid fa-receipt"></i><p>Chưa có đơn hàng nào.</p><a class="btn p" href="sanpham.php">Mua sắm ngay</a></div>
    <?php } else { ?>
      <div class="card pad"><div class="tbl-wrap">
        <table class="tb list">
          <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Số SP</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($dsDon as $d) { ?>
            <tr>
              <td><b><?php echo h($d["MaDH"]); ?></b></td>
              <td><?php echo date("d/m/Y H:i", strtotime($d["NgayDat"])); ?></td>
              <td><?php echo (int)$d["SoSP"]; ?></td>
              <td class="now"><?php echo money($d["TongTien"]); ?></td>
              <td><?php echo $d["PhuongThucTT"] === "CK" ? "Chuyển khoản" : "COD"; ?></td>
              <td><?php echo badge_don($d["TrangThai"]); ?></td>
              <td><a class="btn sm" href="donhang_ct.php?id=<?php echo (int)$d["idDH"]; ?>">Xem</a></td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div></div>
    <?php } ?>
  </section>
</div>
<?php include "includes/footer.php"; ?>

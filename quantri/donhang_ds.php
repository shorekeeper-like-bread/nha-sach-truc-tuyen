<?php /* donhang_ds.php - QUẢN LÝ ĐƠN HÀNG: lọc theo trạng thái, tìm theo mã đơn / tên / SĐT, phân trang */
$tt = isset($_GET["tt"]) && $_GET["tt"] !== "" ? (int)$_GET["tt"] : -1;
if ($tt < -1 || $tt > 4) $tt = -1;
$q = mb_substr(trim($_GET["q"] ?? ""), 0, 100);

$tong = $qt->DemDonHang($tt, $q);
$tst  = max(1, (int)ceil($tong / SO_SP_MOI_TRANG));
$page = max(1, min($tst, (int)($_GET["page"] ?? 1)));
$ds   = $qt->ListDonHangQT(($page - 1) * SO_SP_MOI_TRANG, SO_SP_MOI_TRANG, $tt, $q);
$demTT = $qt->DemDonTheoTrangThai();

$thamSo = array("p" => "donhang_ds");
if ($tt >= 0) $thamSo["tt"] = $tt;
if ($q !== "") $thamSo["q"] = $q;
?>
<div class="ad-head"><h1 class="t">Quản lý đơn hàng</h1></div>
<div class="tabs">
  <a href="?p=donhang_ds<?php echo $q !== "" ? "&q=" . urlencode($q) : ""; ?>" class="<?php echo $tt === -1 ? "on" : ""; ?>">Tất cả (<?php echo array_sum($demTT); ?>)</a>
  <?php for ($i = 0; $i <= 4; $i++) { $t = trang_thai_don($i); ?>
    <a href="?p=donhang_ds&tt=<?php echo $i; ?><?php echo $q !== "" ? "&q=" . urlencode($q) : ""; ?>" class="<?php echo $tt === $i ? "on" : ""; ?>"><?php echo h($t[0]); ?> (<?php echo $demTT[$i]; ?>)</a>
  <?php } ?>
</div>
<form class="ad-search" method="get" action="index.php">
  <input type="hidden" name="p" value="donhang_ds">
  <?php if ($tt >= 0) { ?><input type="hidden" name="tt" value="<?php echo $tt; ?>"><?php } ?>
  <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Tìm mã đơn, tên người nhận, SĐT" maxlength="100">
  <button type="submit" class="btn p">Tìm</button>
  <?php if ($q !== "") { ?><a class="btn" href="?p=donhang_ds<?php echo $tt >= 0 ? "&tt=" . $tt : ""; ?>">Bỏ tìm</a><?php } ?>
</form>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Người nhận</th><th>SĐT</th><th>SL</th><th>Tổng tiền</th><th>TT</th><th>Trạng thái</th><th>Xử lý nhanh</th></tr></thead>
  <tbody>
  <?php if (count($ds) == 0) { ?><tr><td colspan="9" style="text-align:center;color:var(--mut)">Không có đơn hàng nào.</td></tr><?php } ?>
  <?php foreach ($ds as $d) { $ke = quantritin::TrangThaiKeTiep($d["TrangThai"]); ?>
    <tr>
      <td><a href="?p=donhang_ct&id=<?php echo (int)$d["idDH"]; ?>"><b><?php echo h($d["MaDH"]); ?></b></a></td>
      <td><?php echo date("d/m/Y H:i", strtotime($d["NgayDat"])); ?></td>
      <td><?php echo h($d["HoTenNhan"]); ?></td>
      <td><?php echo h($d["SoDienThoai"]); ?></td>
      <td><?php echo (int)$d["SoSP"]; ?></td>
      <td><b><?php echo money($d["TongTien"]); ?></b></td>
      <td><?php echo h($d["PhuongThucTT"]); ?></td>
      <td><?php echo badge_don($d["TrangThai"]); ?></td>
      <td class="act">
        <a class="btn sm" href="?p=donhang_ct&id=<?php echo (int)$d["idDH"]; ?>">Chi tiết</a>
        <?php foreach ($ke as $moi) { if ($moi === 4) continue; $t = trang_thai_don($moi); ?>
          <form action="xuly.php" method="post"><?php echo csrf_field() . back_field("donhang_ds"); ?>
            <input type="hidden" name="viec" value="don_trangthai"><input type="hidden" name="id" value="<?php echo (int)$d["idDH"]; ?>">
            <input type="hidden" name="trangthai" value="<?php echo $moi; ?>">
            <button type="submit" class="btn sm p">&rarr; <?php echo h($t[0]); ?></button></form>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>
<p class="info" style="margin-top:12px">Tổng cộng <?php echo $tong; ?> đơn hàng</p>
<?php render_phantrang($page, $tst, $thamSo, "index.php"); ?>

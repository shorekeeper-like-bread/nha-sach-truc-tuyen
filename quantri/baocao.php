<?php /* baocao.php - BÁO CÁO DOANH THU theo khoảng ngày (chỉ tính đơn Hoàn thành) */
$hopLe = function ($d) { return is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) !== false; };
$tu  = $_GET["tu"]  ?? date("Y-01-01");
$den = $_GET["den"] ?? date("Y-m-d");
if (!$hopLe($tu))  $tu  = date("Y-01-01");
if (!$hopLe($den)) $den = date("Y-m-d");
if ($tu > $den) { $t = $tu; $tu = $den; $den = $t; }

$tong   = $qt->TongHopDoanhThu($tu, $den);
$top    = $qt->TopBanChay($tu, $den, 10);
$theoDM = $qt->DoanhThuTheoDanhMuc($tu, $den);
$tongDM = max(1, array_sum(array_column($theoDM, "DoanhThu")));
?>
<div class="ad-head"><h1 class="t">Báo cáo doanh thu</h1>
  <button type="button" class="btn" onclick="window.print()"><i class="fa-solid fa-print"></i> In báo cáo</button></div>
<form class="ad-search" method="get" action="index.php">
  <input type="hidden" name="p" value="baocao">
  <label class="hint" for="tu">Từ ngày</label><input type="date" id="tu" name="tu" value="<?php echo h($tu); ?>">
  <label class="hint" for="den">Đến ngày</label><input type="date" id="den" name="den" value="<?php echo h($den); ?>">
  <button type="submit" class="btn p">Xem</button>
</form>
<div class="stats s4">
  <div class="card stat g"><i class="fa-solid fa-sack-dollar"></i><div><b><?php echo money($tong["DoanhThu"]); ?></b><span>Doanh thu</span></div></div>
  <div class="card stat"><i class="fa-solid fa-receipt"></i><div><b><?php echo (int)$tong["SoDon"]; ?></b><span>Đơn hoàn thành</span></div></div>
  <div class="card stat y"><i class="fa-solid fa-book"></i><div><b><?php echo (int)$tong["SoSach"]; ?></b><span>Sản phẩm đã bán</span></div></div>
  <div class="card stat"><i class="fa-solid fa-ban"></i><div><b><?php echo (int)$tong["DonHuy"]; ?></b><span>Đơn bị hủy</span></div></div>
</div>
<div class="two">
  <section class="card pad">
    <h2 class="ct">Top 10 sản phẩm bán chạy</h2>
    <?php if (!$top) { ?><p class="info">Không có dữ liệu trong khoảng thời gian này.</p><?php } else { ?>
    <table class="tb ad-tb"><thead><tr><th>#</th><th>Sản phẩm</th><th>SL</th><th>Doanh thu</th></tr></thead><tbody>
      <?php foreach ($top as $i => $r) { ?><tr><td><?php echo $i + 1; ?></td><td><?php echo h($r["TenSP"]); ?></td><td><?php echo (int)$r["SL"]; ?></td><td><?php echo money($r["DoanhThu"]); ?></td></tr><?php } ?>
    </tbody></table><?php } ?>
  </section>
  <section class="card pad">
    <h2 class="ct">Doanh thu theo danh mục</h2>
    <?php if (!$theoDM) { ?><p class="info">Không có dữ liệu trong khoảng thời gian này.</p><?php } else { ?>
    <?php foreach ($theoDM as $r) { $pt = round($r["DoanhThu"] / $tongDM * 100); ?>
      <div class="hbar"><div class="lb"><span><?php echo h($r["TenDM"]); ?></span><b><?php echo money($r["DoanhThu"]); ?> (<?php echo $pt; ?>%)</b></div>
        <div class="tr"><div style="width:<?php echo max(1, $pt); ?>%"></div></div></div>
    <?php } } ?>
    <p class="hint" style="margin-top:12px">Doanh thu sản phẩm chưa gồm phí vận chuyển (<?php echo money($tong["PhiVC"]); ?>).</p>
  </section>
</div>

<?php /* dashboard.php - TRANG TỔNG QUAN (nhúng vào index.php) */
$tk      = $qt->ThongKe();
$dtThang = $qt->DoanhThuTheoThang(6);
$maxDT   = max(1, max(array_column($dtThang, "DoanhThu")));
$donMoi  = $qt->ListDonHangMoi(6);
$banChay = $db->ListSanPhamBanChay(5);
$sapHet  = $qt->ListSanPhamSapHet(5);
?>
<h1 class="t">Tổng quan</h1>
<div class="stats s4">
  <div class="card stat g"><i class="fa-solid fa-sack-dollar"></i><div><b><?php echo money($tk["doanhthu"]); ?></b><span>Doanh thu (đơn hoàn thành)</span></div></div>
  <div class="card stat"><i class="fa-solid fa-calendar-day"></i><div><b><?php echo money($tk["doanhthuthang"]); ?></b><span>Doanh thu tháng này</span></div></div>
  <a class="card stat y" href="?p=donhang_ds&tt=0"><i class="fa-solid fa-bell"></i><div><b><?php echo (int)$tk["donmoi"]; ?></b><span>Đơn chờ xác nhận</span></div></a>
  <a class="card stat" href="?p=donhang_ds"><i class="fa-solid fa-receipt"></i><div><b><?php echo (int)$tk["tongdon"]; ?></b><span>Tổng đơn hàng (<?php echo (int)$tk["dangxuly"]; ?> đang xử lý)</span></div></a>
  <a class="card stat g" href="?p=sanpham_ds"><i class="fa-solid fa-book"></i><div><b><?php echo (int)$tk["sp"]; ?></b><span>Sản phẩm · <?php echo (int)$tk["dm"]; ?> danh mục · <?php echo (int)$tk["loai"]; ?> loại</span></div></a>
  <a class="card stat y" href="?p=nguoidung_ds"><i class="fa-regular fa-user"></i><div><b><?php echo (int)$tk["users"]; ?></b><span>Khách hàng</span></div></a>
  <div class="card stat"><i class="fa-solid fa-bag-shopping"></i><div><b><?php echo (int)$tk["daban"]; ?></b><span>Tổng số sách đã bán</span></div></div>
  <a class="card stat g" href="?p=danhgia_ds"><i class="fa-regular fa-star"></i><div><b><?php echo (int)$tk["danhgia"]; ?></b><span>Đánh giá</span></div></a>
</div>

<div class="two">
  <section class="card pad">
    <h2 class="ct">Doanh thu 6 tháng gần nhất</h2>
    <div class="chart">
      <?php foreach ($dtThang as $m) { $pt = round($m["DoanhThu"] / $maxDT * 100); ?>
        <div class="col" title="<?php echo h(money($m["DoanhThu"]) . " - " . $m["SoDon"] . " đơn"); ?>">
          <small><?php echo $m["DoanhThu"] > 0 ? number_format($m["DoanhThu"] / 1000, 0, ",", ".") . "k" : "0"; ?></small>
          <div class="bar-v" style="height:<?php echo max(2, $pt); ?>%"></div>
          <span><?php echo date("m/Y", strtotime($m["Thang"] . "-01")); ?></span>
        </div>
      <?php } ?>
    </div>
    <p class="hint">Chỉ tính đơn ở trạng thái Hoàn thành. Xem chi tiết ở <a href="?p=baocao" style="color:var(--pri)">Báo cáo doanh thu</a>.</p>
  </section>
  <section class="card pad">
    <h2 class="ct">Đơn hàng mới nhất</h2>
    <table class="tb ad-tb"><thead><tr><th>Mã đơn</th><th>Khách</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead><tbody>
      <?php foreach ($donMoi as $d) { ?>
        <tr><td><a href="?p=donhang_ct&id=<?php echo (int)$d["idDH"]; ?>"><b><?php echo h($d["MaDH"]); ?></b></a></td>
            <td><?php echo h($d["HoTenNhan"]); ?></td><td><?php echo money($d["TongTien"]); ?></td><td><?php echo badge_don($d["TrangThai"]); ?></td></tr>
      <?php } ?>
    </tbody></table>
  </section>
</div>

<div class="two" style="margin-top:18px">
  <section class="card pad">
    <h2 class="ct">Bán chạy nhất</h2>
    <table class="tb ad-tb"><thead><tr><th>Sản phẩm</th><th>Đã bán</th></tr></thead><tbody>
      <?php foreach ($banChay as $r) { ?>
        <tr><td><a href="?p=sanpham_sua&id=<?php echo (int)$r["idSP"]; ?>"><?php echo h($r["TenSP"]); ?></a></td><td><?php echo (int)$r["DaBan"]; ?></td></tr>
      <?php } ?>
    </tbody></table>
  </section>
  <section class="card pad">
    <h2 class="ct">Sắp hết hàng (tồn &le; 10)</h2>
    <?php if (count($sapHet) == 0) { ?><p class="info">Không có sản phẩm nào sắp hết hàng.</p><?php } else { ?>
    <table class="tb ad-tb"><thead><tr><th>Sản phẩm</th><th>Tồn kho</th><th>Nhập thêm</th></tr></thead><tbody>
      <?php foreach ($sapHet as $r) { ?>
        <tr><td><a href="?p=sanpham_sua&id=<?php echo (int)$r["idSP"]; ?>"><?php echo h($r["TenSP"]); ?></a></td><td class="low"><?php echo (int)$r["SoLuongTon"]; ?></td>
          <td><form action="xuly.php" method="post" class="nk"><?php echo csrf_field() . back_field("dashboard"); ?>
            <input type="hidden" name="viec" value="sp_nhapkho"><input type="hidden" name="id" value="<?php echo (int)$r["idSP"]; ?>">
            <input type="number" name="soluong" value="50" min="1" max="10000" aria-label="Số lượng nhập"><button class="btn sm" type="submit">Nhập</button></form></td></tr>
      <?php } ?>
    </tbody></table>
    <?php } ?>
  </section>
</div>

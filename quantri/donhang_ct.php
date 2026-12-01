<?php /* donhang_ct.php - CHI TIẾT ĐƠN HÀNG + đổi trạng thái (?p=donhang_ct&id=...) */
$id  = (int)($_GET["id"] ?? 0);
$don = $id > 0 ? $qt->GetDonHang($id) : null;
if (!$don) { flash_set("error", "Không tìm thấy đơn hàng."); chuyen_trang("index.php?p=donhang_ds"); }
$dsCT = $qt->ListChiTietDon($id);
$tt   = (int)$don["TrangThai"];
$ke   = quantritin::TrangThaiKeTiep($tt);
?>
<div class="ad-head"><h1 class="t">Đơn hàng <?php echo h($don["MaDH"]); ?> <?php echo badge_don($tt); ?></h1>
  <a class="btn" href="?p=donhang_ds">&laquo; Danh sách đơn</a></div>

<?php if ($ke) { ?>
<div class="card pad act-bar">
  <b>Xử lý đơn:</b>
  <?php foreach ($ke as $moi) { $t = trang_thai_don($moi); ?>
    <form action="xuly.php" method="post" <?php echo $moi === 4 ? 'data-confirm="Hủy đơn này? Số lượng sách sẽ được hoàn lại vào kho."' : ""; ?>>
      <?php echo csrf_field() . back_field("donhang_ct"); ?><input type="hidden" name="back_id" value="<?php echo $id; ?>">
      <input type="hidden" name="viec" value="don_trangthai"><input type="hidden" name="id" value="<?php echo $id; ?>">
      <input type="hidden" name="trangthai" value="<?php echo $moi; ?>">
      <button type="submit" class="btn <?php echo $moi === 4 ? "" : "p"; ?>"><?php echo $moi === 4 ? '<i class="fa-solid fa-xmark"></i> Hủy đơn' : '<i class="fa-solid fa-arrow-right"></i> ' . h($t[0]); ?></button>
    </form>
  <?php } ?>
  <span class="hint">Luồng: Chờ xác nhận → Đã xác nhận → Đang giao → Hoàn thành. Hủy đơn sẽ hoàn lại tồn kho.</span>
</div>
<?php } ?>

<div class="two">
  <section class="card pad">
    <h2 class="ct">Thông tin khách hàng</h2>
    <table class="tb spec">
      <tr><td>Tài khoản</td><td><?php echo h($don["TenTaiKhoan"]); ?> (<?php echo h($don["Email"]); ?>)</td></tr>
      <tr><td>Người nhận</td><td><b><?php echo h($don["HoTenNhan"]); ?></b></td></tr>
      <tr><td>Điện thoại</td><td><?php echo h($don["SoDienThoai"]); ?></td></tr>
      <tr><td>Địa chỉ</td><td><?php echo h($don["DiaChi"]); ?></td></tr>
      <tr><td>Ghi chú</td><td><?php echo h($don["GhiChu"] ?: "—"); ?></td></tr>
    </table>
  </section>
  <section class="card pad">
    <h2 class="ct">Thông tin đơn</h2>
    <table class="tb spec">
      <tr><td>Ngày đặt</td><td><?php echo date("d/m/Y H:i", strtotime($don["NgayDat"])); ?></td></tr>
      <tr><td>Cập nhật</td><td><?php echo date("d/m/Y H:i", strtotime($don["NgayCapNhat"])); ?></td></tr>
      <tr><td>Thanh toán</td><td><?php echo $don["PhuongThucTT"] === "CK" ? "Chuyển khoản" : "Tiền mặt khi nhận hàng (COD)"; ?></td></tr>
      <tr><td>Tạm tính</td><td><?php echo money($don["TamTinh"]); ?></td></tr>
      <tr><td>Phí vận chuyển</td><td><?php echo money($don["PhiVC"]); ?></td></tr>
      <tr><td>Tổng cộng</td><td><b class="now"><?php echo money($don["TongTien"]); ?></b></td></tr>
    </table>
  </section>
</div>

<section class="card pad" style="margin-top:18px">
  <h2 class="ct">Sản phẩm trong đơn</h2>
  <table class="tb ad-tb">
    <thead><tr><th>Ảnh</th><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
    <tbody>
    <?php foreach ($dsCT as $ct) { ?>
      <tr><td><img src="../<?php echo h($ct["UrlHinh"]); ?>" alt=""></td>
        <td><a href="?p=sanpham_sua&id=<?php echo (int)$ct["idSP"]; ?>"><?php echo h($ct["TenSP"]); ?></a></td>
        <td><?php echo money($ct["DonGia"]); ?></td><td><?php echo (int)$ct["SoLuong"]; ?></td>
        <td><b><?php echo money($ct["DonGia"] * $ct["SoLuong"]); ?></b></td></tr>
    <?php } ?>
    </tbody>
  </table>
</section>

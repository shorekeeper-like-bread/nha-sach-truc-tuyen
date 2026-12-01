<?php
/* thanhtoan.php - TRANG ĐẶT HÀNG: nhập thông tin người nhận + chọn hình thức thanh toán.
   Nút "Đặt hàng" gửi POST (name="dathang") sang process.php -> $db->DatHang() chạy trong TRANSACTION. */
require_once "includes/init.php";
if (!da_dang_nhap()) {
    flash_set("warn", "Vui lòng đăng nhập để đặt hàng.");
    chuyen_trang("dangnhap.php?next=" . urlencode("thanhtoan.php"));
}

$dsGio = $db->ListGioHang($_SESSION["id"]);
if (count($dsGio) == 0) { flash_set("warn", "Giỏ hàng đang trống."); chuyen_trang("giohang.php"); }

// Không cho sang bước đặt hàng nếu có sách ngừng bán hoặc vượt tồn kho
foreach ($dsGio as $r) {
    if ((int)$r["HienThi"] !== 1 || (int)$r["SoLuong"] > (int)$r["SoLuongTon"]) {
        flash_set("error", "Giỏ hàng có sản phẩm ngừng kinh doanh hoặc vượt số lượng còn lại. Hãy điều chỉnh trước khi đặt hàng.");
        chuyen_trang("giohang.php");
    }
}

$tamTinh = 0;
foreach ($dsGio as $r) $tamTinh += giaBan($r) * (int)$r["SoLuong"];
$phiVC = phi_van_chuyen($tamTinh);

// Điền sẵn thông tin từ tài khoản (hoặc dữ liệu vừa nhập sai)
$u = $db->GetUser($_SESSION["id"]);
$old = $_SESSION["old_tt"] ?? array("hoten" => $u["HoTen"], "sdt" => $u["SoDienThoai"], "diachi" => (string)$u["DiaChi"], "ghichu" => "", "pttt" => "COD");
unset($_SESSION["old_tt"]);

$tieuDe = "Đặt hàng";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / <a href="giohang.php">Giỏ hàng</a> / Đặt hàng</nav>
<h1 class="t">Thông tin đặt hàng</h1>

<form action="process.php" method="post" class="cl">
  <?php echo csrf_field(); ?>
  <section class="card pad">
    <h2 class="ct">Người nhận hàng</h2>
    <div class="cols2">
      <div class="fg"><label for="hoten">Họ tên người nhận</label>
        <input type="text" id="hoten" name="hoten" value="<?php echo h($old["hoten"]); ?>" required minlength="2" maxlength="100"></div>
      <div class="fg"><label for="sdt">Số điện thoại</label>
        <input type="tel" id="sdt" name="sdt" value="<?php echo h($old["sdt"]); ?>" required pattern="0[0-9]{9}" title="10 chữ số, bắt đầu bằng 0"></div>
    </div>
    <div class="fg"><label for="diachi">Địa chỉ nhận hàng</label>
      <input type="text" id="diachi" name="diachi" value="<?php echo h($old["diachi"]); ?>" required minlength="10" maxlength="255" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành"></div>
    <div class="fg"><label for="ghichu">Ghi chú (không bắt buộc)</label>
      <textarea id="ghichu" name="ghichu" maxlength="500" rows="3" placeholder="Ví dụ: giao giờ hành chính"><?php echo h($old["ghichu"]); ?></textarea></div>

    <h2 class="ct" style="margin-top:22px">Hình thức thanh toán</h2>
    <label class="pt-opt"><input type="radio" name="pttt" value="COD" <?php echo $old["pttt"] !== "CK" ? "checked" : ""; ?>>
      <span><b><i class="fa-solid fa-money-bill-wave"></i> Thanh toán khi nhận hàng (COD)</b><small>Trả tiền mặt cho nhân viên giao hàng.</small></span></label>
    <label class="pt-opt"><input type="radio" name="pttt" value="CK" <?php echo $old["pttt"] === "CK" ? "checked" : ""; ?>>
      <span><b><i class="fa-solid fa-building-columns"></i> Chuyển khoản ngân hàng</b><small>Chuyển khoản theo thông tin hiện ở đơn hàng; cửa hàng xác nhận khi nhận được tiền.</small></span></label>
  </section>

  <aside class="card pad sum">
    <h2 class="ct">Đơn hàng (<?php echo count($dsGio); ?> sản phẩm)</h2>
    <?php foreach ($dsGio as $r) { ?>
      <div class="mini">
        <img src="<?php echo h($r["UrlHinh"]); ?>" alt="">
        <span><?php echo h($r["TenSP"]); ?><small>x<?php echo (int)$r["SoLuong"]; ?></small></span>
        <b><?php echo money(giaBan($r) * (int)$r["SoLuong"]); ?></b>
      </div>
    <?php } ?>
    <div class="r" style="margin-top:14px"><span>Tạm tính</span><span><?php echo money($tamTinh); ?></span></div>
    <div class="r"><span>Phí vận chuyển</span><span><?php echo $phiVC > 0 ? money($phiVC) : "Miễn phí"; ?></span></div>
    <div class="r tot"><span>Tổng cộng</span><b><?php echo money($tamTinh + $phiVC); ?></b></div>
    <button type="submit" name="dathang" class="btn p w"><i class="fa-solid fa-check"></i> Đặt hàng</button>
    <p class="hint" style="margin-top:10px"><a href="giohang.php">&laquo; Quay lại giỏ hàng</a></p>
  </aside>
</form>
<?php include "includes/footer.php"; ?>

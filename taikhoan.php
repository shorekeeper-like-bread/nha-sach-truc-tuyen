<?php
/* taikhoan.php - THÔNG TIN CÁ NHÂN + ĐỔI MẬT KHẨU (form gửi sang process.php: capnhat_tk | doimatkhau) */
require_once "includes/init.php";
if (!da_dang_nhap()) {
    flash_set("warn", "Vui lòng đăng nhập.");
    chuyen_trang("dangnhap.php?next=" . urlencode("taikhoan.php"));
}
$u = $db->GetUser($_SESSION["id"]);
$soDon = count($db->ListDonHangUser($_SESSION["id"]));

$tieuDe = "Tài khoản của tôi";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / Tài khoản của tôi</nav>
<div class="acc-page">
  <?php $mucTK = "taikhoan"; include "includes/menu_tk.php"; ?>
  <section>
    <h1 class="t">Thông tin cá nhân</h1>
    <form class="card pad acc-form" action="process.php" method="post">
      <?php echo csrf_field(); ?>
      <div class="cols2">
        <div class="fg"><label>Email (dùng để đăng nhập)</label><input type="email" value="<?php echo h($u["Email"]); ?>" disabled></div>
        <div class="fg"><label>Ngày tham gia</label><input type="text" value="<?php echo date("d/m/Y", strtotime($u["NgayTao"])); ?> · <?php echo $soDon; ?> đơn hàng" disabled></div>
        <div class="fg"><label for="hoten">Họ tên</label><input type="text" id="hoten" name="hoten" value="<?php echo h($u["HoTen"]); ?>" required minlength="2" maxlength="100"></div>
        <div class="fg"><label for="sdt">Số điện thoại</label><input type="tel" id="sdt" name="sdt" value="<?php echo h($u["SoDienThoai"]); ?>" required pattern="0[0-9]{9}"></div>
      </div>
      <div class="fg"><label for="diachi">Địa chỉ giao hàng mặc định</label><input type="text" id="diachi" name="diachi" value="<?php echo h($u["DiaChi"]); ?>" maxlength="255"></div>
      <button type="submit" name="capnhat_tk" class="btn p">Lưu thông tin</button>
    </form>

    <h1 class="t" id="doimk" style="margin-top:26px">Đổi mật khẩu</h1>
    <form class="card pad acc-form" action="process.php" method="post">
      <?php echo csrf_field(); ?>
      <div class="fg"><label for="mkcu">Mật khẩu hiện tại</label><input type="password" id="mkcu" name="mkcu" required autocomplete="current-password"></div>
      <div class="cols2">
        <div class="fg"><label for="matkhau">Mật khẩu mới (ít nhất 6 ký tự)</label><input type="password" id="matkhau" name="mkmoi" required minlength="6" autocomplete="new-password"></div>
        <div class="fg"><label for="nhaplai">Nhập lại mật khẩu mới</label><input type="password" id="nhaplai" name="nhaplai" required minlength="6" autocomplete="new-password"></div>
      </div>
      <button type="submit" name="doimatkhau" class="btn p">Đổi mật khẩu</button>
    </form>
  </section>
</div>
<?php include "includes/footer.php"; ?>

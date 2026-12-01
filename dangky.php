<?php
/* dangky.php - TRANG ĐĂNG KÝ (form gửi sang process.php, nút name="dangky") */
require_once "includes/init.php";
if (da_dang_nhap()) chuyen_trang("index.php");

$old = $_SESSION["old_dk"] ?? array("hoten" => "", "email" => "", "sdt" => "");   // giữ lại dữ liệu khi nhập sai
unset($_SESSION["old_dk"]);

$tieuDe = "Đăng ký";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / Đăng ký</nav>
<div class="card auth">
  <div class="side">
    <i class="fa-solid fa-book-open-reader"></i>
    <h2>Tạo tài khoản mới</h2>
    <p>Mua sách nhanh hơn, theo dõi giỏ hàng ở mọi thiết bị.</p>
  </div>
  <form method="post" action="process.php">
    <h3>Đăng ký tài khoản</h3>
    <?php echo csrf_field(); ?>
    <div class="fg"><label for="hoten">Họ tên</label>
      <input type="text" id="hoten" name="hoten" value="<?php echo h($old["hoten"]); ?>" required minlength="2" maxlength="100" autocomplete="name"></div>
    <div class="fg"><label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo h($old["email"]); ?>" required autocomplete="email"></div>
    <div class="fg"><label for="sdt">Số điện thoại</label>
      <input type="tel" id="sdt" name="sdt" value="<?php echo h($old["sdt"]); ?>" required pattern="0[0-9]{9}" title="10 chữ số, bắt đầu bằng 0" autocomplete="tel"></div>
    <div class="fg"><label for="matkhau">Mật khẩu</label>
      <input type="password" id="matkhau" name="matkhau" required minlength="6" autocomplete="new-password"></div>
    <div class="fg"><label for="nhaplai">Nhập lại mật khẩu</label>
      <input type="password" id="nhaplai" name="nhaplai" required autocomplete="new-password"></div>
    <button type="submit" name="dangky" class="btn p w">Đăng ký</button>
    <p class="sw">Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a></p>
  </form>
</div>
<?php include "includes/footer.php"; ?>

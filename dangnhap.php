<?php
/* dangnhap.php - TRANG ĐĂNG NHẬP (giống login.php của thầy: form gửi sang process.php).
   Cookie "Ghi nhớ" đã được init.php kiểm tra ở đầu mọi trang; nếu đã đăng nhập thì chuyển về trang chủ. */
require_once "includes/init.php";
if (da_dang_nhap()) chuyen_trang("index.php");

$next = safe_next($_GET["next"] ?? "");     // trang quay lại sau khi đăng nhập
$tieuDe = "Đăng nhập";
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / Đăng nhập</nav>
<div class="card auth">
  <div class="side">
    <i class="fa-solid fa-book-open-reader"></i>
    <h2>Chào mừng bạn trở lại</h2>
    <p>Đăng nhập để lưu giỏ hàng và theo dõi sách yêu thích.</p>
  </div>
  <form method="post" action="process.php">
    <h3>Đăng nhập</h3>
    <?php echo csrf_field(); ?>
    <input type="hidden" name="next" value="<?php echo h($next); ?>">
    <div class="fg"><label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="ten@email.com" required autocomplete="email"></div>
    <div class="fg"><label for="password">Mật khẩu</label>
      <input type="password" id="password" name="password" required autocomplete="current-password"></div>
    <div class="fg row"><label class="chk"><input type="checkbox" name="rem" id="rem"> Ghi nhớ đăng nhập 7 ngày</label></div>
    <button type="submit" name="login" class="btn p w">Đăng nhập</button>
    <p class="sw">Chưa có tài khoản? <a href="dangky.php">Đăng ký</a></p>
    <p class="sw hint">Tài khoản mẫu: demo@nhasach.vn / 123456</p>
  </form>
</div>
<?php include "includes/footer.php"; ?>

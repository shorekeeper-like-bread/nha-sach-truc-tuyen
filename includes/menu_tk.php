<?php /* menu_tk.php - menu bên trái các trang tài khoản. Cần biến $mucTK = "taikhoan" | "donhang" */ ?>
<aside class="card cats">
  <h3><i class="fa-regular fa-circle-user"></i> <?php echo h($_SESSION["hoten"]); ?></h3>
  <ul>
    <li class="<?php echo $mucTK === "taikhoan" ? "on" : ""; ?>"><a href="taikhoan.php"><i class="fa-regular fa-id-card"></i> Thông tin cá nhân</a></li>
    <li><a href="taikhoan.php#doimk"><i class="fa-solid fa-key"></i> Đổi mật khẩu</a></li>
    <li class="<?php echo $mucTK === "donhang" ? "on" : ""; ?>"><a href="donhang.php"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a></li>
    <li><a href="giohang.php"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</a></li>
    <?php if (la_admin()) { ?><li><a href="quantri/index.php"><i class="fa-solid fa-gauge"></i> Trang quản trị</a></li><?php } ?>
  </ul>
</aside>

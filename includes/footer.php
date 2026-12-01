</main>
<footer class="ft"><div class="wrap"><div class="ft-in">
  <div><h4>Nhà Sách trực tuyến</h4><p>Sách, văn phòng phẩm và đồ chơi giáo dục, giao tận nơi.</p><p>123 Đường Sách Mẫu, Q.1, TP.HCM</p><p>cskh@nhasach.vn | 1900 0000</p><p><small>Dự án học tập – cửa hàng và dữ liệu đều là minh họa.</small></p></div>
  <div><h4>Dịch vụ</h4><ul><li><a href="chinhsach.php?trang=dieukhoan">Điều khoản sử dụng</a></li><li><a href="chinhsach.php?trang=baomat">Chính sách bảo mật</a></li><li><a href="chinhsach.php?trang=cuahang">Hệ thống cửa hàng</a></li></ul></div>
  <div><h4>Hỗ trợ</h4><ul><li><a href="chinhsach.php?trang=doitra">Đổi, trả, hoàn tiền</a></li><li><a href="chinhsach.php?trang=vanchuyen">Chính sách vận chuyển</a></li><li><a href="chinhsach.php?trang=thanhtoan">Hình thức thanh toán</a></li></ul></div>
  <div><h4>Tài khoản</h4><ul>
    <?php if (da_dang_nhap()) { ?>
      <li><a href="taikhoan.php">Tài khoản của tôi</a></li>
      <li><a href="donhang.php">Đơn hàng của tôi</a></li>
      <li><a href="giohang.php">Giỏ hàng</a></li>
      <li><form action="process.php" method="post" class="inline"><?php echo csrf_field(); ?><button type="submit" name="thoat" class="linkbtn ftbtn">Đăng xuất</button></form></li>
    <?php } else { ?>
      <li><a href="dangnhap.php">Đăng nhập</a></li>
      <li><a href="dangky.php">Tạo tài khoản</a></li>
      <li><a href="giohang.php">Giỏ hàng</a></li>
    <?php } ?>
  </ul></div>
</div><div class="pay"><span>Giao Hàng Nhanh</span><span>Viettel Post</span><span>VNPAY</span><span>MoMo</span><span>ZaloPay</span></div></div></footer>
<script src="js/main.js"></script>
</body>
</html>

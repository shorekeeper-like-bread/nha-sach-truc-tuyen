<?php /* menu.php - menu bên trái của trang quản trị (được nhúng vào index.php). Cần có biến $p (trang đang xem) */
function mnOn($p, $ds) { return in_array($p, $ds) ? "on" : ""; }
$soDonMoi = $qt->DemDonHang(0);
?>
<div class="ad-menu">
  <div class="gt">Chuyên mục</div>
  <a href="index.php" class="<?php echo mnOn($p, array("dashboard")); ?>"><i class="fa-solid fa-gauge"></i> Tổng quan</a>
  <a href="?p=baocao" class="<?php echo mnOn($p, array("baocao")); ?>"><i class="fa-solid fa-chart-column"></i> Báo cáo doanh thu</a>

  <div class="gt">Bán hàng</div>
  <a href="?p=donhang_ds" class="<?php echo mnOn($p, array("donhang_ds", "donhang_ct")); ?>"><i class="fa-solid fa-receipt"></i> Đơn hàng
    <?php if ($soDonMoi > 0) { ?><span class="mn-badge"><?php echo $soDonMoi; ?></span><?php } ?></a>
  <a href="?p=danhgia_ds" class="<?php echo mnOn($p, array("danhgia_ds")); ?>"><i class="fa-regular fa-star"></i> Đánh giá</a>

  <div class="gt">Sản phẩm</div>
  <a href="?p=sanpham_them" class="<?php echo mnOn($p, array("sanpham_them")); ?>"><i class="fa-solid fa-plus"></i> Thêm sản phẩm</a>
  <a href="?p=sanpham_ds" class="<?php echo mnOn($p, array("sanpham_ds", "sanpham_sua")); ?>"><i class="fa-solid fa-book"></i> Danh sách sản phẩm</a>
  <a href="?p=loai_ds" class="<?php echo mnOn($p, array("loai_ds", "loai_sua", "loai_them")); ?>"><i class="fa-solid fa-tags"></i> Loại sản phẩm</a>
  <a href="?p=danhmuc_ds" class="<?php echo mnOn($p, array("danhmuc_ds", "danhmuc_sua", "danhmuc_them")); ?>"><i class="fa-solid fa-layer-group"></i> Danh mục</a>

  <div class="gt">Hệ thống</div>
  <a href="?p=nguoidung_ds" class="<?php echo mnOn($p, array("nguoidung_ds", "nguoidung_sua")); ?>"><i class="fa-solid fa-users-gear"></i> Người dùng & phân quyền</a>
  <a href="?p=nguoidung_them" class="<?php echo mnOn($p, array("nguoidung_them")); ?>"><i class="fa-solid fa-user-plus"></i> Thêm người dùng</a>
  <a href="../index.php"><i class="fa-solid fa-store"></i> Xem website</a>
  <form action="thoat.php" method="post"><?php echo csrf_field(); ?>
    <button type="submit" class="mn-out"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</button></form>
</div>

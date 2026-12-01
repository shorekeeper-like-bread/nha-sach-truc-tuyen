<?php /* Form dùng chung thêm / sửa người dùng. Cần: $v (giá trị), $laThem (true = thêm mới), $tieuForm, $laToi (đang sửa chính mình) */ ?>
<div class="ad-head"><h1 class="t"><?php echo h($tieuForm); ?></h1><a class="btn" href="?p=nguoidung_ds">&laquo; Danh sách</a></div>
<form class="card pad ad-form" method="post" action="">
  <?php echo csrf_field(); ?>
  <div class="cols">
    <div class="fg"><label for="HoTen">Họ tên</label>
      <input type="text" id="HoTen" name="HoTen" value="<?php echo h($v["HoTen"]); ?>" required minlength="2" maxlength="100"></div>
    <div class="fg"><label for="Email">Email</label>
      <input type="email" id="Email" name="Email" value="<?php echo h($v["Email"]); ?>" <?php echo $laThem ? "required" : "disabled"; ?> maxlength="150"></div>
    <div class="fg"><label for="SoDienThoai">Số điện thoại</label>
      <input type="tel" id="SoDienThoai" name="SoDienThoai" value="<?php echo h($v["SoDienThoai"]); ?>" required pattern="0[0-9]{9}"></div>
    <div class="fg"><label for="DiaChi">Địa chỉ</label>
      <input type="text" id="DiaChi" name="DiaChi" value="<?php echo h($v["DiaChi"]); ?>" maxlength="255"></div>
    <div class="fg"><label for="VaiTro">Vai trò (phân quyền)</label>
      <select id="VaiTro" name="VaiTro" <?php echo !empty($laToi) ? "disabled" : ""; ?>>
        <option value="0" <?php echo (int)$v["VaiTro"] === 0 ? "selected" : ""; ?>>Khách hàng - chỉ mua hàng</option>
        <option value="1" <?php echo (int)$v["VaiTro"] === 1 ? "selected" : ""; ?>>Quản trị viên - vào được trang quản trị</option>
      </select></div>
    <div class="fg"><label for="TrangThai">Trạng thái</label>
      <select id="TrangThai" name="TrangThai" <?php echo !empty($laToi) ? "disabled" : ""; ?>>
        <option value="1" <?php echo (int)$v["TrangThai"] === 1 ? "selected" : ""; ?>>Hoạt động</option>
        <option value="0" <?php echo (int)$v["TrangThai"] === 0 ? "selected" : ""; ?>>Bị khóa - không đăng nhập được</option>
      </select></div>
  </div>
  <?php if (!empty($laToi)) { ?><p class="hint">Bạn không thể tự đổi vai trò hoặc tự khóa tài khoản đang đăng nhập.</p><?php } ?>
  <div class="fg"><label for="MatKhau"><?php echo $laThem ? "Mật khẩu (ít nhất 6 ký tự)" : "Đặt lại mật khẩu (để trống nếu không đổi)"; ?></label>
    <input type="password" id="MatKhau" name="MatKhau" <?php echo $laThem ? "required" : ""; ?> minlength="6" autocomplete="new-password"></div>
  <div class="btns"><button type="submit" class="btn p"><?php echo $laThem ? "THÊM NGƯỜI DÙNG" : "LƯU THAY ĐỔI"; ?></button></div>
</form>

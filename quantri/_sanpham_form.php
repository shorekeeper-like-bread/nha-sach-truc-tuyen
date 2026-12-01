<?php /* Form dùng chung thêm / sửa sản phẩm. Cần: $v (giá trị), $dsLoaiChon, $tieuForm, $nutLuu */ ?>
<div class="ad-head"><h1 class="t"><?php echo h($tieuForm); ?></h1><a class="btn" href="?p=sanpham_ds">&laquo; Danh sách</a></div>
<form class="card pad ad-form" method="post" action="" enctype="multipart/form-data">
  <?php echo csrf_field(); ?>
  <div class="fg"><label for="TenSP">Tên sản phẩm</label>
    <input type="text" id="TenSP" name="TenSP" value="<?php echo h($v["TenSP"]); ?>" required maxlength="200" placeholder="Nhập tên sản phẩm"></div>
  <div class="cols">
    <div class="fg"><label for="MaHang">Mã hàng</label>
      <input type="text" id="MaHang" name="MaHang" value="<?php echo h($v["MaHang"]); ?>" maxlength="20" placeholder="Để trống để tự tạo"></div>
    <div class="fg"><label for="idLoai">Loại sản phẩm</label>
      <select id="idLoai" name="idLoai" required>
        <option value="">-- Chọn loại --</option>
        <?php $dmTruoc = ""; foreach ($dsLoaiChon as $l) {
            if ($l["TenDM"] !== $dmTruoc) { if ($dmTruoc !== "") echo "</optgroup>"; echo '<optgroup label="' . h($l["TenDM"]) . '">'; $dmTruoc = $l["TenDM"]; } ?>
          <option value="<?php echo (int)$l["idLoai"]; ?>" <?php echo ((int)$v["idLoai"] === (int)$l["idLoai"]) ? "selected" : ""; ?>><?php echo h($l["TenLoai"]); ?></option>
        <?php } if ($dmTruoc !== "") echo "</optgroup>"; ?>
      </select></div>
    <div class="fg"><label for="TacGia">Tác giả</label>
      <input type="text" id="TacGia" name="TacGia" value="<?php echo h($v["TacGia"]); ?>" maxlength="150"></div>
    <div class="fg"><label for="NhaXuatBan">Nhà xuất bản</label>
      <input type="text" id="NhaXuatBan" name="NhaXuatBan" value="<?php echo h($v["NhaXuatBan"]); ?>" maxlength="100"></div>
    <div class="fg"><label for="NamXB">Năm xuất bản</label>
      <input type="number" id="NamXB" name="NamXB" value="<?php echo h($v["NamXB"]); ?>" min="1900" max="2100"></div>
    <div class="fg"><label for="SoTrang">Số trang</label>
      <input type="number" id="SoTrang" name="SoTrang" value="<?php echo h($v["SoTrang"]); ?>" min="1" max="10000"></div>
    <div class="fg"><label for="GiaGoc">Giá gốc (đ)</label>
      <input type="number" id="GiaGoc" name="GiaGoc" value="<?php echo h($v["GiaGoc"]); ?>" required min="1" max="100000000"></div>
    <div class="fg"><label for="PhanTramGiam">Giảm giá (%)</label>
      <input type="number" id="PhanTramGiam" name="PhanTramGiam" value="<?php echo h($v["PhanTramGiam"]); ?>" required min="0" max="90"></div>
    <div class="fg"><label for="SoLuongTon">Số lượng tồn</label>
      <input type="number" id="SoLuongTon" name="SoLuongTon" value="<?php echo h($v["SoLuongTon"]); ?>" required min="0" max="100000"></div>
  </div>
  <div class="fg"><label for="UrlHinh">Ảnh bìa (đường dẫn)</label>
    <input type="text" id="UrlHinh" name="UrlHinh" value="<?php echo h($v["UrlHinh"]); ?>" maxlength="200" placeholder="images/sp/sp01.svg">
    <?php if ($v["UrlHinh"] !== "") { ?><img src="../<?php echo h($v["UrlHinh"]); ?>" alt="" style="width:70px;height:94px;object-fit:cover;border-radius:4px;margin-top:6px"><?php } ?>
    <span class="hint">Hoặc tải ảnh mới lên bên dưới (JPG/PNG/WEBP, tối đa 2 MB) - ảnh tải lên sẽ được ưu tiên.</span></div>
  <div class="fg"><label for="hinhfile">Tải ảnh lên</label>
    <input type="file" id="hinhfile" name="hinhfile" accept="image/jpeg,image/png,image/webp"></div>
  <div class="fg"><label for="MoTa">Mô tả</label>
    <textarea id="MoTa" name="MoTa" maxlength="5000"><?php echo h($v["MoTa"]); ?></textarea></div>
  <div class="btns"><button type="submit" class="btn p"><?php echo h($nutLuu); ?></button></div>
</form>

<?php /* Form dùng chung thêm / sửa loại. Cần: $v, $dsDMChon, $tieuForm, $nutLuu */ ?>
<div class="ad-head"><h1 class="t"><?php echo h($tieuForm); ?></h1><a class="btn" href="?p=loai_ds">&laquo; Danh sách</a></div>
<form class="card pad ad-form" method="post" action="">
  <?php echo csrf_field(); ?>
  <div class="fg"><label for="TenLoai">Tên loại</label>
    <input type="text" id="TenLoai" name="TenLoai" value="<?php echo h($v["TenLoai"]); ?>" required minlength="2" maxlength="100" placeholder="Nhập tên loại"></div>
  <div class="fg"><label for="idDM">Thuộc danh mục</label>
    <select id="idDM" name="idDM" required>
      <option value="">-- Chọn danh mục --</option>
      <?php foreach ($dsDMChon as $dm) { ?>
        <option value="<?php echo (int)$dm["idDM"]; ?>" <?php echo ((int)$v["idDM"] === (int)$dm["idDM"]) ? "selected" : ""; ?>><?php echo h($dm["TenDM"]); ?></option>
      <?php } ?>
    </select></div>
  <div class="btns"><button type="submit" class="btn p"><?php echo h($nutLuu); ?></button></div>
</form>

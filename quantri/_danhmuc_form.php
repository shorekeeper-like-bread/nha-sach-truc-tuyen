<?php /* Form dùng chung cho thêm / sửa danh mục. Cần: $v (giá trị), $tieuForm, $nutLuu */ ?>
<div class="ad-head"><h1 class="t"><?php echo h($tieuForm); ?></h1><a class="btn" href="?p=danhmuc_ds">&laquo; Danh sách</a></div>
<form class="card pad ad-form" method="post" action="">
  <?php echo csrf_field(); ?>
  <div class="fg"><label for="TenDM">Tên danh mục</label>
    <input type="text" id="TenDM" name="TenDM" value="<?php echo h($v["TenDM"]); ?>" required minlength="2" maxlength="100" placeholder="Nhập tên danh mục"></div>
  <div class="fg"><label for="BieuTuong">Biểu tượng (Font Awesome)</label>
    <input type="text" id="BieuTuong" name="BieuTuong" value="<?php echo h($v["BieuTuong"]); ?>" required maxlength="50" pattern="fa-[a-z0-9-]+" placeholder="fa-book">
    <span class="hint">Ví dụ: fa-book, fa-earth-americas, fa-pen-ruler, fa-puzzle-piece</span></div>
  <div class="btns"><button type="submit" class="btn p"><?php echo h($nutLuu); ?></button></div>
</form>

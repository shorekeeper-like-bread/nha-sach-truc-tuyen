<?php /* danhmuc_ds.php - DANH SÁCH DANH MỤC */
$ds = $qt->ListDanhMuc();
?>
<div class="ad-head"><h1 class="t">Quản trị danh mục</h1><a class="btn p" href="?p=danhmuc_them"><i class="fa-solid fa-plus"></i> Thêm danh mục</a></div>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>idDM</th><th>Biểu tượng</th><th>Tên danh mục</th><th>Số sản phẩm</th><th>Cập nhật / Xóa</th></tr></thead>
  <tbody>
  <?php foreach ($ds as $r) { ?>
    <tr>
      <td><?php echo (int)$r["idDM"]; ?></td>
      <td><i class="fa-solid <?php echo h($r["BieuTuong"]); ?>"></i> <small><?php echo h($r["BieuTuong"]); ?></small></td>
      <td><?php echo h($r["TenDM"]); ?></td>
      <td><?php echo (int)$r["SoSP"]; ?></td>
      <td class="act">
        <a class="btn sm" href="?p=danhmuc_sua&id=<?php echo (int)$r["idDM"]; ?>">Cập nhật</a>
        <form action="xoa.php" method="post" data-confirm="Xóa danh mục này?">
          <?php echo csrf_field(); ?><input type="hidden" name="kieu" value="danhmuc"><input type="hidden" name="id" value="<?php echo (int)$r["idDM"]; ?>">
          <button type="submit" class="btn sm red">Xóa</button>
        </form>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>

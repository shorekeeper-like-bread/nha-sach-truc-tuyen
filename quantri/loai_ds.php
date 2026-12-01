<?php /* loai_ds.php - DANH SÁCH LOẠI SẢN PHẨM */
$ds = $qt->ListLoai();
?>
<div class="ad-head"><h1 class="t">Quản trị loại sản phẩm</h1><a class="btn p" href="?p=loai_them"><i class="fa-solid fa-plus"></i> Thêm loại</a></div>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>idLoai</th><th>Tên loại</th><th>Danh mục</th><th>Số sản phẩm</th><th>Cập nhật / Xóa</th></tr></thead>
  <tbody>
  <?php foreach ($ds as $r) { ?>
    <tr>
      <td><?php echo (int)$r["idLoai"]; ?></td>
      <td><?php echo h($r["TenLoai"]); ?></td>
      <td><?php echo h($r["TenDM"]); ?></td>
      <td><?php echo (int)$r["SoSP"]; ?></td>
      <td class="act">
        <a class="btn sm" href="?p=loai_sua&id=<?php echo (int)$r["idLoai"]; ?>">Cập nhật</a>
        <form action="xoa.php" method="post" data-confirm="Xóa loại này?">
          <?php echo csrf_field(); ?><input type="hidden" name="kieu" value="loai"><input type="hidden" name="id" value="<?php echo (int)$r["idLoai"]; ?>">
          <button type="submit" class="btn sm red">Xóa</button>
        </form>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>

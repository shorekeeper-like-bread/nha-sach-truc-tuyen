<?php /* danhgia_ds.php - DUYỆT ĐÁNH GIÁ: ẩn đánh giá không phù hợp, hiện lại, xóa */
$loc = isset($_GET["ht"]) && $_GET["ht"] !== "" ? (int)$_GET["ht"] : -1;
$ds  = $qt->ListDanhGiaQT($loc);
?>
<div class="ad-head"><h1 class="t">Đánh giá sản phẩm</h1></div>
<div class="tabs">
  <a href="?p=danhgia_ds" class="<?php echo $loc === -1 ? "on" : ""; ?>">Tất cả</a>
  <a href="?p=danhgia_ds&ht=1" class="<?php echo $loc === 1 ? "on" : ""; ?>">Đang hiện</a>
  <a href="?p=danhgia_ds&ht=0" class="<?php echo $loc === 0 ? "on" : ""; ?>">Đã ẩn</a>
</div>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>Ngày</th><th>Sản phẩm</th><th>Khách hàng</th><th>Số sao</th><th>Nội dung</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php if (count($ds) == 0) { ?><tr><td colspan="7" style="text-align:center;color:var(--mut)">Chưa có đánh giá nào.</td></tr><?php } ?>
  <?php foreach ($ds as $r) { ?>
    <tr>
      <td><?php echo date("d/m/Y", strtotime($r["NgayTao"])); ?></td>
      <td><a href="../chitiet.php?id=<?php echo (int)$r["idSP"]; ?>#danhgia" target="_blank"><?php echo h($r["TenSP"]); ?></a></td>
      <td><?php echo h($r["HoTen"]); ?><br><small class="hint"><?php echo h($r["Email"]); ?></small></td>
      <td class="stars"><?php echo str_repeat('<i class="fa-solid fa-star"></i>', (int)$r["SoSao"]); ?></td>
      <td style="max-width:360px"><?php echo h($r["NoiDung"]); ?></td>
      <td><?php echo (int)$r["HienThi"] === 1 ? '<span class="stt st3">Đang hiện</span>' : '<span class="stt st4">Đã ẩn</span>'; ?></td>
      <td class="act">
        <form action="xuly.php" method="post"><?php echo csrf_field() . back_field("danhgia_ds"); ?>
          <input type="hidden" name="viec" value="dg_hienthi"><input type="hidden" name="id" value="<?php echo (int)$r["idDG"]; ?>">
          <button type="submit" class="btn sm"><?php echo (int)$r["HienThi"] === 1 ? "Ẩn" : "Hiện"; ?></button></form>
        <form action="xoa.php" method="post" data-confirm="Xóa đánh giá này?"><?php echo csrf_field(); ?>
          <input type="hidden" name="kieu" value="danhgia"><input type="hidden" name="id" value="<?php echo (int)$r["idDG"]; ?>">
          <button type="submit" class="btn sm red">Xóa</button></form>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>

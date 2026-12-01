<?php /* nguoidung_ds.php - NGƯỜI DÙNG & PHÂN QUYỀN: tìm kiếm, lọc vai trò / trạng thái, khóa - mở, sửa, xóa */
$q  = mb_substr(trim($_GET["q"] ?? ""), 0, 100);
$vt = isset($_GET["vt"]) && $_GET["vt"] !== "" ? (int)$_GET["vt"] : -1;
$st = isset($_GET["st"]) && $_GET["st"] !== "" ? (int)$_GET["st"] : -1;
$ds = $qt->ListUsers($q, $vt, $st);
$toi = (int)$_SESSION["login_id"];
?>
<div class="ad-head"><h1 class="t">Người dùng & phân quyền</h1><a class="btn p" href="?p=nguoidung_them"><i class="fa-solid fa-user-plus"></i> Thêm người dùng</a></div>
<form class="ad-search" method="get" action="index.php">
  <input type="hidden" name="p" value="nguoidung_ds">
  <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Tìm họ tên, email, SĐT" maxlength="100">
  <select name="vt" aria-label="Vai trò"><option value="">Mọi vai trò</option>
    <option value="1" <?php echo $vt === 1 ? "selected" : ""; ?>>Quản trị viên</option><option value="0" <?php echo $vt === 0 ? "selected" : ""; ?>>Khách hàng</option></select>
  <select name="st" aria-label="Trạng thái"><option value="">Mọi trạng thái</option>
    <option value="1" <?php echo $st === 1 ? "selected" : ""; ?>>Hoạt động</option><option value="0" <?php echo $st === 0 ? "selected" : ""; ?>>Bị khóa</option></select>
  <button type="submit" class="btn p">Lọc</button>
  <?php if ($q !== "" || $vt >= 0 || $st >= 0) { ?><a class="btn" href="?p=nguoidung_ds">Bỏ lọc</a><?php } ?>
</form>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Vai trò</th><th>Trạng thái</th><th>Đơn</th><th>Đã chi</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php if (count($ds) == 0) { ?><tr><td colspan="10" style="text-align:center;color:var(--mut)">Không có người dùng phù hợp.</td></tr><?php } ?>
  <?php foreach ($ds as $r) { $la_toi = (int)$r["idUser"] === $toi; ?>
    <tr>
      <td><?php echo (int)$r["idUser"]; ?></td>
      <td><?php echo h($r["HoTen"]); ?><?php if ($la_toi) { ?> <small class="hint">(bạn)</small><?php } ?></td>
      <td><?php echo h($r["Email"]); ?></td>
      <td><?php echo h($r["SoDienThoai"]); ?></td>
      <td><?php echo ((int)$r["VaiTro"] === 1) ? '<span class="role adm">Quản trị</span>' : '<span class="role">Khách hàng</span>'; ?></td>
      <td><?php echo ((int)$r["TrangThai"] === 1) ? '<span class="stt st3">Hoạt động</span>' : '<span class="stt st4">Bị khóa</span>'; ?></td>
      <td><?php echo (int)$r["SoDon"]; ?></td>
      <td><?php echo money($r["TongChi"]); ?></td>
      <td><?php echo date("d/m/Y", strtotime($r["NgayTao"])); ?></td>
      <td class="act">
        <a class="btn sm" href="?p=nguoidung_sua&id=<?php echo (int)$r["idUser"]; ?>">Sửa</a>
        <?php if (!$la_toi) { ?>
          <form action="xuly.php" method="post"><?php echo csrf_field() . back_field("nguoidung_ds"); ?>
            <input type="hidden" name="viec" value="user_khoa"><input type="hidden" name="id" value="<?php echo (int)$r["idUser"]; ?>">
            <button type="submit" class="btn sm"><?php echo (int)$r["TrangThai"] === 1 ? '<i class="fa-solid fa-lock"></i> Khóa' : '<i class="fa-solid fa-lock-open"></i> Mở khóa'; ?></button></form>
          <?php if ((int)$r["SoDon"] === 0) { ?>
          <form action="xoa.php" method="post" data-confirm="Xóa vĩnh viễn tài khoản này?"><?php echo csrf_field(); ?>
            <input type="hidden" name="kieu" value="nguoidung"><input type="hidden" name="id" value="<?php echo (int)$r["idUser"]; ?>">
            <button type="submit" class="btn sm red">Xóa</button></form>
          <?php } ?>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>
<p class="info" style="margin-top:12px"><?php echo count($ds); ?> người dùng. Tài khoản đã có đơn hàng chỉ được khóa, không xóa (để giữ lịch sử mua hàng).</p>

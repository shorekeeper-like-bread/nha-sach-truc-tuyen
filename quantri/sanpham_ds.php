<?php /* sanpham_ds.php - DANH SÁCH SẢN PHẨM (có tìm kiếm + phân trang) */
$q = mb_substr(trim($_GET["q"] ?? ""), 0, 100);
$idLoai = (int)($_GET["loai"] ?? 0);
$ht = isset($_GET["ht"]) && $_GET["ht"] !== "" ? (int)$_GET["ht"] : -1;
$sapHet = !empty($_GET["het"]);
$dsLoaiChon = $qt->ListLoai();
$tsp = $qt->DemSanPhamQuanTri($q, $idLoai, $ht, $sapHet);
$tst = max(1, (int)ceil($tsp / SO_SP_MOI_TRANG));
$page = (int)($_GET["page"] ?? 1);
if ($page < 1) $page = 1;
if ($page > $tst) $page = $tst;
$vitri = ($page - 1) * SO_SP_MOI_TRANG;
$ds = $qt->ListSanPhamQuanTri($vitri, SO_SP_MOI_TRANG, $q, $idLoai, $ht, $sapHet);
$thamSo = array("p" => "sanpham_ds");
if ($q !== "") $thamSo["q"] = $q;
if ($idLoai > 0) $thamSo["loai"] = $idLoai;
if ($ht >= 0) $thamSo["ht"] = $ht;
if ($sapHet) $thamSo["het"] = 1;
$coLoc = $q !== "" || $idLoai > 0 || $ht >= 0 || $sapHet;
?>
<div class="ad-head"><h1 class="t">Quản trị sản phẩm</h1><a class="btn p" href="?p=sanpham_them"><i class="fa-solid fa-plus"></i> Thêm sản phẩm</a></div>
<form class="ad-search" method="get" action="index.php">
  <input type="hidden" name="p" value="sanpham_ds">
  <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Tìm theo tên, tác giả, mã hàng" maxlength="100">
  <select name="loai" aria-label="Loại"><option value="0">Mọi loại</option>
    <?php $dmTruoc = ""; foreach ($dsLoaiChon as $l) {
      if ($l["TenDM"] !== $dmTruoc) { if ($dmTruoc !== "") echo "</optgroup>"; echo '<optgroup label="' . h($l["TenDM"]) . '">'; $dmTruoc = $l["TenDM"]; } ?>
      <option value="<?php echo (int)$l["idLoai"]; ?>" <?php echo $idLoai === (int)$l["idLoai"] ? "selected" : ""; ?>><?php echo h($l["TenLoai"]); ?></option>
    <?php } if ($dmTruoc !== "") echo "</optgroup>"; ?></select>
  <select name="ht" aria-label="Hiển thị"><option value="">Hiện + ẩn</option>
    <option value="1" <?php echo $ht === 1 ? "selected" : ""; ?>>Đang bán</option><option value="0" <?php echo $ht === 0 ? "selected" : ""; ?>>Đang ẩn</option></select>
  <label class="chk"><input type="checkbox" name="het" value="1" <?php echo $sapHet ? "checked" : ""; ?>> Sắp hết</label>
  <button type="submit" class="btn p">Lọc</button>
  <?php if ($coLoc) { ?><a class="btn" href="?p=sanpham_ds">Bỏ lọc</a><?php } ?>
</form>
<div class="card pad"><div class="tbl-wrap">
<table class="tb ad-tb">
  <thead><tr><th>idSP</th><th>Ảnh</th><th>Mã hàng</th><th>Tên sản phẩm</th><th>Loại</th><th>Giá bán</th><th>Tồn / Nhập kho</th><th>Đã bán</th><th>Hiển thị</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php if (count($ds) == 0) { ?><tr><td colspan="10" class="info" style="margin:0;text-align:center">Không có sản phẩm nào.</td></tr><?php } ?>
  <?php foreach ($ds as $r) { ?>
    <tr>
      <td><?php echo (int)$r["idSP"]; ?></td>
      <td><img src="../<?php echo h($r["UrlHinh"]); ?>" alt=""></td>
      <td><?php echo h($r["MaHang"]); ?></td>
      <td><?php echo h($r["TenSP"]); ?></td>
      <td><?php echo h($r["TenLoai"]); ?></td>
      <td><?php echo money(giaBan($r)); ?><?php if ($r["PhanTramGiam"] > 0) { ?> <span class="tag">-<?php echo (int)$r["PhanTramGiam"]; ?>%</span><?php } ?></td>
      <td class="act"><span class="<?php echo ((int)$r["SoLuongTon"] <= 10) ? "low" : ""; ?>"><?php echo (int)$r["SoLuongTon"]; ?></span>
        <form action="xuly.php" method="post" class="nk"><?php echo csrf_field() . back_field("sanpham_ds"); ?>
          <input type="hidden" name="viec" value="sp_nhapkho"><input type="hidden" name="id" value="<?php echo (int)$r["idSP"]; ?>">
          <input type="number" name="soluong" value="10" min="1" max="10000" aria-label="Số lượng nhập"><button class="btn sm" type="submit" title="Nhập thêm vào kho">+</button></form></td>
      <td><?php echo (int)$r["DaBan"]; ?></td>
      <td><form action="xuly.php" method="post"><?php echo csrf_field() . back_field("sanpham_ds"); ?>
          <input type="hidden" name="viec" value="sp_hienthi"><input type="hidden" name="id" value="<?php echo (int)$r["idSP"]; ?>">
          <button type="submit" class="tgl <?php echo (int)$r["HienThi"] === 1 ? "on" : ""; ?>" title="Bấm để đổi"><?php echo (int)$r["HienThi"] === 1 ? '<i class="fa-solid fa-eye"></i> Đang bán' : '<i class="fa-solid fa-eye-slash"></i> Đang ẩn'; ?></button></form></td>
      <td class="act">
        <a class="btn sm" href="?p=sanpham_sua&id=<?php echo (int)$r["idSP"]; ?>">Sửa</a>
        <form action="xoa.php" method="post" data-confirm="Xóa vĩnh viễn sản phẩm này? (Sản phẩm đã có trong đơn hàng sẽ không xóa được, hãy dùng Ẩn)">
          <?php echo csrf_field(); ?><input type="hidden" name="kieu" value="sanpham"><input type="hidden" name="id" value="<?php echo (int)$r["idSP"]; ?>">
          <button type="submit" class="btn sm red">Xóa</button>
        </form>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>
</div></div>
<p class="info" style="margin-top:12px">Tổng cộng <?php echo $tsp; ?> sản phẩm</p>
<?php render_phantrang($page, $tst, $thamSo, "index.php"); ?>

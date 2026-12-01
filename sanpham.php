<?php
/* sanpham.php - SẢN PHẨM THEO LOẠI (có phân trang)
   ?loai=<idLoai> | ?dm=<idDM> | ?q=<từ khóa> | ?page=<số trang> */
require_once "includes/init.php";

$idLoai = isset($_GET["loai"]) ? (int)$_GET["loai"] : 0;
$idDM   = isset($_GET["dm"])   ? (int)$_GET["dm"]   : 0;
$tuKhoa = isset($_GET["q"])    ? mb_substr(trim($_GET["q"]), 0, 100) : "";

/* ---- Các bước PHÂN TRANG (theo bài lab) ---- */
// 1. Số sản phẩm trên 1 trang do mình quy định
$sp = SO_SP_MOI_TRANG;
// 2. Tính tổng số sản phẩm
$tsp = $db->DemSanPham($idLoai, $idDM, $tuKhoa);
// 3. Tính tổng số trang (ceil: làm tròn lên)
$tst = max(1, (int)ceil($tsp / $sp));
// 4. Tính page hiện hành
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1)    $page = 1;
if ($page > $tst) $page = $tst;
// 5. Tính vị trí lấy sản phẩm
$vitri = ($page - 1) * $sp;
// 6. Lấy đúng $sp sản phẩm bắt đầu từ $vitri
$sapXep = $_GET["sx"] ?? "";
$dsSapXep = array("" => "Mặc định", "moi" => "Mới nhất", "banchay" => "Bán chạy", "giatang" => "Giá thấp đến cao", "giagiam" => "Giá cao đến thấp");
if (!isset($dsSapXep[$sapXep])) $sapXep = "";
$dsSP = $db->ListSanPhamTheoViTri($vitri, $sp, $idLoai, $idDM, $tuKhoa, $sapXep);

/* ---- Tiêu đề / breadcrumb ---- */
$loai = $idLoai > 0 ? $db->GetLoai($idLoai) : null;
$dmChon   = (!$loai && $idDM > 0) ? $db->GetDanhMuc($idDM) : null;
$khongTim = ($idLoai > 0 && !$loai) || ($idLoai == 0 && $idDM > 0 && !$dmChon);
if ($khongTim) http_response_code(404);

if ($loai)               $tieuDe = $loai["TenLoai"];
elseif ($dmChon)             $tieuDe = $dmChon["TenDM"];
elseif ($tuKhoa !== "")  $tieuDe = "Kết quả tìm kiếm: " . $tuKhoa;
else                     $tieuDe = "Tất cả sản phẩm";
$trang = "sp";
$idDMDangXem = $loai ? (int)$loai["idDM"] : ($dmChon ? $idDM : 0);

// Tham số giữ lại trên các link phân trang
$thamSo = array();
if ($idLoai > 0)      $thamSo["loai"] = $idLoai;
elseif ($idDM > 0)    $thamSo["dm"]   = $idDM;
if ($tuKhoa !== "")   $thamSo["q"]    = $tuKhoa;
if ($sapXep !== "")   $thamSo["sx"]   = $sapXep;

$dsLoaiMenu = $db->ListLoai();      // menu lọc bên trái
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> /
  <?php if ($loai) { ?><a href="danhmuc.php?id=<?php echo (int)$loai["idDM"]; ?>"><?php echo h($loai["TenDM"]); ?></a> / <?php echo h($loai["TenLoai"]); ?>
  <?php } elseif ($dmChon) { ?><a href="danhmuc.php?id=<?php echo (int)$dmChon["idDM"]; ?>"><?php echo h($dmChon["TenDM"]); ?></a> / Tất cả
  <?php } else { echo h($tieuDe); } ?>
</nav>

<div class="ac">
  <aside class="card cats">
    <h3>Loại sản phẩm</h3>
    <ul>
      <li class="<?php echo (!$loai && !$dmChon) ? "on" : ""; ?>"><a href="sanpham.php">Tất cả sản phẩm</a></li>
      <?php
      $dmTruoc = "";
      foreach ($dsLoaiMenu as $l) {
          if ($l["TenDM"] !== $dmTruoc) { echo '<li class="grp">' . h($l["TenDM"]) . '</li>'; $dmTruoc = $l["TenDM"]; }
      ?>
        <li class="<?php echo ($idLoai == $l["idLoai"]) ? "on" : ""; ?>"><a href="sanpham.php?loai=<?php echo (int)$l["idLoai"]; ?>"><?php echo h($l["TenLoai"]); ?> <small>(<?php echo (int)$l["SoSP"]; ?>)</small></a></li>
      <?php } ?>
    </ul>
  </aside>

  <section>
    <h1 class="t"><?php echo h($tieuDe); ?></h1>
    <?php if ($khongTim) { ?>
      <div class="card pad empty"><i class="fa-regular fa-face-frown"></i><p>Không tìm thấy loại/danh mục này.</p><a class="btn p" href="sanpham.php">Xem tất cả sản phẩm</a></div>
    <?php } elseif ($tsp == 0) { ?>
      <div class="card pad empty"><i class="fa-solid fa-magnifying-glass"></i><p>Không có sản phẩm phù hợp.</p><a class="btn p" href="sanpham.php">Xem tất cả sản phẩm</a></div>
    <?php } else { ?>
      <div class="bar">
        <p class="info">Hiển thị <?php echo $vitri + 1; ?>–<?php echo $vitri + count($dsSP); ?> trong <?php echo $tsp; ?> sản phẩm</p>
        <form method="get" action="sanpham.php" class="sort">
          <?php foreach ($thamSo as $k => $v) if ($k !== "sx") { ?><input type="hidden" name="<?php echo h($k); ?>" value="<?php echo h($v); ?>"><?php } ?>
          <label for="sx">Sắp xếp:</label>
          <select id="sx" name="sx" onchange="this.form.submit()">
            <?php foreach ($dsSapXep as $k => $ten) { ?><option value="<?php echo h($k); ?>" <?php echo $k === $sapXep ? "selected" : ""; ?>><?php echo h($ten); ?></option><?php } ?>
          </select>
          <noscript><button class="btn sm">Lọc</button></noscript>
        </form>
      </div>
      <div class="card sec"><div class="grid g4">
        <?php foreach ($dsSP as $row) { $badge = ""; include "includes/card.php"; } ?>
      </div></div>
      <?php render_phantrang($page, $tst, $thamSo, "sanpham.php"); ?>
    <?php } ?>
  </section>
</div>
<?php include "includes/footer.php"; ?>

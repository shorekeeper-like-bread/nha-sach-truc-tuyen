<?php
/* chitiet.php - CHI TIẾT SẢN PHẨM (?id=<idSP>) */
require_once "includes/init.php";

$idSP = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$sp = $idSP > 0 ? $db->GetSanPham($idSP) : null;
if ($sp && (int)$sp["HienThi"] !== 1 && !la_admin()) $sp = null;    // sách đã ẩn: khách không xem được (admin vẫn xem được)
if (!$sp) { http_response_code(404); }

$tieuDe = $sp ? $sp["TenSP"] : "Không tìm thấy sản phẩm";
$trang = "sp";
$idDMDangXem = $sp ? (int)$sp["idDM"] : 0;
include "includes/header.php";
?>
<?php if (!$sp) { ?>
  <nav class="crumb"><a href="index.php">Trang chủ</a> / Chi tiết</nav>
  <div class="card pad empty"><i class="fa-regular fa-face-frown"></i><p>Sản phẩm không tồn tại.</p><a class="btn p" href="sanpham.php">Xem tất cả sản phẩm</a></div>
<?php } else {
  $gia   = giaBan($sp);
  $tonKho = (int)$sp["SoLuongTon"];
  $toiDa  = max(1, min(99, $tonKho));
  $lienQuan = $db->ListSanPhamLienQuan($sp["idLoai"], $sp["idSP"], 5);
  $dsDG  = $db->ListDanhGia($sp["idSP"]);
  $diem  = $db->DiemDanhGia($sp["idSP"]);
  $duocDG = da_dang_nhap() && $db->DaMuaSanPham($_SESSION["id"], $sp["idSP"]) && !$db->DaDanhGia($_SESSION["id"], $sp["idSP"]);
  $sao = function ($n) { $s = ""; for ($i = 1; $i <= 5; $i++) $s .= '<i class="fa-' . ($i <= round($n) ? "solid" : "regular") . ' fa-star"></i>'; return $s; };
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> /
  <a href="danhmuc.php?id=<?php echo (int)$sp["idDM"]; ?>"><?php echo h($sp["TenDM"]); ?></a> /
  <a href="sanpham.php?loai=<?php echo (int)$sp["idLoai"]; ?>"><?php echo h($sp["TenLoai"]); ?></a> /
  <?php echo h($sp["TenSP"]); ?>
</nav>

<section class="card pd">
  <div class="cov"><img src="<?php echo h($sp["UrlHinh"]); ?>" alt="<?php echo h($sp["TenSP"]); ?>"></div>
  <div>
    <h1><?php echo h($sp["TenSP"]); ?></h1>
    <div class="meta">
      <?php if (!empty($sp["TacGia"])) { ?><span>Tác giả: <b><?php echo h($sp["TacGia"]); ?></b></span><?php } ?>
      <span>Mã hàng: <b><?php echo h($sp["MaHang"]); ?></b></span>
      <span>Đã bán: <b><?php echo (int)$sp["DaBan"]; ?></b></span>
      <?php if ($diem["SoLuot"] > 0) { ?><a href="#danhgia" class="stars"><?php echo $sao($diem["TB"]); ?> <b><?php echo number_format($diem["TB"], 1); ?></b> (<?php echo (int)$diem["SoLuot"]; ?> đánh giá)</a><?php } ?>
      <?php if ((int)$sp["HienThi"] !== 1) { ?><span class="out"><i class="fa-solid fa-eye-slash"></i> Đang ẩn (chỉ admin thấy)</span><?php } ?>
      <?php if ($tonKho > 0) { ?>
        <span class="ok"><i class="fa-solid fa-circle-check"></i> Còn hàng (<?php echo $tonKho; ?>)</span>
      <?php } else { ?>
        <span class="out"><i class="fa-solid fa-circle-xmark"></i> Hết hàng</span>
      <?php } ?>
    </div>

    <div class="pbox">
      <span class="now"><?php echo money($gia); ?></span>
      <?php if ($sp["PhanTramGiam"] > 0) { ?>
        <span class="old"><?php echo money($sp["GiaGoc"]); ?></span>
        <span class="tag">-<?php echo (int)$sp["PhanTramGiam"]; ?>%</span>
      <?php } ?>
    </div>

    <?php if ($tonKho > 0) { ?>
    <form action="process.php" method="post">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="idSP" value="<?php echo (int)$sp["idSP"]; ?>">
      <div class="qty">
        <button type="button" data-step="-1" aria-label="Giảm">−</button>
        <input type="number" name="soluong" value="1" min="1" max="<?php echo $toiDa; ?>">
        <button type="button" data-step="1" aria-label="Tăng">+</button>
      </div>
      <div class="acts">
        <button type="submit" name="themgio" class="btn"><i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ</button>
        <button type="submit" name="muangay" class="btn p">Mua ngay</button>
      </div>
    </form>
    <?php } ?>

    <div class="cm">
      <span><i class="fa-solid fa-shield-halved"></i> Cam kết chính hãng</span>
      <span><i class="fa-solid fa-truck-fast"></i> Giao hàng toàn quốc</span>
      <span><i class="fa-solid fa-headset"></i> Hỗ trợ 24/7</span>
    </div>
  </div>
</section>

<section class="card pad sec2">
  <h2 class="ct">Thông tin sản phẩm</h2>
  <table class="tb spec">
    <tr><td>Tác giả</td><td><?php echo h($sp["TacGia"] ?: "Đang cập nhật"); ?></td></tr>
    <tr><td>Nhà xuất bản</td><td><?php echo h($sp["NhaXuatBan"] ?: "Đang cập nhật"); ?></td></tr>
    <tr><td>Năm xuất bản</td><td><?php echo $sp["NamXB"] ? (int)$sp["NamXB"] : "Đang cập nhật"; ?></td></tr>
    <tr><td>Số trang</td><td><?php echo $sp["SoTrang"] ? (int)$sp["SoTrang"] : "Đang cập nhật"; ?></td></tr>
    <tr><td>Loại</td><td><?php echo h($sp["TenLoai"]); ?> (<?php echo h($sp["TenDM"]); ?>)</td></tr>
  </table>
  <h2 class="ct" style="margin-top:22px">Mô tả</h2>
  <p class="desc"><?php echo !empty($sp["MoTa"]) ? nl2br(h($sp["MoTa"])) : "Đang cập nhật nội dung mô tả cho sản phẩm này..."; ?></p>
</section>

<section class="card pad sec2" id="danhgia">
  <h2 class="ct">Đánh giá từ khách hàng</h2>
  <?php if ($diem["SoLuot"] > 0) { ?>
    <p class="stars big"><?php echo $sao($diem["TB"]); ?> <b><?php echo number_format($diem["TB"], 1); ?>/5</b> <span class="hint">từ <?php echo (int)$diem["SoLuot"]; ?> lượt đánh giá</span></p>
  <?php } ?>
  <?php if ($duocDG) { ?>
    <form action="process.php" method="post" class="rv-form">
      <?php echo csrf_field(); ?><input type="hidden" name="idSP" value="<?php echo (int)$sp["idSP"]; ?>">
      <div class="rate">
        <?php for ($i = 5; $i >= 1; $i--) { ?><input type="radio" id="s<?php echo $i; ?>" name="sosao" value="<?php echo $i; ?>" <?php echo $i == 5 ? "checked" : ""; ?>><label for="s<?php echo $i; ?>" title="<?php echo $i; ?> sao"><i class="fa-solid fa-star"></i></label><?php } ?>
      </div>
      <textarea name="noidung" rows="3" maxlength="1000" minlength="5" required placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."></textarea>
      <button type="submit" name="danhgia" class="btn p">Gửi đánh giá</button>
    </form>
  <?php } elseif (!da_dang_nhap()) { ?>
    <p class="hint"><a href="dangnhap.php?next=<?php echo urlencode("chitiet.php?id=" . (int)$sp["idSP"]); ?>" style="color:var(--pri);font-weight:600">Đăng nhập</a> để đánh giá sau khi mua và nhận hàng.</p>
  <?php } ?>
  <?php if (count($dsDG) == 0) { ?>
    <p class="hint">Chưa có đánh giá nào cho sản phẩm này.</p>
  <?php } else { foreach ($dsDG as $dg) { ?>
    <div class="rv">
      <b><?php echo h($dg["HoTen"]); ?></b> <span class="stars"><?php echo $sao($dg["SoSao"]); ?></span>
      <small><?php echo date("d/m/Y", strtotime($dg["NgayTao"])); ?> · <i class="fa-solid fa-circle-check"></i> Đã mua hàng</small>
      <p><?php echo nl2br(h($dg["NoiDung"])); ?></p>
    </div>
  <?php } } ?>
</section>

<?php if (count($lienQuan) > 0) { ?>
<section class="card sec">
  <div class="sec-h"><i class="fa-solid fa-book"></i><h2>Sản phẩm cùng loại</h2></div>
  <div class="grid">
    <?php foreach ($lienQuan as $row) { $badge = ""; include "includes/card.php"; } ?>
  </div>
</section>
<?php } ?>
<?php } ?>
<?php include "includes/footer.php"; ?>

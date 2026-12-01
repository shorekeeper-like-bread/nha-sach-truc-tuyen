<?php
/* chinhsach.php - các trang thông tin ở chân trang (?trang=dieukhoan|baomat|cuahang|doitra|vanchuyen|thanhtoan) */
require_once "includes/init.php";

$dsTrang = array(
    "dieukhoan" => array("Điều khoản sử dụng", array(
        "Khi đặt hàng, khách hàng cần cung cấp thông tin chính xác về người nhận, số điện thoại và địa chỉ.",
        "Giá bán hiển thị đã gồm VAT. Giá có thể thay đổi theo chương trình khuyến mãi nhưng đơn đã đặt giữ nguyên giá lúc đặt.",
        "Nhà Sách có quyền hủy đơn khi không liên lạc được với người nhận hoặc phát hiện đơn hàng gian lận.")),
    "baomat" => array("Chính sách bảo mật", array(
        "Mật khẩu được mã hóa một chiều (password_hash), nhân viên cửa hàng cũng không xem được.",
        "Thông tin cá nhân chỉ dùng để giao hàng và chăm sóc khách hàng, không chia sẻ cho bên thứ ba.",
        "Khách hàng có thể tự cập nhật thông tin và đổi mật khẩu trong mục Tài khoản của tôi.")),
    "cuahang" => array("Hệ thống cửa hàng", array(
        "Cửa hàng chính: 123 Đường Sách Mẫu, Q.1, TP.HCM (8:00 - 22:00) – địa chỉ minh họa.",
        "Chi nhánh: 45 Đường Thư Viện, Q.5, TP.HCM (8:00 - 21:30) – địa chỉ minh họa.",
        "Hotline: 1900 0000 (số minh họa) · Email: cskh@nhasach.vn")),
    "doitra" => array("Đổi, trả, hoàn tiền", array(
        "Đổi trả trong 7 ngày nếu sách bị lỗi in ấn, rách, thiếu trang hoặc giao sai sản phẩm.",
        "Sản phẩm đổi trả cần còn nguyên tem, hóa đơn và chưa có dấu hiệu sử dụng.",
        "Tiền hoàn được chuyển khoản trong 3-5 ngày làm việc sau khi cửa hàng nhận lại hàng.")),
    "vanchuyen" => array("Chính sách vận chuyển", array(
        "Phí vận chuyển đồng giá " . money(PHI_VAN_CHUYEN) . " toàn quốc.",
        "Miễn phí vận chuyển cho đơn hàng từ " . money(MIEN_PHI_TU) . ".",
        "Nội thành TP.HCM giao trong 1-2 ngày, các tỉnh khác 3-5 ngày.")),
    "thanhtoan" => array("Hình thức thanh toán", array(
        "Thanh toán tiền mặt khi nhận hàng (COD).",
        "Chuyển khoản ngân hàng: STK 0123 456 789 (minh họa) - NHA SACH TRUC TUYEN, nội dung ghi mã đơn hàng.",
        "Đơn chuyển khoản được xác nhận sau khi cửa hàng nhận được tiền.")),
);
$k = $_GET["trang"] ?? "dieukhoan";
if (!isset($dsTrang[$k])) $k = "dieukhoan";

$tieuDe = $dsTrang[$k][0];
$trang = "";
include "includes/header.php";
?>
<nav class="crumb"><a href="index.php">Trang chủ</a> / <?php echo h($tieuDe); ?></nav>
<div class="ac">
  <aside class="card cats"><h3>Thông tin</h3><ul>
    <?php foreach ($dsTrang as $key => $t) { ?>
      <li class="<?php echo $key === $k ? "on" : ""; ?>"><a href="chinhsach.php?trang=<?php echo h($key); ?>"><?php echo h($t[0]); ?></a></li>
    <?php } ?>
  </ul></aside>
  <section class="card pad">
    <h1 class="t"><?php echo h($tieuDe); ?></h1>
    <ul class="policy"><?php foreach ($dsTrang[$k][1] as $dong) { ?><li><?php echo h($dong); ?></li><?php } ?></ul>
  </section>
</div>
<?php include "includes/footer.php"; ?>

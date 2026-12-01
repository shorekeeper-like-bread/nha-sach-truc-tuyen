<?php
/*
 * init.php - được include ở ĐẦU mọi trang:
 * mở session, kết nối CSDL, khôi phục đăng nhập từ cookie, các hàm tiện ích.
 */
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . "/dbcon.php";
if (!empty($dung_quantri)) {                       // trang trong quantri/ đặt $dung_quantri = true trước khi require init.php
    require_once __DIR__ . "/quantritin.php";
    $db = new quantritin;                           // quantritin extends dbcon (giống quantritin extends goc của thầy)
} else {
    $db = new dbcon;
}

define("PHI_VAN_CHUYEN", 30000);
define("MIEN_PHI_TU", 300000);      // đơn từ 300.000 đ được miễn phí vận chuyển
define("SO_SP_MOI_TRANG", 10);      // phân trang: 1 trang 10 sản phẩm

/* ---------- Hàm tiện ích ---------- */

// Chống XSS khi in dữ liệu ra HTML
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

// 269100 -> "269.100 đ"
function money($n) { return number_format((int)$n, 0, ",", ".") . "\u{00A0}đ"; }   // khoảng trắng không xuống dòng

// Giá bán sau giảm = giá gốc * (100 - %giảm) / 100
function giaBan($row) { return (int)round($row["GiaGoc"] * (100 - $row["PhanTramGiam"]) / 100); }

function da_dang_nhap() { return !empty($_SESSION["id"]); }
function la_admin() { return !empty($_SESSION["id"]) && (int)($_SESSION["vaitro"] ?? 0) === 1; }

// Phí vận chuyển: 30.000 đ, miễn phí cho đơn từ 300.000 đ
function phi_van_chuyen($tamTinh) { return ($tamTinh <= 0 || $tamTinh >= MIEN_PHI_TU) ? 0 : PHI_VAN_CHUYEN; }

// Trạng thái đơn hàng: số -> [tên hiển thị, class màu]
function trang_thai_don($tt) {
    $ds = array(0 => array("Chờ xác nhận", "st0"), 1 => array("Đã xác nhận", "st1"), 2 => array("Đang giao", "st2"),
                3 => array("Hoàn thành", "st3"), 4 => array("Đã hủy", "st4"));
    return $ds[(int)$tt] ?? array("Không rõ", "st0");
}
function badge_don($tt) { $t = trang_thai_don($tt); return '<span class="stt ' . $t[1] . '">' . h($t[0]) . '</span>'; }

// Ghi thông tin đăng nhập vào session. Admin đăng nhập ở site public thì vào được trang quản trị luôn.
function luu_dang_nhap($u) {
    session_regenerate_id(true);
    $_SESSION["id"]     = (int)$u["idUser"];
    $_SESSION["hoten"]  = $u["HoTen"];
    $_SESSION["vaitro"] = (int)$u["VaiTro"];
    if ((int)$u["VaiTro"] === 1) {
        $_SESSION["login_id"]    = (int)$u["idUser"];
        $_SESSION["login_user"]  = $u["Email"];
        $_SESSION["login_level"] = 1;
        $_SESSION["login_hoten"] = $u["HoTen"];
        $_SESSION["login_email"] = $u["Email"];
    }
}
function xoa_dang_nhap() {
    unset($_SESSION["id"], $_SESSION["hoten"], $_SESSION["vaitro"],
          $_SESSION["login_id"], $_SESSION["login_user"], $_SESSION["login_level"], $_SESSION["login_hoten"], $_SESSION["login_email"]);
}

// Chuyển trang rồi dừng (dùng trong process.php)
function chuyen_trang($url) { while (ob_get_level() > 0) ob_end_clean(); header("Location: " . $url); exit; }

// Chỉ cho chuyển hướng về file .php nội bộ (chống open redirect)
function safe_next($n) {
    return (is_string($n) && preg_match('/^[a-z]+\.php(\?[A-Za-z0-9_=&%.\-]*)?$/', $n)) ? $n : "index.php";
}

// CSRF token cho các form POST
function csrf_token() {
    if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf"];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">'; }
// Trang quản trị: gửi kèm query hiện tại để xử lý xong quay lại đúng trang/bộ lọc
function back_field($p = "dashboard") {
    return '<input type="hidden" name="back" value="' . h($p) . '"><input type="hidden" name="back_qs" value="' . h($_SERVER["QUERY_STRING"] ?? "") . '">';
}
function csrf_ok() {
    return isset($_POST["csrf"], $_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

// Thông báo 1 lần (flash message): type = success | error | warn
function flash_set($type, $msg) { $_SESSION["flash"] = array("type" => $type, "msg" => $msg); }
function flash_show() {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"]; unset($_SESSION["flash"]);
        echo '<div class="alert ' . h($f["type"]) . '">' . h($f["msg"]) . '</div>';
    }
}

// Cookie "Ghi nhớ đăng nhập" 7 ngày
function set_remember_cookie($value, $het_han) {
    setcookie("remember", $value, array("expires" => $het_han, "path" => "/", "httponly" => true, "samesite" => "Lax"));
}

// Vẽ thanh phân trang: Trước | 1 2 [3] 4 ... 9 | Sau
function render_phantrang($page, $tst, $thamSo, $file) {
    if ($tst <= 1) return;
    $link = function ($p) use ($thamSo, $file) {
        $t = $thamSo; $t["page"] = $p;
        return $file . "?" . http_build_query($t);
    };
    echo '<nav class="pg" aria-label="Phân trang">';
    if ($page > 1) echo '<a href="' . h($link($page - 1)) . '">&laquo; Trước</a>';
    $gap = false;
    for ($i = 1; $i <= $tst; $i++) {
        if ($i == 1 || $i == $tst || abs($i - $page) <= 2) {
            if ($i == $page) echo '<span class="cur">' . $i . '</span>';
            else echo '<a href="' . h($link($i)) . '">' . $i . '</a>';
            $gap = false;
        } elseif (!$gap) {
            echo '<span class="dots">&hellip;</span>';
            $gap = true;
        }
    }
    if ($page < $tst) echo '<a href="' . h($link($page + 1)) . '">Sau &raquo;</a>';
    echo '</nav>';
}

/* ---------- Khôi phục đăng nhập từ cookie "remember" ---------- */
if (empty($_SESSION["id"]) && !empty($_COOKIE["remember"])) {
    $parts = explode(":", $_COOKIE["remember"], 2);
    $u = null;
    if (count($parts) === 2 && ctype_digit($parts[0])) {
        $u = $db->GetUserByRemember((int)$parts[0], hash("sha256", $parts[1]));
    }
    if ($u) {
        luu_dang_nhap($u);
    } else {
        set_remember_cookie("", time() - 3600);     // cookie sai/hết hạn -> xóa
    }
}

/* ---------- Mỗi lần tải trang: kiểm tra lại tài khoản trong CSDL ----------
   Admin vừa KHÓA tài khoản / đổi vai trò thì có hiệu lực ngay, không phải đợi người đó đăng xuất. */
if (da_dang_nhap()) {
    $uHienTai = $db->GetUser($_SESSION["id"]);
    if (!$uHienTai || (int)$uHienTai["TrangThai"] !== 1) {
        xoa_dang_nhap();
        set_remember_cookie("", time() - 3600);
        flash_set("error", "Tài khoản của bạn đã bị khóa hoặc không còn tồn tại. Vui lòng liên hệ cửa hàng.");
    } else {
        $_SESSION["hoten"]  = $uHienTai["HoTen"];
        $_SESSION["vaitro"] = (int)$uHienTai["VaiTro"];
        if ((int)$uHienTai["VaiTro"] === 1 && empty($_SESSION["login_id"])) {
            luu_dang_nhap($uHienTai);                     // vừa được cấp quyền admin: vào được trang quản trị luôn
        } elseif ((int)$uHienTai["VaiTro"] !== 1) {
            unset($_SESSION["login_id"], $_SESSION["login_user"], $_SESSION["login_level"], $_SESSION["login_hoten"], $_SESSION["login_email"]);
        }
    }
}

// Số lượng hàng trong giỏ (hiển thị trên header)
$soGioHang = da_dang_nhap() ? $db->DemGioHang($_SESSION["id"]) : 0;

<?php
/* thongtinsach.php - giữ lại tên cũ, chuyển sang trang chi tiết mới (chitiet.php) */
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 1;
header("Location: chitiet.php?id=" . $id);
exit;

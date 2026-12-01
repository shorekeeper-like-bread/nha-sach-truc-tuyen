<?php /* card.php - 1 thẻ sản phẩm. Cần có sẵn biến $row (record sản phẩm), $badge (nhãn, có thể rỗng) */ ?>
<a class="pc" href="chitiet.php?id=<?php echo (int)$row["idSP"]; ?>">
  <?php if (!empty($badge)) { ?><span class="bdg"><?php echo h($badge); ?></span><?php } ?>
  <div class="cov"><img src="<?php echo h($row["UrlHinh"]); ?>" alt="<?php echo h($row["TenSP"]); ?>" loading="lazy"></div>
  <h4><?php echo h($row["TenSP"]); ?></h4>
  <div class="pr">
    <span class="now"><?php echo money(giaBan($row)); ?></span>
    <?php if ($row["PhanTramGiam"] > 0) { ?><span class="tag">-<?php echo (int)$row["PhanTramGiam"]; ?>%</span><?php } ?>
  </div>
  <div class="old<?php echo $row["PhanTramGiam"] > 0 ? "" : " none"; ?>"><?php echo $row["PhanTramGiam"] > 0 ? money($row["GiaGoc"]) : "&nbsp;"; ?></div>
</a>

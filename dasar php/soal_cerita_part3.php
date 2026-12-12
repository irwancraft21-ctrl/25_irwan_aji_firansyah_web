<?php
$hargaProduk = 120000;
$diskon = ($hargaProduk > 100000) ? 0.20 * $hargaProduk : 0;
$hargaBayar = $hargaProduk - $diskon;

echo "Harga yang harus dibayar: Rp " . number_format($hargaBayar, 0, ',', '.');
?>
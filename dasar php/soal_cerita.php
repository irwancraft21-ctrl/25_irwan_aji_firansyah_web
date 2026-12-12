<?php
$totalKursi = 45;
$kursiDitempati = 28;
$kursiKosong = $totalKursi - $kursiDitempati;
$persenKosong = ($kursiKosong / $totalKursi) * 100;

echo "Kursi kosong: $kursiKosong <br>";
echo "Persentase kursi kosong: " . round($persenKosong, 2) . "%";
?>
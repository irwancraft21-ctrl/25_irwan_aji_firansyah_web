<?php
$nilaiMatematika = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];
sort($nilaiMatematika);

$nilaiTengah = array_slice($nilaiMatematika, 2, 6);
$totalNilai = array_sum($nilaiTengah);
$rataRata = $totalNilai / count($nilaiTengah);

echo "Total nilai: $totalNilai <br>";
echo "Rata-rata nilai: " . round($rataRata, 2);
?>
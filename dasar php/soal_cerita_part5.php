<?php
$nilaiSiswa = [
    ['Alice', 85],
    ['Bob', 92],
    ['Charlie', 78],
    ['David', 64],
    ['Eva', 90],
];

$total = 0;
foreach ($nilaiSiswa as $siswa) {
    $total += $siswa[1];
}

$rataRata = $total / count($nilaiSiswa);

echo "Rata-rata kelas: $rataRata <br>";
echo "Siswa di atas rata-rata:<br>";

foreach ($nilaiSiswa as $siswa) {
    if ($siswa[1] > $rataRata) {
        echo "Nama: {$siswa[0]}, Nilai: {$siswa[1]} <br>";
    }
}
?>
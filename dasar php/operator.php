<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;

echo "Hasil Tambah: $hasilTambah <br>";
echo "Hasil Kurang: $hasilKurang <br>";
echo "Hasil Kali: $hasilKali <br>";
echo "Hasil Bagi: $hasilBagi <br>";
echo "Sisa Bagi: $sisaBagi <br>";
echo "Pangkat: $pangkat <br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "\$a == \$b : "; var_dump($hasilSama); echo "<br>";
echo "\$a != \$b : "; var_dump($hasilTidakSama); echo "<br>";
echo "\$a < \$b  : "; var_dump($hasilLebihKecil); echo "<br>";
echo "\$a > \$b  : "; var_dump($hasilLebihBesar); echo "<br>";
echo "\$a <= \$b : "; var_dump($hasilLebihKecilSama); echo "<br>";
echo "\$a >= \$b : "; var_dump($hasilLebihBesarSama); echo "<br>";

$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;

echo "\$a && \$b : "; var_dump($hasilAnd); echo "<br>";
echo "\$a || \$b : "; var_dump($hasilOr); echo "<br>";
echo "!\$a      : "; var_dump($hasilNotA); echo "<br>";
echo "!\$b      : "; var_dump($hasilNotB); echo "<br>";

$a += $b; echo "Setelah \$a += \$b : $a <br>";
$a -= $b; echo "Setelah \$a -= \$b : $a <br>";
$a *= $b; echo "Setelah \$a *= \$b : $a <br>";
$a /= $b; echo "Setelah \$a /= \$b : $a <br>";
$a %= $b; echo "Setelah \$a %= \$b : $a <br>";

$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "\$a === \$b : "; var_dump($hasilIdentik); echo "<br>";
echo "\$a !== \$b : "; var_dump($hasilTidakIdentik); echo "<br>";
?>
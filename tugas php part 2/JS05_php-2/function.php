<?php
// Membuat fungsi dengan nilai default pada parameter $salam
function perkenalan($nama, $salam = "Assalamualaikum") {
    echo $salam . ", ";
    echo "Perkenalkan, nama saya " . $nama . "<br/>";
    echo "Senang berkenalan dengan Anda<br/>";
}

// Memanggil fungsi dengan dua argumen
perkenalan("Hamdana", "Hallo");
echo "<hr>";

$saya = "Elok";
$ucapanSalam = "Selamat pagi";

// Memanggil lagi tanpa mengisi parameter salam
perkenalan($saya);
?>
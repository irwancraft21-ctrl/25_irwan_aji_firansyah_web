<?php
// Membuat fungsi
function hitungUmur($thn_lahir, $thn_sekarang) {
    $umur = $thn_sekarang - $thn_lahir;
    return $umur;
}

function perkenalan($nama, $salam = "Assalamualaikum") {
    echo $salam . ", ";
    echo "Perkenalkan, nama saya " . $nama . "<br/>";
    // Memanggil fungsi lain di dalam fungsi perkenalan
    echo "Saya berusia " . hitungUmur(2007, 2026) . " tahun<br/>";
    echo "Senang berkenalan dengan anda<br/>";
}

// Memanggil fungsi perkenalan
perkenalan("Elok");
?>
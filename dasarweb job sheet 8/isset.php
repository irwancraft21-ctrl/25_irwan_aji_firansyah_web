<?php
$umur = 20;
if (isset($umur) && $umur >= 18) {
    echo "anda sudah dewasa.";
} else {
    echo "anda belum dewasa atau variabel 'umur' tidak ditemukan.";
}

$data = array("nama" => "jane", "usia" =>25);
if (isset($data["nama"])) {
    echo "nama: " . $data["nama"];
} else {
    echo "variabel 'nama' tidak ditemukan dalam array.";
}
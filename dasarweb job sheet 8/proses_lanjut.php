<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedBuah = $_POST['buah'] ?? '';
    $selectedWarna = isset($_POST['warna']) ? $_POST['warna'] : [];
    $selectedJenisKelamin = $_POST['jenis_kelamin'] ?? 'Tidak dipilih';

    echo "Anda memilih buah: " . htmlspecialchars($selectedBuah, ENT_QUOTES, 'UTF-8') . "<br>";

    if (!empty($selectedWarna)) {
        $warnaAman = array_map(fn($w) => htmlspecialchars($w, ENT_QUOTES, 'UTF-8'), $selectedWarna);
        echo "Warna favorit Anda: " . implode(", ", $warnaAman) . "<br>";
    } else {
        echo "Anda tidak memilih warna favorit.<br>";
    }

    echo "Jenis kelamin Anda: " . htmlspecialchars($selectedJenisKelamin, ENT_QUOTES, 'UTF-8');
}
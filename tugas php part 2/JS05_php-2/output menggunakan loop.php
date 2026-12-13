<!DOCTYPE html>
<html>
<head>
    <title>Array Terindeks dengan Loop</title>
</head>
<body>
    <h2>Array Terindeks (Menggunakan Loop)</h2>
    <?php
    $Listdosen = ["Elok Nur Hamdana", "Unggul Pamenang", "Bagas Nugraha"];

    echo "<strong>Menggunakan foreach:</strong><br>";
    foreach ($Listdosen as $dosen) {
        echo $dosen . "<br>";
    }

    echo "<br><strong>Menggunakan for:</strong><br>";
    for ($i = 0; $i < count($Listdosen); $i++) {
        echo $Listdosen[$i] . "<br>";
    }
    ?>
</body>
</html>
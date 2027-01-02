<?php
include "koneksi.php";

$sql = "CREATE TABLE user (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
)";

$result = mysqli_query($connect, $sql);
if (!$result) {
    echo "Gagal membuat tabel: " . mysqli_error($connect);
}
?>
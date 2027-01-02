<?php
include "koneksi.php";

$sql = "INSERT INTO user (username, password)
        VALUES ('admin', MD5('123'))";

$result = mysqli_query($connect, $sql);
if ($result) {
    echo "Data user berhasil dimasukkan.";
} else {
    echo "Gagal insert data: " . mysqli_error($connect);
}
?>
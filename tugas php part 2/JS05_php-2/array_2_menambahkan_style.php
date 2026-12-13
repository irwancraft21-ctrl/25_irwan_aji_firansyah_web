<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Dosen (Array Asosiatif)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9fafb;
        }
        h2 {
            color: #1f2937;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background-color: #2563eb;
            color: #ffffff;
            width: 35%;
        }
        tr:hover {
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>
    <h2>Profil Dosen</h2>
    <?php
    $Dosen = [
        'nama' => 'Elok Nur Hamdana',
        'domisili' => 'Malang',
        'jenis_kelamin' => 'Perempuan'
    ];
    ?>
    <table>
        <tr>
            <th>Nama</th>
            <td><?= $Dosen['nama']; ?></td>
        </tr>
        <tr>
            <th>Domisili</th>
            <td><?= $Dosen['domisili']; ?></td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td><?= $Dosen['jenis_kelamin']; ?></td>
        </tr>
    </table>
</body>
</html>
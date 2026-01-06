<?php

require "koneksi.php";

$semuaData = $koneksi->query("SELECT * FROM siswa ORDER BY nomor DESC")->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar</title>
    <style>
        body {
            background-color: #FF8C9E;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: calibri;
        }
        
        .container {
            border-radius: 10px;
            background-color: #F7B5CA;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            padding: 50px;          
        }

        h2 {
            font-size: larger;
            text-align: center;
            color: black;
        }

        table {
            border-collapse: collapse;
            border: 1px solid black;
        }

        th {
            background-color: #F0A8D0;
            border: 1px solid black;
            text-align: center;
            padding: 5px;
            font-family: calibri;
        }

        td {
            border: 1px solid black;
            text-align: center;
            padding: 5px;
            font-family: calibri;
        }

        button {
            border: none;
            border-radius: 10px;
            margin-top: 2px;
            background-color: #C75B7A;
            color: white;
            padding: 5px 15px;
            width: 20%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Pendaftar Siswa Baru<br>SMK Telkom Lampung<br>Tahun 2024/2025</h2>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>Asal Sekolah</th>
                    <th>Tanggal Lahir</th>
                    <th>Agama</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semuaData as $data) : ?>
                    <tr>
                        <td><?= $data['nomor'] ?></td>
                        <td><?= $data['nama'] ?></td>
                        <td><?= $data['jurusan'] ?></td>
                        <td><?= $data['jenis_kelamin'] ?></td>
                        <td><?= $data['asal_sekolah'] ?></td>
                        <td><?= $data['tanggal_lahir'] ?></td>
                        <td><?= $data['agama'] ?></td>
                        <td><?= $data['alamat'] ?></td>
                        <td><?= $data['no_telepon'] ?></td>
                        <td><?= $data['email'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="register.php" style="display: flex; justify-content: center; margin-top: 20px; text-decoration: none;">
            <button class="register-button">Register</button>
        </a>
    </div>
</body>
</html>

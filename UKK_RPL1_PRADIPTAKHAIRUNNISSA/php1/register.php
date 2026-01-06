<?php

require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];

    $koneksi->query("INSERT INTO siswa (nama, jurusan, jenis_kelamin, asal_sekolah, tanggal_lahir, agama, alamat, no_telepon, email) 
    VALUES ('$nama', '$jurusan', '$jenis_kelamin', '$asal_sekolah', '$tanggal_lahir', '$agama', '$alamat', '$no_telepon', '$email')");

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: calibri;
            background-color: #FF8C9E;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #F7B5CA;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            width: 500px;
            padding: 20px;
            margin-top: 50px;
            margin-bottom: 2px;
        }

        h2 {
            text-align: center;
            font-size: large;
            color: black;
        }

        label {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        input,
        select {
            font-family: calibri;
            border-radius: 5px;
            margin-top: 5px;
            margin-bottom: 10px;
            width: 100%;
            padding: 5px 15px;
            background-color: #FBFBFB;
        }

        button {
            border: none;
            border-radius: 10px;
            margin-bottom: 5px;
            margin-top: 2px;
            background-color: #C75B7A;
            color: white;
            padding: 5px 15px;
            width: 100%;
            align-items: center;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pendaftaran Siswa Baru<br>SMK Telkom Lampung<br>Tahun 2024/2025</h2>
        <form method="POST">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan Nama Lengkap" required>
            
            <label for="jurusan">Jurusan</label>
            <select name="jurusan" id="jurusan" required>
                <option value="Pilih Jurusan">Pilih Jurusan</option>
                <option value="RPL">RPL</option>
                <option value="TKJ">TKJ</option>
                <option value="TJAT">TJAT</option>
                <option value="ANIMASI">ANIMASI</option>
            </select>

            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" required>
                <option value="Pilih Jenis Kelamin">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan Asal Sekolah" required>

            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>

            <label for="agama">Agama</label>
            <select name="agama" id="agama" required>
                <option value="Pilih Agama">Pilih Agama</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katholik">Katholik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            </select>

            <label for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" placeholder="Masukkan Alamat Lengkap" required>

            <label for="no_telepon">No. Telepon</label>
            <input type="number" id="no_telepon" name="no_telepon" placeholder="Masukkan No. Telepon" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan Email" required>

            <button type="submit">Daftar</button>
        </form>
    </div>
</body>
</html>

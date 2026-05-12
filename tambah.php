<?php
require_once 'config/koneksi.php';
if (isset($_POST['simpan'])) {
    $nama = $conn->real_escape_string($_POST['nama_siswa']);
    $ket  = $_POST['keterangan'];
    $tgl  = $_POST['tanggal'];
    $conn->query("INSERT INTO tb_cibil (nama_siswa, keterangan, tanggal) VALUES ('$nama', '$ket', '$tgl')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #000428; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .glass-form { background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); width: 350px; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
        h2 { color: #00f2fe; margin-bottom: 30px; text-align: center; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; background: rgba(255,255,255,0.1); border: none; border-radius: 8px; color: white; outline: none; transition: 0.3s; box-sizing: border-box; }
        input:focus { background: rgba(255,255,255,0.2); box-shadow: 0 0 10px #00f2fe; }
        button { width: 100%; padding: 12px; background: #ff0055; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #ff2a6d; transform: scale(1.02); box-shadow: 0 0 15px #ff0055; }
        .back { display: block; text-align: center; margin-top: 15px; color: #aaa; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <form class="glass-form" method="POST">
        <h2>Tambah Absen</h2>
        <input type="text" name="nama_siswa" placeholder="Nama Siswa" required>
        <select name="keterangan" required>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
        </select>
        <input type="date" name="tanggal" required>
        <button type="submit" name="simpan">SIMPAN DATA</button>
        <a href="index.php" class="back">← Kembali</a>
    </form>
</body>
</html>
<?php
require_once 'config/koneksi.php';
$id = $conn->real_escape_string($_GET['id']);
$data = $conn->query("SELECT * FROM tb_cibil WHERE id='$id'")->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $conn->real_escape_string($_POST['nama_siswa']);
    $ket  = $_POST['keterangan'];
    $tgl  = $_POST['tanggal'];
    $conn->query("UPDATE tb_cibil SET nama_siswa='$nama', keterangan='$ket', tanggal='$tgl' WHERE id='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #000428; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .glass-form { background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); width: 350px; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
        h2 { color: #00f2fe; text-align: center; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; background: rgba(255,255,255,0.1); border: none; border-radius: 8px; color: white; outline: none; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #00f2fe; border: none; border-radius: 8px; color: #000; font-weight: bold; cursor: pointer; }
        button:hover { background: #4facfe; box-shadow: 0 0 15px #00f2fe; }
    </style>
</head>
<body>
    <form class="glass-form" method="POST">
        <h2>Update Data</h2>
        <input type="text" name="nama_siswa" value="<?= $data['nama_siswa']; ?>" required>
        <select name="keterangan" required>
            <option value="Hadir" <?= $data['keterangan']=='Hadir'?'selected':'';?>>Hadir</option>
            <option value="Izin" <?= $data['keterangan']=='Izin'?'selected':'';?>>Izin</option>
            <option value="Sakit" <?= $data['keterangan']=='Sakit'?'selected':'';?>>Sakit</option>
        </select>
        <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>
        <button type="submit" name="update">UPDATE DATA</button>
        <a href="index.php" style="display:block; text-align:center; color:white; margin-top:10px;">Batal</a>
    </form>
</body>
</html>
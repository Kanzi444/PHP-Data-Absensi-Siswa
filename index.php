<?php
require_once 'config/koneksi.php';
$query = "SELECT * FROM tb_cibil ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Absensi Kanzi</title>
    <style>
        :root {
            --aqua: #00f2fe;
            --crimson: #ff0055;
            --glass: rgba(255, 255, 255, 0.1);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top left, #004e92, #000428);
            color: white;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.5);
        }
        h2 { text-align: center; color: var(--aqua); text-shadow: 0 0 20px var(--aqua); }
        .btn-add {
            background: linear-gradient(45deg, var(--aqua), #4facfe);
            color: #000;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .btn-add:hover { transform: scale(1.05); box-shadow: 0 0 20px var(--aqua); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: rgba(255, 255, 255, 0.05); padding: 15px; border-bottom: 2px solid var(--aqua); color: var(--aqua); }
        td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: center; }
        tr:hover { background: rgba(255, 255, 255, 0.05); cursor: pointer; }
        .action-link { text-decoration: none; font-weight: bold; padding: 5px 10px; border-radius: 5px; }
        .edit { color: var(--aqua); }
        .delete { color: var(--crimson); }
        .edit:hover, .delete:hover { background: rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body>
    <div class="glass-card">
        <h2>Daftar Absensi Siswa</h2>
        <a href="tambah.php" class="btn-add">+ Input Data Baru</a>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
                    <td><b><?= htmlspecialchars($row['keterangan']); ?></b></td>
                    <td><?= $row['tanggal']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="action-link edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="action-link delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
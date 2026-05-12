<?php
require_once 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    // Logika hapus
    if ($conn->query("DELETE FROM tb_cibil WHERE id='$id'")) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
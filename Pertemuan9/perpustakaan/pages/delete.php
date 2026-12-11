<?php
require_once __DIR__ . "/../controller/buku.php";
$buku = new Buku();

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $data = $buku->getBukuById($id);
    if ($data) {
        $buku->hapusFileCover($data['cover']);
    }
    $buku->deleteBuku($id);
    echo "<script>
        alert('Data buku berhasil dihapus');
        window.location.href='../index.php';
    </script>";
} else {
    echo "<script>
        alert('ID buku tidak ditemukan');
        window.location.href='../index.php';
    </script>";
}
?>

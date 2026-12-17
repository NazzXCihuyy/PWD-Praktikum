<?php
// Halaman ini hanya dapat diakses setelah login
require_once __DIR__ . "/../auth/session.php";
require_once __DIR__ . "/../controller/buku.php";

$session = new Session("../auth/loginForm.php");
$buku = new Buku();

$id = isset($_GET['id']) ? $_GET['id'] : null;
$isEdit = !empty($id);
$data = null;

if ($isEdit) {
    $data = $buku->getBukuById($id);
    if (!$data) {
        echo "<script>alert('Buku tidak ditemukan'); window.location.href='../index.php';</script>";
        exit;
    }
}

$error = '';

// CREATE
if (isset($_POST['submit'])) {
    $cover = $buku->uploadCover($_FILES['cover']);
    $input = [
        'judul'        => trim($_POST['judul']),
        'penulis'      => trim($_POST['penulis']),
        'penerbit'     => trim($_POST['penerbit']),
        'edisi'        => trim($_POST['edisi']),
        'tahun_terbit' => (int) $_POST['tahun_terbit'],
        'stok'         => max(0, (int) $_POST['stok']),
        'cover'        => $cover,
    ];
    if ($buku->addBuku($input)) {
        echo "<script>alert('Data buku berhasil disimpan'); window.location.href='../index.php';</script>";
        exit;
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $cover = $data['cover'];
    $coverBaru = $buku->uploadCover($_FILES['cover']);
    if ($coverBaru) {
        $buku->hapusFileCover($cover);
        $cover = $coverBaru;
    }
    $input = [
        'judul'        => trim($_POST['judul']),
        'penulis'      => trim($_POST['penulis']),
        'penerbit'     => trim($_POST['penerbit']),
        'edisi'        => trim($_POST['edisi']),
        'tahun_terbit' => (int) $_POST['tahun_terbit'],
        'stok'         => max(0, (int) $_POST['stok']),
        'cover'        => $cover,
    ];
    if ($buku->updateBuku($id, $input)) {
        echo "<script>alert('Data buku berhasil diperbarui'); window.location.href='../index.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; margin: 0; padding: 40px 20px; }
        .container { max-width: 650px; margin: auto; background: #fff; padding: 30px; border: 1px solid #e5e5e5; border-radius: 8px; }
        h1 { margin-top: 0; font-size: 26px; }
        .subtitle { color: #777; font-size: 14px; line-height: 1.6; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: bold; }
        input { width: 100%; padding: 11px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus { outline: none; border-color: #888; }
        .button-group { display: flex; gap: 10px; margin-top: 25px; }
        button, .kembali { padding: 10px 16px; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .simpan { background: #333; color: #fff; }
        .simpan:hover { background: #555; }
        .kembali { background: #eee; color: #333; }
        .kembali:hover { background: #ddd; }
        .cover-preview { width: 110px; margin-bottom: 10px; border-radius: 5px; }
    </style>
</head>

<body>
    <div class="container">
        <h1><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></h1>
        <p class="subtitle">
            <?= $isEdit
                ? 'Perbarui jumlah stok atau edisi buku yang sudah ada di perpustakaan.'
                : 'Masukkan informasi buku baru untuk ditambahkan ke koleksi perpustakaan.' ?>
        </p>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku"
                    value="<?= htmlspecialchars($data['judul'] ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" placeholder="Nama penulis"
                        value="<?= htmlspecialchars($data['penulis'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit"
                        value="<?= htmlspecialchars($data['penerbit'] ?? '') ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="edisi">Edisi</label>
                    <input type="text" id="edisi" name="edisi" placeholder="Contoh: Edisi 2"
                        value="<?= htmlspecialchars($data['edisi'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1000" max="2100"
                        value="<?= htmlspecialchars($data['tahun_terbit'] ?? date('Y')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" min="0"
                        value="<?= htmlspecialchars($data['stok'] ?? 1) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="cover">Cover Buku (opsional)</label>
                <?php if ($isEdit && !empty($data['cover'])): ?>
                    <p>Cover saat ini:</p>
                    <img src="../images/<?= htmlspecialchars($data['cover']) ?>" alt="Cover buku" class="cover-preview">
                    <p class="subtitle">Kosongkan jika tidak ingin mengganti cover.</p>
                <?php endif; ?>
                <input type="file" id="cover" name="cover" accept="image/*">
            </div>

            <div class="button-group">
                <button type="submit" name="<?= $isEdit ? 'update' : 'submit' ?>" class="simpan">
                    <?= $isEdit ? 'Update Buku' : 'Simpan Buku' ?>
                </button>
                <a href="../index.php" class="kembali">Kembali</a>
            </div>
        </form>
    </div>
</body>

</html>

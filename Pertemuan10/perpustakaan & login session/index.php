<?php
// Memanggil class Session untuk memeriksa login (jika belum login diarahkan ke halaman login)
require_once __DIR__ . "/auth/session.php";
require_once __DIR__ . "/controller/buku.php";

$session = new Session("auth/loginForm.php");
$buku = new Buku();

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$daftarBuku = $buku->getAllBuku($keyword);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; margin: 0; padding: 40px 20px; }
        .container { max-width: 1000px; margin: auto; }
        header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; }
        h1 { margin: 0; font-size: 28px; }
        .subtitle { color: #777; font-size: 14px; margin: 5px 0 0; }
        .toolbar { display: flex; gap: 10px; margin-bottom: 20px; }
        .toolbar input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .btn { padding: 10px 16px; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-dark { background: #333; color: #fff; }
        .btn-dark:hover { background: #555; }
        .btn-light { background: #eee; color: #333; }
        .btn-light:hover { background: #ddd; }
        .btn-danger { background: #c0392b; color: #fff; }
        .btn-danger:hover { background: #a93226; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card { background: #fff; border: 1px solid #e5e5e5; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; }
        .cover { width: 100%; height: 260px; object-fit: cover; background: #ddd; }
        .no-cover { width: 100%; height: 260px; background: #e8e8e8; display: flex; align-items: center; justify-content: center; color: #999; font-size: 14px; }
        .info { padding: 15px; flex: 1; }
        .info h3 { margin: 0 0 6px; font-size: 17px; }
        .info p { margin: 3px 0; font-size: 13px; color: #666; }
        .stok { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .stok.ada { background: #d5f5e3; color: #1e8449; }
        .stok.habis { background: #fadbd8; color: #c0392b; }
        .actions { display: flex; gap: 8px; padding: 0 15px 15px; }
        .actions form { margin: 0; }
        .welcome { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
        .header-actions { display: flex; gap: 10px; align-items: center; }
        .form-logout { margin: 0; }
        .btn-logout { background: #fce8e8; color: #c0392b; }
        .btn-logout:hover { background: #f5d5d5; }
        .kosong { text-align: center; color: #777; padding: 60px 0; background: #fff; border: 1px solid #e5e5e5; border-radius: 8px; }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div>
                <div class="welcome">Selamat Datang, <?= htmlspecialchars($session->login_user) ?>!</div>
                <h1>Perpustakaan Digital</h1>
                <p class="subtitle">Kelola koleksi buku: tambah, lihat, perbarui stok/edisi, dan hapus.</p>
            </div>
            <div class="header-actions">
                <a href="pages/form.php" class="btn btn-dark">+ Tambah Buku</a>
                <form method="post" class="form-logout" onsubmit="return confirm('Yakin ingin logout?')">
                    <button type="submit" name="logout" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <form method="get" class="toolbar">
            <input type="text" name="q" placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-dark">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="index.php" class="btn btn-light">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (empty($daftarBuku)): ?>
            <div class="kosong">Belum ada data buku.</div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($daftarBuku as $b): ?>
                    <div class="card">
                        <?php if (!empty($b['cover'])): ?>
                            <img class="cover" src="images/<?= htmlspecialchars($b['cover']) ?>" alt="Cover <?= htmlspecialchars($b['judul']) ?>">
                        <?php else: ?>
                            <div class="no-cover">Tanpa Cover</div>
                        <?php endif; ?>

                        <div class="info">
                            <h3><?= htmlspecialchars($b['judul']) ?></h3>
                            <p>Penulis: <?= htmlspecialchars($b['penulis']) ?></p>
                            <p>Penerbit: <?= htmlspecialchars($b['penerbit']) ?></p>
                            <p><?= htmlspecialchars($b['edisi']) ?> &bull; <?= htmlspecialchars($b['tahun_terbit']) ?></p>
                            <span class="stok <?= $b['stok'] > 0 ? 'ada' : 'habis' ?>">
                                <?= $b['stok'] > 0 ? 'Stok: ' . (int) $b['stok'] : 'Stok habis' ?>
                            </span>
                        </div>

                        <div class="actions">
                            <a href="pages/form.php?id=<?= $b['id'] ?>" class="btn btn-light btn-sm">Edit</a>
                            <form method="post" action="pages/delete.php"
                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>

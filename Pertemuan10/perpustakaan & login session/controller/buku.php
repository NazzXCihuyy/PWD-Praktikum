<?php
require_once __DIR__ . "/../config/koneksi.php";

class Buku
{
    private $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    // READ: semua buku (opsional pencarian)
    public function getAllBuku($keyword = '')
    {
        if ($keyword !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM buku WHERE judul LIKE :k OR penulis LIKE :k ORDER BY id DESC"
            );
            $stmt->execute(['k' => "%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM buku ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    // READ: satu buku berdasarkan id
    public function getBukuById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // CREATE
    public function addBuku($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO buku (judul, penulis, penerbit, edisi, tahun_terbit, stok, cover)
             VALUES (:judul, :penulis, :penerbit, :edisi, :tahun_terbit, :stok, :cover)"
        );
        return $stmt->execute($data);
    }

    // UPDATE
    public function updateBuku($id, $data)
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            "UPDATE buku SET judul = :judul, penulis = :penulis, penerbit = :penerbit,
             edisi = :edisi, tahun_terbit = :tahun_terbit, stok = :stok, cover = :cover
             WHERE id = :id"
        );
        return $stmt->execute($data);
    }

    // DELETE
    public function deleteBuku($id)
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Upload cover: mengembalikan nama file baru, atau null jika gagal
    public function uploadCover($file)
    {
        if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) || $file['size'] > 2 * 1024 * 1024) {
            return null;
        }
        $nama = uniqid('cover_') . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], __DIR__ . "/../images/" . $nama)) {
            return $nama;
        }
        return null;
    }

    public function hapusFileCover($nama)
    {
        if ($nama) {
            $path = __DIR__ . "/../images/" . basename($nama);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}

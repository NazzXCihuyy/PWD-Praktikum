<?php

// Menghubungkan file koneksi.php untuk menggunakan konfigurasi database
require_once __DIR__ . "/../config/koneksi.php";

// Membuat class Session untuk menangani sesi login dan logout pengguna
class Session
{
    // Menyimpan koneksi database (PDO)
    private $db;

    // Menyimpan nama pengguna yang sedang login
    public $login_user;

    // Menyimpan lokasi halaman login (relatif terhadap file yang memanggil)
    private $loginPath;

    // Constructor dijalankan otomatis ketika objek Session dibuat
    // $loginPath: dari index.php -> "auth/loginForm.php", dari folder pages -> "../auth/loginForm.php"
    function __construct($loginPath = "auth/loginForm.php")
    {
        $this->loginPath = $loginPath;

        // Memulai session jika belum dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->db = getConnection();

        // Memeriksa apakah pengguna memiliki sesi login yang valid
        $this->check_session();

        // Memeriksa apakah pengguna melakukan proses logout
        $this->logout();
    }

    // Method untuk memeriksa status sesi login pengguna
    function check_session()
    {
        // Jika belum login, arahkan ke halaman login
        if (!isset($_SESSION['username'])) {
            header("Location: " . $this->loginPath);
            exit;
        }

        // Mengambil nama pengguna berdasarkan username di session
        $stmt = $this->db->prepare("SELECT nama FROM user WHERE username = :username");
        $stmt->execute(['username' => $_SESSION['username']]);
        $row = $stmt->fetch();

        // Jika data pengguna tidak ditemukan, hapus session lalu arahkan ke login
        if (!$row) {
            session_destroy();
            header("Location: " . $this->loginPath);
            exit;
        }

        // Menyimpan nama pengguna ke property login_user
        $this->login_user = $row['nama'];
    }

    // Method untuk menangani proses logout pengguna
    function logout()
    {
        // Memeriksa apakah tombol logout dikirim melalui form POST
        if (isset($_POST['logout'])) {
            $_SESSION = [];
            session_destroy();
            header("Location: " . $this->loginPath);
            exit;
        }
    }
}

<?php

// Memanggil file koneksi.php untuk menggunakan konfigurasi database
require_once __DIR__ . "/../config/koneksi.php";

// Membuat class Login untuk menangani proses login pengguna
class Login
{
    // Menyimpan objek koneksi database (PDO)
    private $db;

    // Constructor dijalankan otomatis saat objek Login dibuat
    function __construct()
    {
        // Memeriksa apakah session belum dimulai
        if (session_status() === PHP_SESSION_NONE) {
            // Memulai session agar dapat menyimpan data login pengguna
            session_start();
        }

        // Membuat koneksi ke database
        $this->db = getConnection();

        // Memanggil method check_login() untuk memeriksa proses login
        $this->check_login();
    }

    // Method untuk memeriksa dan memproses login pengguna
    function check_login()
    {
        // Memeriksa apakah tombol login telah ditekan
        if (isset($_POST['login'])) {

            // Mengambil username dan password dari form login
            $user = trim($_POST['username']);
            $pass = $_POST['password'];

            // Memeriksa apakah username atau password kosong
            if (empty($user) || empty($pass)) {
                echo "<script>alert('Username atau password tidak boleh kosong');</script>";
                return;
            }

            // Mencari username pada tabel user (prepared statement mencegah SQL Injection)
            $stmt = $this->db->prepare("SELECT username, password FROM user WHERE username = :username");
            $stmt->execute(['username' => $user]);
            $row = $stmt->fetch();

            // Memeriksa apakah username ditemukan
            if ($row) {

                // Memeriksa apakah password sesuai dengan hash di database
                if (password_verify($pass, $row['password'])) {

                    // Membuat ulang session ID untuk meningkatkan keamanan setelah login
                    session_regenerate_id(true);

                    // Menyimpan username pengguna ke dalam session
                    $_SESSION['username'] = $row['username'];

                    // Menampilkan pesan berhasil dan mengarahkan ke halaman utama
                    echo "<script>
                        alert('Login Berhasil');
                        window.location.href = '../index.php';
                        </script>";
                    exit;
                } else {
                    echo "<script>alert('Username atau password salah');</script>";
                }
            } else {
                echo "<script>alert('Username tidak terdaftar');</script>";
            }
        }
    }
}

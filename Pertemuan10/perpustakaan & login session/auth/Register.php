<?php

// Menghubungkan file koneksi.php untuk menggunakan konfigurasi database
require_once __DIR__ . "/../config/koneksi.php";

// Membuat class Register untuk menangani proses registrasi pengguna
class Register
{
    // Menyimpan koneksi database (PDO)
    private $db;

    // Constructor dijalankan otomatis ketika objek Register dibuat
    function __construct()
    {
        $this->db = getConnection();
    }

    // Method untuk menjalankan proses registrasi pengguna
    function register()
    {
        // Mengambil data dari form registrasi
        $user = trim($_POST['username']);
        $pass = $_POST['password'];
        $nama = trim($_POST['nama']);

        // Memeriksa apakah ada data yang masih kosong
        if (empty($user) || empty($pass) || empty($nama)) {
            echo "<script>alert('Data tidak boleh kosong');</script>";
            return;
        }

        // Memeriksa apakah username sudah terdaftar
        $stmt = $this->db->prepare("SELECT username FROM user WHERE username = :username");
        $stmt->execute(['username' => $user]);

        if ($stmt->fetch()) {
            echo "<script>alert('Username sudah tersedia');</script>";
        } else {
            // Mengenkripsi password menggunakan hashing bawaan PHP
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            // Menyimpan data pengguna baru
            $stmt = $this->db->prepare(
                "INSERT INTO user (username, password, nama) VALUES (:username, :password, :nama)"
            );

            if ($stmt->execute(['username' => $user, 'password' => $hash, 'nama' => $nama])) {
                echo "<script>
                alert('Register Berhasil');
                window.location.href = 'loginForm.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Register gagal');</script>";
            }
        }
    }
}

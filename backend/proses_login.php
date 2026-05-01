<?php

// buat Session
session_start();

// koneksi ke database
require_once __DIR__ . '/koneksi.php';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query untuk memeriksa apakah username dan password cocok
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Login berhasil

        // cek apakah akun sudah di vertifikasi oleh admin
        $vertifikasi_query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' AND vertifikasi = 1";
        $vertifikasi_result = mysqli_query($conn, $vertifikasi_query);

        if (mysqli_num_rows($vertifikasi_result) === 0) {
            $_SESSION['popup_title'] = "Login Gagal";
            $_SESSION['popup_message'] = "Akun Anda belum divertifikasi oleh admin.";
            $_SESSION['show_popup'] = true;
            header("Location: login.php");
            exit();
        }

        // Cek apakah admin atau user biasa
        $user = mysqli_fetch_assoc($result);
        $gambar = isset($user['gambar']) && trim($user['gambar']) !== '' ? $user['gambar'] : 'assets/gambar/akun/guest.png';

        if ($user['role'] === 'admin') {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user['role'];
            $_SESSION['gambar'] = $gambar;
            $_SESSION['popup_title'] = "Login Berhasil";
            $_SESSION['popup_message'] = "Selamat datang, $username!";
            $_SESSION['show_popup'] = true;

            // arahkan ke halaman admin setelah login berhasil
            header("Location: admin.php");
            exit();
        } else {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user['role'];
            $_SESSION['gambar'] = $gambar;
            $_SESSION['login'] = true;
            $_SESSION['popup_title'] = "Login Berhasil";
            $_SESSION['popup_message'] = "Selamat datang, $username!";
            $_SESSION['show_popup'] = true;

            // kembali ke halaman index setelah login berhasil
            header("Location: index.php");
            exit();
        }
    } else {
        // Login gagal

        $_SESSION['popup_title'] = "Login Gagal";
        $_SESSION['popup_message'] = "Username atau password salah.";
        $_SESSION['show_popup'] = true;
    }
}

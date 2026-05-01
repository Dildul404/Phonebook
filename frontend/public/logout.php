<?php
session_start();

// Simpan informasi logout untuk ditampilkan di halaman login
$_SESSION['popup_title'] = "Logout Berhasil";
$_SESSION['popup_message'] = "Anda telah keluar dari akun.";
$_SESSION['show_popup'] = true;

// Hapus hanya data login agar popup tetap bisa ditampilkan
unset($_SESSION['user'], $_SESSION['role'], $_SESSION['gambar'], $_SESSION['login']);

// Redirect ke halaman login
header("Location: login.php");
exit();
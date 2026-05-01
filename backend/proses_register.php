<?php

// buat Session
session_start();

// buat koneksi ke database
require_once __DIR__ . '/koneksi.php';

// proses register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $reg_username = mysqli_real_escape_string($conn, trim($_POST['reg_username']));
    $reg_password = mysqli_real_escape_string($conn, trim($_POST['reg_password']));

    $gambar_link = 'assets/gambar/akun/guest.png';
    $upload_dir = __DIR__ . '/../frontend/public/assets/gambar/akun/';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_name = basename($_FILES['gambar']['name']);
        $file_type = mime_content_type($file_tmp);
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (in_array($file_type, $allowed_types, true)) {
            $extension = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_filename = uniqid('avatar_', true) . '.' . $extension;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $gambar_link = 'assets/gambar/akun/' . $new_filename;
            }
        }
    }

    // Query untuk menambahkan pengguna baru
    $query = "INSERT INTO users (username, password, role, gambar, vertifikasi) VALUES ('$reg_username', '$reg_password', 'user', '$gambar_link', 0)";
    mysqli_query($conn, $query);

    // Setelah berhasil register, arahkan ke halaman login
    $_SESSION['popup_title'] = "Registrasi Berhasil";
    $_SESSION['popup_message'] = "Anda dapat menuggu vertifikasi dari admin.";
    $_SESSION['show_popup'] = true;
    header("Location: login.php");
    exit();
}
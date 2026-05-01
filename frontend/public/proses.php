<?php

require_once __DIR__ . '/../../backend/koneksi.php';

// tambah data kontak
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipe'])) {
    $tipe = $_POST['tipe'];
    if ($tipe === 'tambah') {
        // ambil data dari form
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        $foto_link = 'assets/gambar/kontak/guest.png';
        $upload_dir = __DIR__ . '/assets/gambar/kontak/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // buat nama img unik untuk menghindari konflik nama file
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = basename($_FILES['foto']['name']);
            $file_type = mime_content_type($file_tmp);
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (in_array($file_type, $allowed_types, true)) {
                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $new_filename = uniqid('kontak_', true) . '.' . $extension;
                $destination = $upload_dir . $new_filename;
                if (move_uploaded_file($file_tmp, $destination)) {
                    $foto_link = 'assets/gambar/kontak/' . $new_filename;
                }
            }
        }

        // function tambah kontak
        require_once __DIR__ .  '/../../backend/kontak.php';
        if (tambah_kontak($nama, $nomor_telepon, $foto_link, $alamat)) {
            // set session untuk popup
            session_start();
            $_SESSION['popup_title'] = "Berhasil!";
            $_SESSION['popup_message'] = "Kontak berhasil ditambahkan.";
            $_SESSION['show_popup'] = true;
            $_SESSION['link'] = '#kelola-kontak';
            header("Location: admin.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// edit data kontak
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipe'])) {
    $tipe = $_POST['tipe'];
    if ($tipe === 'edit') {
        // ambil data dari form
        $id = $_POST['id'];
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        $existing_foto = $_POST['existing_foto'] ?? '';
        $foto_link = $existing_foto;
        $upload_dir = __DIR__ . '/assets/gambar/kontak/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = basename($_FILES['foto']['name']);
            $file_type = mime_content_type($file_tmp);
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (in_array($file_type, $allowed_types, true)) {
                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $new_filename = uniqid('kontak_', true) . '.' . $extension;
                $destination = $upload_dir . $new_filename;
                if (move_uploaded_file($file_tmp, $destination)) {
                    $foto_link = 'assets/gambar/kontak/' . $new_filename;
                }
            }
        }

        // function edit kontak
        require_once __DIR__ .  '/../../backend/kontak.php';
        if (edit_kontak($id, $nama, $nomor_telepon, $foto_link, $alamat)) {
            // set session untuk popup
            session_start();
            $_SESSION['popup_title'] = "Berhasil!";
            $_SESSION['popup_message'] = "Kontak berhasil diedit.";
            $_SESSION['show_popup'] = true;
            $_SESSION['link'] = '#kelola-kontak';
            header("Location: admin.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// delete data kontak & user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipe'])) {
    $tipe = $_POST['tipe'];
    $tabel = $_POST['tabel'];
    if ($tipe === 'delete' && $tabel === 'kontak') {
        // kontak
        // ambil data dari form
        $id = $_POST['id'];

        // function delete kontak
        require_once __DIR__ .  '/../../backend/kontak.php';
        if (delete_kontak($id)) {
            // set session untuk popup
            session_start();
            $_SESSION['popup_title'] = "Berhasil!";
            $_SESSION['popup_message'] = "Kontak berhasil dihapus.";
            $_SESSION['show_popup'] = true;
            $_SESSION['link'] = '#kelola-kontak';
            header("Location: admin.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } elseif ($tipe === 'delete' && $tabel === 'users') {
        // user
        // ambil data dari form
        $id = $_POST['id'];

        // function delete user
        require_once __DIR__ .  '/../../backend/users.php';
        if (delete_user($id)) {
            // set session untuk popup
            session_start();
            $_SESSION['popup_title'] = "Berhasil!";
            $_SESSION['popup_message'] = "User berhasil dihapus.";
            $_SESSION['show_popup'] = true;
            $_SESSION['link'] = '#manajemen-users';
            header("Location: admin.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// cari kontak
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
        $keyword = $_POST['nama'];
        require_once __DIR__ .  '/../../backend/kontak.php';
        $array_result = cari_kontak($keyword);
        // set session untuk menyimpan hasil pencarian
        session_start();
        $_SESSION['search_result'] = $array_result;
        header("Location: index.php");
        exit();
    }
} catch (Exception $err) {
    echo "Error: " . $err->getMessage();
}

// vertifikasi user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipe']) && $_POST['tipe'] === 'vertifikasi') {
    $id = $_POST['user_id'];
    require_once __DIR__ .  '/../../backend/users.php';
    if (vertifikasi_user($id)) {
        // set session untuk popup
        session_start();
        $_SESSION['popup_title'] = "Berhasil!";
        $_SESSION['popup_message'] = "User berhasil divertifikasi.";
        $_SESSION['show_popup'] = true;
        $_SESSION['link'] = '#manajemen-users';
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
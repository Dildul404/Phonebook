<?php

// buat koneksi ke database
require_once __DIR__ .  '/koneksi.php';

// Membuat fungsi-fungsi untuk query ke tabel kontak

// Melihat semua data kontak
function lihat_kontak()
{
    global $conn;
    $query = "SELECT * FROM kontak";
    $result = mysqli_query($conn, $query);
    $array_result = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $array_result[] = $row;
    }
    return $array_result;
}

// tambah data kontak
function tambah_kontak($nama, $nomor_telepon, $foto, $alamat = '')
{
    global $conn;
    $query = "INSERT INTO kontak (foto, nama, nomor_telepon, alamat) VALUES ('$foto', '$nama', '$nomor_telepon', '$alamat')";
    return mysqli_query($conn, $query);
}

// edit data kontak
function edit_kontak($id, $nama, $nomor_telepon, $foto = null, $alamat = '')
{
    global $conn;

    if ($foto === null) {
        $result = mysqli_query($conn, "SELECT foto FROM kontak WHERE id='$id'");
        $row = mysqli_fetch_assoc($result);
        $foto = $row['foto'] ?? '';
    }

    $query = "UPDATE kontak SET foto='$foto', nama='$nama', nomor_telepon='$nomor_telepon', alamat='$alamat' WHERE id='$id'";
    return mysqli_query($conn, $query);
}

// delete data kontak
function delete_kontak($id)
{
    global $conn;
    $query = "DELETE FROM kontak WHERE id='$id'";
    return mysqli_query($conn, $query);
}

// hitung jumlah kontak
function hitung_kontak()
{
    global $conn;
    $query = "SELECT COUNT(*) AS jumlah FROM kontak";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['jumlah'];
}

// cari kontak berdasarkan nama
function cari_kontak($nama)
{
    global $conn;
    $query = "SELECT * FROM kontak WHERE nama LIKE '%$nama%'";
    $result = mysqli_query($conn, $query);
    $array_result = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $array_result[] = $row;
    }
    return $array_result;
}
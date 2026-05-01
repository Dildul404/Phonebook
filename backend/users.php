<?php

require __DIR__ . '/koneksi.php';

// Membuat fungsi-fungsi untuk query ke tabel users

// Melihat semua data admin
function lihat_admin()
{
    global $conn;
    $query = "SELECT * FROM users WHERE role = 'admin'";
    $result = mysqli_query($conn, $query);
    $array_result = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $array_result[] = $row;
    }
    return $array_result;
}

// Melihat semua data user biasa
function lihat_user()
{
    global $conn;
    $query = "SELECT * FROM users WHERE role = 'user' AND vertifikasi = 1";
    $result = mysqli_query($conn, $query);
    $array_result = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $array_result[] = $row;
    }
    return $array_result;
}

// delete data user
function delete_user($id)
{
    global $conn;
    $query = "DELETE FROM users WHERE id='$id'";
    return mysqli_query($conn, $query);
}

// hitung jumlah user
function hitung_user()
{
    global $conn;
    $query = "SELECT COUNT(*) AS jumlah FROM users";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['jumlah'];
}

// lihat user yang menunggu vertifikasi
function lihat_user_belum_vertifikasi()
{
    global $conn;
    $query = "SELECT * FROM users WHERE vertifikasi = 0";
    $result = mysqli_query($conn, $query);
    $array_result = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $array_result[] = $row;
    }
    return $array_result;
}

// vertifikasi user
function vertifikasi_user($id)
{
    global $conn;
    $query = "UPDATE users SET vertifikasi = 1 WHERE id='$id'";
    return mysqli_query($conn, $query);
}
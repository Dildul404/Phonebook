<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Phonebook</title>
</head>

<body>

    <!-- ambil function kontak & user -->
    <?php
    require_once __DIR__ . '/../../backend/kontak.php';
    require_once __DIR__ . '/../../backend/users.php';
    ?>

    <!-- cek jika admin arahkan ke halaman admin -->
    <?php
    session_start();
    if (isset($_SESSION['user']) && $_SESSION['role'] === 'admin') {
        header('location:admin.php');
        exit();
    }
    ?>

    <!-- popup -->
    <?php

    if (isset($_SESSION['show_popup']) && $_SESSION['show_popup'] === true) {
        include_once __DIR__ . '/../templates/popup-information.php';
        $_SESSION['show_popup'] = false;
    } else {
        include_once __DIR__ . '/../templates/popup-information.php';
    } ?>

    <!-- confirmation popup -->
    <?php include_once __DIR__ . '/../templates/popup-confirmation.php'; ?>

    <div class="body-layout">
        <!-- Navbar -->
        <?php include __DIR__ . '/../templates/navbar.php'; ?>

        <!-- Header -->
        <?php include __DIR__ . '/../templates/header.php'; ?>

        <!-- content -->
        <section class="tabel-container">
            <search>
                <form class="search-container" action="proses.php" method="POST">
                    <input type="text" value="search" name="search" hidden>
                    <input type="text" name="nama" placeholder="Cari kontak..." class="search-input">
                    <button id="search-button" class="search-button">Cari</button>
                </form>
            </search>
            <table class="tabel-kontak">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $array_result = isset($_SESSION['search_result']) && count($_SESSION['search_result']) > 0 ? $_SESSION['search_result'] : lihat_kontak();
                foreach ($array_result as $index => $kontak) {
                    $foto = !empty($kontak['foto']) ? $kontak['foto'] : 'assets/gambar/akun/guest.png';
                    echo '<tr>';
                    echo '<td>';
                    echo $index + 1;
                    echo '</td>';
                    echo '<td class="contact-name-cell">';
                    echo '<img src="' . $foto . '" alt="Foto kontak" class="contact-avatar">';
                    echo '</td>';
                    echo '<td>';
                    echo $kontak['nama'];
                    echo '</td>';
                    echo '<td>';
                    if (isset($_SESSION['user'])) {
                        echo '<button src-img="' . $foto . '" class="btn_detail_kontak" nomor="' . htmlspecialchars($kontak['nomor_telepon'], ENT_QUOTES) . '" nama="' . htmlspecialchars($kontak['nama'], ENT_QUOTES) . '" data-alamat="' . htmlspecialchars($kontak['alamat'] ?? '', ENT_QUOTES) . '"> <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZmZmIiBkPSJNMTIgOWEzIDMgMCAwIDAtMyAzYTMgMyAwIDAgMCAzIDNhMyAzIDAgMCAwIDMtM2EzIDMgMCAwIDAtMy0zbTAgOGE1IDUgMCAwIDEtNS01YTUgNSAwIDAgMSA1LTVhNSA1IDAgMCAxIDUgNWE1IDUgMCAwIDEtNSA1bTAtMTIuNUM3IDQuNSAyLjczIDcuNjEgMSAxMmMxLjczIDQuMzkgNiA3LjUgMTEgNy41czkuMjctMy4xMSAxMS03LjVjLTEuNzMtNC4zOS02LTcuNS0xMS03LjUiLz48L3N2Zz4=" alt="Lihat Detail" class="text-img"> Lihat Detail</button>';
                    } else {
                        echo '<button class="login-to-view" id="login_to_view"> <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZmZmIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03IDEwVjdhNSA1IDAgMSAxIDEwIDB2M2gxYTIgMiAwIDAgMSAyIDJ2OGEyIDIgMCAwIDEtMiAySDZhMiAyIDAgMCAxLTItMnYtOGEyIDIgMCAwIDEgMi0yem0tMSAydjhoMTJ2LTh6bTMtMmg2VjdhMyAzIDAgMCAwLTYgMHptNSA0aDJ2NGgtMnoiLz48L3N2Zz4=" alt="Login" class="text-img"> Lihat Detail</button>';
                    }
                    // echo '<button class="btn_detail_kontak" nomor=' . $kontak['nomor_telepon'] . ' nama=' . $kontak['nama'] .  '>Lihat Detail</button>';
                    echo '</td>';
                    echo '</tr>';
                }
                ?>
            </table>
        </section>

        <!-- footer -->
        <?php include __DIR__  . '/../templates/footer.php'; ?>
    </div>

    <!-- script -->
    <script src="script/script.js"></script>
</body>

</html>
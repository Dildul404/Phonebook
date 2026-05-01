<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Admin</title>
</head>

<body>

    <!-- arahkan ke page admin jika menggunakan akun admin -->

    <!-- ambil function kontak dan user -->
    <?php
    require __DIR__ . '/../../backend/kontak.php';
    require __DIR__ . '/../../backend/users.php';
    ?>

    <!-- popup -->
    <!-- form popup -->
    <!-- confirmation popup -->
    <?php
    session_start();
    if (isset($_SESSION['show_popup']) && $_SESSION['show_popup'] === true) {
        include_once __DIR__ . '/../templates/popup-information.php';
        $_SESSION['show_popup'] = false;
    } else {
        include_once __DIR__ . '/../templates/popup-information.php';
    } ?>
    <?php include_once __DIR__ . '/../templates/popup-form.php' ?>
    <?php include_once __DIR__ . '/../templates/popup-confirmation.php' ?>

    <!-- content -->
    <section class="admin-body-container">
        <?php include_once __DIR__ . '/../templates/sidebar.php'; ?>
        <!-- cache link -->
        <div class="admin-content">
            <?php include __DIR__ . '/../templates/dashboard.php'; ?>
            <?php include __DIR__ . '/../templates/kelola-kontak.php'; ?>
            <?php include __DIR__ . '/../templates/manajemen-users.php'; ?>
        </div>
    </section>

    <!-- script -->
    <script src="script/script.js"></script>
    <?php
    if (isset($_SESSION['link']) && $_SESSION['link'] === '#kelola-kontak') {
        echo "<script>kelolaKontak();</script>";
        unset($_SESSION['link']);
    } elseif (isset($_SESSION['link']) && $_SESSION['link'] === '#manajemen-users') {
        echo "<script>manajemenUsers();</script>";
        unset($_SESSION['link']);
    } elseif (isset($_SESSION['link']) && $_SESSION['link'] === '#dashboard') {
        echo "<script>dashboard();</script>";
        unset($_SESSION['link']);
    } ?>
</body>

</html>
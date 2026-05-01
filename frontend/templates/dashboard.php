<div class="dashboard hidden">
    <h1>Selamat datang, <?php echo $_SESSION['user']; ?></h1>
    <!-- data -->
    <div class="data-pengguna">
        <div class="total-kontak">
            <h3>Total kontak</h3>
            <p>
                <?php
                $array_result = lihat_kontak();
                echo count($array_result);
                ?>
            </p>
        </div>
        <div class="total-admin">
            <h3>Total admin</h3>
            <p>
                <?php
                $array_result = lihat_admin();
                echo count($array_result);
                ?>
            </p>
        </div>
        <div class="total-user">
            <h3>Total user/pengguna</h3>
            <p>
                <?php
                $array_result = lihat_user();
                echo count($array_result);
                ?>
            </p>
        </div>
    </div>

    <!-- Sambutan -->
    <div class="sambutan">
        <h2>Apa yang bisa anda lakukan di sini?</h2>
        <p>Pada panel ini anda dapat mengelola kontak dan memantau pengguna yang terdaftar. Jangan lupa untuk selalu menjaga privasi dan keamanan data kontak yang tersimpan.</p>
    </div>
</div>
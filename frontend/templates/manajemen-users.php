<div class="manajemen-users hidden">
    <h2>Vertifikasi & Manajemen users</h2><br>
    <!-- Users -->
    <section class="users-container">
        <h2>Daftar Users</h2>
        <table class="tabel-kelola-kontak">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Username</th>
                <th>Password</th>
                <th>aksi</th>
            </tr>
            <!-- ambil user lalu tampilkan di tabel ini -->
            <?php
            // ambil user
            $users = lihat_user();

            // tampilkan
            foreach ($users as $index => $item) {
                $foto = isset($item['gambar']) && trim($item['gambar']) !== '' ? $item['gambar'] : 'assets/gambar/akun/guest.png';
                echo '<tr>';
                echo '<td>';
                echo ($index + 1);
                echo '</td>';
                echo '<td class="contact-name-cell">';
                echo '<img src="' . $foto . '" alt="Foto kontak" class="contact-avatar">';
                echo '</td>';
                echo '<td>';
                echo $item['username'];
                echo '</td>';
                echo '<td>';
                echo $item['password'];
                echo '</td>';
                echo '<td>';
                echo '<button user_id="' . $item['id'] . '" class="user-delete-toggle">delete</button>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>
    <section>
        <h2>Users yang belum divertifikasi</h2>
        <table class="tabel-kelola-kontak">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Username</th>
                <th>Password</th>
                <th>aksi</th>
            </tr>
            <!-- ambil user lalu tampilkan di tabel ini -->
            <?php
            // ambil user
            $users = lihat_user_belum_vertifikasi();

            // tampilkan
            foreach ($users as $index => $item) {
                $foto = isset($item['gambar']) && trim($item['gambar']) !== '' ? $item['gambar'] : 'assets/gambar/akun/guest.png';
                echo '<tr>';
                echo '<td>';
                echo ($index + 1);
                echo '</td>';
                echo '<td class="contact-name-cell">';
                echo '<img src="' . $foto . '" alt="Foto kontak" class="contact-avatar">';
                echo '</td>';
                echo '<td>';
                echo $item['username'];
                echo '</td>';
                echo '<td>';
                echo $item['password'];
                echo '</td>';
                echo '<td class="aksi-vertifikasi-container">';
                echo '<form action="proses.php" method="POST">';
                echo '<input type="hidden" name="user_id" id="user_id" value="' . $item['id'] . '">';
                echo '<input type="hidden" name="tipe" id="vertifikasi" value="vertifikasi">';
                echo '<button user_id="' . $item['id'] . '" class="user-verify-toggle" type="submit">vertifikasi</button>';
                echo '</form>';
                echo '<button user_id="' . $item['id'] . '" class="user-delete-toggle" type="submit">delete</button>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>
    
</div>
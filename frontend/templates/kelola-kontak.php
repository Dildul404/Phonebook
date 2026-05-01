<div class="kelola-kontak hidden">
    <header>
        <div>
            <h2>Manajemen data kontak</h2>
            <p>Kelola informasi relasi, rekan kerja, sahabat anda di sini</p>
        </div>
        <div>
            <button id="tambah_kontak_toggle" class="tambah-kontak-toggle">+ Tambah kontak</button>
        </div>
    </header>

    <div class="container-kelola-kontak">
        <table class="tabel-kelola-kontak">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>No Telp</th>
                <th>Alamat</th>
                <th>aksi</th>
            </tr>
            <!-- ambil kontak lalu tampilkan di tabel ini -->
            <?php
            // ambil kontak
            $kontak = lihat_kontak();

            // tampilkan
            foreach ($kontak as $index => $item) {
                $foto = !empty($item['foto']) ? $item['foto'] : 'assets/gambar/akun/guest.png';
                echo '<tr>';
                echo '<td>';
                echo ($index + 1);
                echo '</td>';
                echo '<td class="contact-name-cell">';
                echo '<img src="' . $foto . '" alt="Foto kontak" class="contact-avatar">';
                echo '</td>';
                echo '<td>';
                echo $item['nama'];
                echo '</td>';
                echo '<td>';
                echo $item['nomor_telepon'];
                echo '</td>';
                echo '<td>';
                echo htmlspecialchars($item['alamat'] ?? '', ENT_QUOTES);
                echo '</td>';
                echo '<td>';
                echo '<div class="aksi-kontak-tabel-container">';
                echo '<button kontak_id="' . $item['id'] . '" nama="' . htmlspecialchars($item['nama'], ENT_QUOTES) . '" nomor="' . htmlspecialchars($item['nomor_telepon'], ENT_QUOTES) . '" data-alamat="' . htmlspecialchars($item['alamat'] ?? '', ENT_QUOTES) . '" foto="' . htmlspecialchars($foto, ENT_QUOTES) . '" class="kontak-edit-toggle">Edit</button>';
                echo '<button kontak_id="' . $item['id'] . '" class="kontak-delete-toggle">delete</button>';
                echo '</div>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </div>
</div>
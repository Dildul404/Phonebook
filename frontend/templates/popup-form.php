<div class="popup form-popup">
    <div class="popup-content">
        <h2>Tambah Kontak</h2>
        <form class="popup-form" action="proses.php" method="POST" enctype="multipart/form-data">
            <!-- tipe input -->
            <input type="text" name="tipe" value="tambah" hidden>
            <input id="existing_foto" type="hidden" name="existing_foto" value="">

            <!-- foto -->
            <label for="foto"><img id="contactImagePreview" src="assets/gambar/kontak/guest.png" alt="Preview Foto Kontak" class="avatar-preview"></label>
            <input id="foto" name="foto" type="file" accept="image/*" required>
            <p><small>Foto harus diisi!</small></p>

            <!-- nama -->
            <label for="nama">Nama</label><br>
            <input name="nama" type="text" placeholder="Masukkan nama anda" required><br>
            <!-- nomor telepon -->
            <label for="nomor_telepon">Nomor telepon</label><br>
            <input name="nomor_telepon" type="text" inputmode="numeric" pattern="08\d{8,11}" maxlength="12" placeholder="Masukkan nomor telepon" required><br>

            <!-- alamat -->
            <label for="alamat">Alamat</label><br>
            <textarea name="alamat" placeholder="Masukkan alamat" required></textarea><br>

            <!-- tombol -->
            <div class="form-btn-container">
                <button class="confirm-toggle" id="confirm_form_btn" type="submit">Kirim</button>
                <button class="cancel-toggle" type="reset" onclick="closePopup()">batal</button>
            </div>
        </form>
    </div>
</div>

<?php
if (isset($_SESSION['show_popup']) && $_SESSION['show_popup'] === false) {
    echo "<script>let close_form_popup = document.querySelector('.form-popup'); close_form_popup.style.display = 'none';</script>";
}
?>
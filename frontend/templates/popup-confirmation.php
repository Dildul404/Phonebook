<div class="popup confirmation-popup">
    <div class="popup-content">
        <h2 id="popup-confirmation-title">Confirmation</h2>
        <p id="popup-confirmation-message">Apakah Anda yakin ingin melakukan aksi ini?</p>
        <button class="confirm-toggle">Aksi 1</button>
        <button class="cancel-toggle">Aksi 2</button>
    </div>
</div>

<!-- tutup popup saat pertama kali dimuat -->
<script>const close_confirmation_popup = document.querySelector('.confirmation-popup'); close_confirmation_popup.style.display = 'none';</script>
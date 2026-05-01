<div class="popup">
    <div class="popup-content">
        <h2 id="popup_title"><?php echo $_SESSION['popup_title'] ?? "" ?></h2>
        <div id="popup_message"><?php echo $_SESSION['popup_message'] ?? "" ?></div>
        <button class="close-popup-btn" onclick="closePopup()">Tutup</button>
    </div>
</div>

<?php 
    if(!isset($_SESSION['show_popup']) || $_SESSION['show_popup'] === false ) {
        echo "<script>let close_popup = document.querySelector('.popup'); close_popup.style.display = 'none';</script>";
    }
?>
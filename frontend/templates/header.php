<header class="header">
    <div>
        <h2>Daftar kontak publik</h2>
        <p>Temukan relasi anda dengan mudah</p>
    </div>
    <div class="information-container">
        <div class="information-data-container">
            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNTYiIGhlaWdodD0iMjU2IiB2aWV3Qm94PSIwIDAgMjU2IDI1NiI+PHBhdGggZmlsbD0iI2ZmZiIgZD0ibTIyMS41OSAxNjAuM2wtNDcuMjQtMjEuMTdhMTQgMTQgMCAwIDAtMTMuMjggMS4yMmE1IDUgMCAwIDAtLjU2LjQybC0yNC42OSAyMWExLjg4IDEuODggMCAwIDEtMS42OC4wNmMtMTUuODctNy42Ni0zMi4zMS0yNC00MC0zOS42NWExLjkxIDEuOTEgMCAwIDEgMC0xLjY4bDIxLjA3LTI1YTYgNiAwIDAgMCAuNDItLjU4YTE0IDE0IDAgMCAwIDEuMTItMTMuMjdMOTUuNzMgMzQuNDlhMTQgMTQgMCAwIDAtMTQuNTYtOC4zOEE1NC4yNCA1NC4yNCAwIDAgMCAzNCA4MGMwIDc4LjMgNjMuNyAxNDIgMTQyIDE0MmE1NC4yNSA1NC4yNSAwIDAgMCA1My44OS00Ny4xN2ExNCAxNCAwIDAgMC04LjMtMTQuNTNNMTc2IDIxMGMtNzEuNjggMC0xMzAtNTguMzItMTMwLTEzMGE0Mi4yMyA0Mi4yMyAwIDAgMSAzNi42Ny00MmguMjNhMiAyIDAgMCAxIDEuODQgMS4zMWwyMS4xIDQ3LjExYTIgMiAwIDAgMSAwIDEuNjdsLTIxLjExIDI1LjA2YTUgNSAwIDAgMC0uNDMuNTdhMTQgMTQgMCAwIDAtLjkxIDEzLjczYzguODcgMTguMTYgMjcuMTcgMzYuMzIgNDUuNTMgNDUuMTlhMTQgMTQgMCAwIDAgMTMuNzctMWMuMTktLjEzLjM4LS4yNy41Ni0uNDJsMjQuNjgtMjFhMS45MiAxLjkyIDAgMCAxIDEuNi0uMWw0Ny4yNSAyMS4xN2EyIDIgMCAwIDEgMS4yMSAyQTQyLjI0IDQyLjI0IDAgMCAxIDE3NiAyMTAiLz48L3N2Zz4=" class="icon-img-2x" alt="">
            <div class="information-text-container">
                <p>Jumlah Kontak</p>
                <h2>
                    <?php
                    $jumlah_kontak = hitung_kontak();
                    echo $jumlah_kontak;
                    ?>
                </h2>
            </div>
        </div>
        <div class="information-data-container">
            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48ZyBmaWxsPSJub25lIiBzdHJva2U9IiNmZmYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgc3Ryb2tlLXdpZHRoPSIyIj48Y2lyY2xlIGN4PSIxMiIgY3k9IjgiIHI9IjUiLz48cGF0aCBkPSJNMjAgMjFhOCA4IDAgMCAwLTE2IDAiLz48L2c+PC9zdmc+" class="icon-img-2x" alt="">
            <div class="information-text-container">
                <p>Jumlah Pengujung</p>
                <h2>
                    <?php
                    $jumlah_pengujung = count(lihat_user());
                    echo $jumlah_pengujung;
                    ?>
                </h2>
            </div>
        </div>
    </div>
</header>
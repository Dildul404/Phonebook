<nav class="navbar">
    <div>
        <h2><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0OCIgaGVpZ2h0PSI0OCIgdmlld0JveD0iMCAwIDQ4IDQ4Ij48ZyBmaWxsPSJub25lIiBzdHJva2U9IiNmZmYiIHN0cm9rZS1saW5lam9pbj0icm91bmQiIHN0cm9rZS13aWR0aD0iMyI+PHBhdGggZD0iTTUuNDg5IDM3Ljk3OGMtMS4zNi0uMDQtMi40MzMtLjkxMy0yLjQ3OC0yLjI3MmEyMSAyMSAwIDAgMSAwLTEuNDEyYy4wNDUtMS4zNiAxLjExOC0yLjIzMiAyLjQ3OC0yLjI3MmE1MiA1MiAwIDAgMSAzLjAyMiAwYzEuMzYuMDQgMi40MzMuOTEzIDIuNDc4IDIuMjcyYTIxIDIxIDAgMCAxIDAgMS40MTJjLS4wNDUgMS4zNi0xLjExOCAyLjIzMi0yLjQ3OCAyLjI3MmE1MiA1MiAwIDAgMS0zLjAyMiAwWm0wLTExYy0xLjM2LS4wNC0yLjQzMy0uOTEzLTIuNDc4LTIuMjcyYTIxIDIxIDAgMCAxIDAtMS40MTJjLjA0NS0xLjM2IDEuMTE4LTIuMjMyIDIuNDc4LTIuMjcyYTUyIDUyIDAgMCAxIDMuMDIyIDBjMS4zNi4wNCAyLjQzMy45MTMgMi40NzggMi4yNzJhMjEgMjEgMCAwIDEgMCAxLjQxMmMtLjA0NSAxLjM2LTEuMTE4IDIuMjMyLTIuNDc4IDIuMjcyYTUyIDUyIDAgMCAxLTMuMDIyIDBabTAtMTFjLTEuMzYtLjA0LTIuNDMzLS45MTMtMi40NzgtMi4yNzJhMjEgMjEgMCAwIDEgMC0xLjQxMmMuMDQ1LTEuMzYgMS4xMTgtMi4yMzIgMi40NzgtMi4yNzJhNTIgNTIgMCAwIDEgMy4wMjIgMGMxLjM2LjA0IDIuNDMzLjkxMyAyLjQ3OCAyLjI3MmEyMSAyMSAwIDAgMSAwIDEuNDEyYy0uMDQ1IDEuMzYtMS4xMTggMi4yMzItMi40NzggMi4yNzJhNTIgNTIgMCAwIDEtMy4wMjIgMFoiLz48cGF0aCBkPSJNNy4zNzEgMzcuOTk5cS4wNTkuOTUxLjExNyAxLjc0NmMuMTg4IDIuNTUzIDIuMTEzIDQuNTMzIDQuNjY0IDQuNzVjMi45NC4yNTIgNy40NzkuNTA1IDEzLjg0OC41MDVzMTAuOTA5LS4yNTMgMTMuODQ4LS41MDRjMi41NTEtLjIxOCA0LjQ3Ny0yLjE5OCA0LjY2NC00Ljc1QzQ0Ljc1IDM2LjUxNiA0NSAzMS4zNjUgNDUgMjRzLS4yNS0xMi41MTctLjQ4OC0xNS43NDVjLS4xODgtMi41NTQtMi4xMTMtNC41MzItNC42NjQtNC43NUMzNi45MDggMy4yNTIgMzIuMzcgMyAyNiAzcy0xMC45MDkuMjUzLTEzLjg0OC41MDRjLTIuNTUuMjE5LTQuNDc2IDIuMTk3LTQuNjY0IDQuNzVxLS4wNi43OTUtLjExNyAxLjc0N003LjEwOSAzMmEyNjEgMjYxIDAgMCAxLS4wOTUtNW0wLTZjLjAxNy0xLjgyNC4wNS0zLjQ4OC4wOTUtNSIvPjxwYXRoIGQ9Ik0zMC4yMDkgMjUuMDcxYTYgNiAwIDEgMC02LjQzOC0uMDE0Yy0yLjg2MiAxLjAzNC01LjA1NCAzLjQxNi01Ljc2OSA2LjM1NmMtLjMxMiAxLjI4LjQzOCAyLjQ5OCAxLjcxMyAyLjgzNGMxLjQyNS4zNzYgMy43MzIuNzUzIDcuMjU1Ljc1M2MzLjUyNCAwIDUuODMtLjM3NyA3LjI1NS0uNzUzYzEuMjc1LS4zMzYgMi4wMjUtMS41NTMgMS43MTMtMi44MzRjLS43MTItMi45MjctMi44ODctNS4zLTUuNzMtNi4zNDJaIi8+PC9nPjwvc3ZnPg==" alt="" class="icon-img"> Phonebook V3.0</h2>
    </div>
    <div class="login-logout-container">
        <?php
        if (isset($_SESSION['user'])) {
            $photo = isset($_SESSION['gambar']) && trim($_SESSION['gambar']) !== '' ? $_SESSION['gambar'] : 'assets/gambar/akun/guest.png';
            echo '<div class="navbar-user">';
            echo '<p class="navbar-text">Selamat datang, ' . $_SESSION['user'] . '</p>';
            echo '<img src="' . $photo . '" alt="Avatar" class="navbar-avatar">';
            echo '</div>';
            echo '<a href="logout.php" class="logout-toggle">Logout</a>';
        } else {
            echo '<a href="login.php">Login form</a>';
        }
        ?>
    </div>
</nav>
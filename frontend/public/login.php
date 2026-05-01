<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body class="body-login">

    <!-- popup -->
    <?php
    require_once __DIR__ . '/../../backend/proses_login.php';
    include __DIR__ . '/../templates/popup-information.php';
    if (isset($_SESSION['show_popup']) && $_SESSION['show_popup'] === true) {
        $_SESSION['show_popup'] = false;
    }
    ?>

    <!-- login form -->
    <div class="login-container">
        <div class="login-card">
            <div class="form-container">
                <h1>Login</h1>
                <form action="" method="POST">
                    <input type="hidden" name="login" value="login">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    <br>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <br>
                    <button type="submit">Login</button>
                    <a href="index.php" class="index-link"><small><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMiIgaGVpZ2h0PSIzMiIgdmlld0JveD0iMCAwIDMyIDMyIj48cGF0aCBmaWxsPSJub25lIiBzdHJva2U9IiNmZmYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgc3Ryb2tlLXdpZHRoPSIyIiBkPSJNMTAgNkwyIDE2bDggMTBNMiAxNmgyOCIvPjwvc3ZnPg==" class="text-img" alt=""> Kembali ke Beranda</small></a>
                    <a href="register.php" class="register-link"><small>Belum memiliki akun? Register disini</small></a>
                </form>
            </div>
            <div class="doodle-card">
                <img src="assets/gambar/doodle.png" class="login" alt="Login Image">
            </div>
        </div>
    </div>

    <!-- script -->
    <script src="script/script.js"></script>
</body>

</html>
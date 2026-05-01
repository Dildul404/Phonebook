<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body class="body-login">
    <!-- popup -->
    <?php
    require_once __DIR__ . '/../../backend/proses_register.php';
    ?>


    <!-- login form -->
    <div class="login-container">
        <div class="login-card">
            <div class="doodle-card">
                <img src="assets/gambar/doodle.png" alt="Login Image" class="register">
                <img id="imagePreview" src="assets/gambar/akun/guest.png" alt="Preview Foto" class="avatar-preview">
            </div>
            <div class="form-container">
                <h1>register</h1>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="register" value="register">
                    <label for="reg_username">Username:</label>
                    <input type="text" id="reg_username" name="reg_username" required>
                    <br>
                    <label for="reg_password">Password:</label>
                    <input type="password" minlength="8" id="reg_password" name="reg_password" required>
                    <br>
                    <div class="img-input_container">
                        <label for="gambar">Foto Profil (opsional)</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*">
                    </div>
                    <br>
                    <button type="submit">Register</button>
                    <a href="index.php" class="index-link"><small><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMiIgaGVpZ2h0PSIzMiIgdmlld0JveD0iMCAwIDMyIDMyIj48cGF0aCBmaWxsPSJub25lIiBzdHJva2U9IiNmZmYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgc3Ryb2tlLXdpZHRoPSIyIiBkPSJNMTAgNkwyIDE2bDggMTBNMiAxNmgyOCIvPjwvc3ZnPg==" class="text-img" alt=""> Kembali ke Beranda</small></a>
                    <a href="login.php" class="register-link"><small>Sudah memiliki akun? Login disini</small></a>
                </form>
            </div>
        </div>
    </div>

    <!-- script -->
    <script src="script/script.js"></script>
</body>

</html>
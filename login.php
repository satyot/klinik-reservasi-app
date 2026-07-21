<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf | Omah Bayi</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_login.css">
</head>
<body>
    <div class="login-container">
        <!-- Logo dan Judul -->
        <img src="logo.png" alt="Omah Bayi Logo" class="logo">
        <h2>Portal Staf</h2>
        <p class="subtitle">Silakan login untuk mengelola sistem</p>

        <!-- Pesan Error Dinamis dari PHP -->
        <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
            <div class="error-alert">
                Username atau Password salah!
            </div>
        <?php endif; ?>

        <form action="process_login.php" method="post">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="login-btn">Masuk ke Dashboard</button>
        </form>
    </div>
</body>
</html>
<?php
session_start();
if (isset($_SESSION['nama_pengguna'])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } elseif (!ctype_digit($password)) {
        $error = "Password harus berupa angka.";
    } else {
        // Mode demo sesuai permintaan: tidak ada akun tetap; username bebas dan password angka apa saja.
        session_regenerate_id(true);
        $_SESSION['nama_pengguna'] = $username;
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Bank Sampah</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><div class="login-card">
<div class="brand-mark">♻</div><h1>Bank Sampah</h1><p class="muted">Silakan masuk ke sistem pengelolaan bank sampah</p>
<?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label>Username</label><input name="username" placeholder="Masukkan nama pengguna" required autofocus>
<label>Password angka</label><input type="password" name="password" inputmode="numeric" pattern="[0-9]+" placeholder="Masukkan angka bebas" required>
<button class="btn primary full" type="submit">Masuk ke Dashboard</button>
</form><small>Mode demo: username bebas, password angka bebas.</small>
</div></body></html>

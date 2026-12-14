<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container dashboard">
<h2>Dashboard</h2>
<p class="subtitle">Selamat datang, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</p>
<div class="info">
<p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION["user_name"]) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($_SESSION["user_email"]) ?></p>
<p><strong>Status:</strong> Sudah Login</p>
</div>
<p>Anda berhasil masuk. Halaman ini hanya dapat diakses jika session login tersedia.</p>
<form action="logout.php" method="POST">
<button type="submit" class="logout">Logout</button>
</form>
</div>
</body>
</html>

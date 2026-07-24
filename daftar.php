<?php
include 'koneksi.php';
session_start();

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST['daftar'])) {
    $username = strtolower(stripslashes(mysqli_real_escape_string($conn, $_POST['username'])));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Cek apakah username sudah ada
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        $error = "Username sudah terdaftar! Silakan pilih username lain.";
    } else {
        // Enkripsi password
        $password_secure = password_hash($password, PASSWORD_DEFAULT);
        
        // Simpan user ke database
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password_secure')";
        if (mysqli_query($conn, $query)) {
            $success = "Akun berhasil dibuat! Silakan <a href='login.php' class='underline font-bold'>Login di sini</a>.";
        } else {
            $error = "Terjadi kesalahan saat mendaftar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Stockify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gradient-to-tr from-slate-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-3xl shadow-xl border border-indigo-100 max-w-md w-full">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                Buat Akun
            </h1>
            <p class="text-slate-500 text-sm mt-1">Mulai kelola tugas dan inventaris Anda dengan lebih terstruktur</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="mb-4 p-3 bg-rose-50 border border-rose-100 text-rose-600 rounded-xl text-sm font-medium">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ""): ?>
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl text-sm font-medium">
                <?= $success; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
            </div>
            <button type="submit" name="daftar" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-bold text-sm shadow-lg shadow-indigo-100 hover:opacity-95 transition">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-6 text-sm text-slate-500">
            Sudah punya akun? <a href="login.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition">Masuk di sini</a>
        </div>
    </div>

</body>
</html>
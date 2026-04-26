<?php session_start(); $page = $_GET['page'] ?? 'home'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panenusa - Data-Driven Pertanian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-white text-slate-900">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <span class="text-2xl font-black text-green-600">🌱 Panenusa</span>
        </div>
        <div class="hidden md:flex gap-8 font-semibold text-gray-600">
            <a href="index.php?page=home">Beranda</a>
            <a href="#fitur">Fitur</a>
        </div>
        <div class="flex gap-3">
            <a href="index.php?page=login" class="px-5 py-2 border-2 border-green-600 text-green-600 font-bold rounded-xl">Masuk</a>
            <a href="index.php?page=register" class="px-5 py-2 bg-green-600 text-white font-bold rounded-xl shadow-lg">Daftar Sekarang</a>
        </div>
    </nav>

    <?php if($page == 'home'): ?>
    <section class="pt-40 pb-20 px-6 max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-12">
        <div class="md:w-1/2 space-y-6">
            <h1 class="text-6xl font-black leading-tight">Data-Driven <br><span class="text-green-600">Pertanian Indonesia.</span></h1>
            <p class="text-gray-500 text-lg">Menyatukan komunitas petani dengan data realtime BPS & BMKG.</p>
            <div class="flex gap-4">
                <a href="index.php?page=register" class="bg-green-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl">Mulai Gratis</a>
                <a href="#fitur" class="border px-8 py-4 rounded-2xl font-bold">Lihat Fitur</a>
            </div>
        </div>
        <div class="md:w-1/2 w-full h-80 bg-green-600 rounded-[3rem] shadow-2xl flex items-center justify-center text-white text-6xl font-bold">🌾 Image</div>
    </section>

    <?php elseif($page == 'login'): ?>
    <div class="min-h-screen flex items-center justify-center px-6">
        <div class="max-w-md w-full bg-white p-10 rounded-[3rem] shadow-2xl border">
            <h2 class="text-3xl font-black text-center mb-8">Masuk <span class="text-green-600">Panenusa</span></h2>
            <form action="auth.php?action=login" method="POST" class="space-y-4">
                <input type="email" name="email" placeholder="Email" class="w-full p-4 rounded-2xl border" required>
                <input type="password" name="password" placeholder="Password" class="w-full p-4 rounded-2xl border" required>
                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-2xl font-bold shadow-lg">MASUK SEKARANG</button>
            </form>
            <p class="text-center mt-6 text-sm">Belum punya akun? <a href="index.php?page=register" class="text-green-600 font-bold">Daftar</a></p>
        </div>
    </div>

    <?php elseif($page == 'register'): ?>
    <div class="min-h-screen flex items-center justify-center px-6">
        <div class="max-w-md w-full bg-white p-10 rounded-[3rem] shadow-2xl border">
            <h2 class="text-3xl font-black text-center mb-8">Daftar <span class="text-green-600">Akun</span></h2>
            <form action="auth.php?action=register" method="POST" class="space-y-4">
                <input type="text" name="nama" placeholder="Nama Lengkap" class="w-full p-4 rounded-2xl border" required>
                <input type="email" name="email" placeholder="Email" class="w-full p-4 rounded-2xl border" required>
                <input type="password" name="password" placeholder="Password" class="w-full p-4 rounded-2xl border" required>
                <input type="text" name="hp" placeholder="Nomor WhatsApp" class="w-full p-4 rounded-2xl border" required>
                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-2xl font-bold shadow-lg">DAFTAR SEKARANG</button>
            </form>
            <p class="text-center mt-6 text-sm">Sudah punya akun? <a href="index.php?page=login" class="text-green-600 font-bold">Login</a></p>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>
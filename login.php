<?php session_start(); if(isset($_SESSION['role'])) { header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin.php' : 'voting.php')); exit; } ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pemilih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-6" style="font-family: 'Inter', sans-serif;">
    <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-lg w-full max-w-lg">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm ring-1 ring-gray-200">
                <img src="img/logoCMC.png" alt="Logo CMC" class="w-12 h-12 object-contain">
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#1A2B4C]">Login Bilik Suara</h2>
            <p class="text-gray-500 text-sm mt-2">Gunakan User yang sudah diberikan panitia untuk masuk</p>
        </div>
        
        <form action="proses_login.php" method="POST">
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-4 text-base border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1A2B4C]">
            </div>
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <div class="relative">
                    <input id="login-password" type="password" name="password" required class="w-full px-4 py-4 pr-32 text-base border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1A2B4C]">
                    <button id="toggle-login-password" type="button" aria-label="Lihat password" aria-pressed="false" class="absolute inset-y-0 right-3 flex items-center gap-1 text-sm font-semibold text-[#1A2B4C] hover:text-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Lihat</span>
                    </button>
                </div>
            </div>
            <button type="submit" class="w-full bg-[#1A2B4C] hover:bg-blue-900 text-white font-bold py-4 px-4 rounded-xl transition shadow-md">Masuk ke Bilik Suara</button>
            
            <div class="text-center mt-4">
                <a href="index.php" class="text-sm text-gray-500 hover:text-[#1A2B4C]">← Kembali ke Beranda</a>
            </div>
        </form>
    </div>
    <script>
        const passwordInput = document.getElementById('login-password');
        const passwordToggle = document.getElementById('toggle-login-password');
        passwordToggle.addEventListener('click', () => {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(showPassword));
            passwordToggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Lihat password');
            passwordToggle.querySelector('span').textContent = showPassword ? 'Sembunyikan' : 'Lihat';
        });
    </script>
</body>
</html>

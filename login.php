
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toni's Stationary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-10 rounded-[2rem] shadow-xl shadow-slate-200/50 w-full max-w-md border border-slate-100">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-slate-900">Selamat <span class="text-red-600">Datang!</span></h2>
            <p class="text-slate-500 mt-2">Silakan masuk ke akun Anda</p>
        </div>

        <?php if(isset($error)): ?>
        <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl text-sm mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Email atau password salah!
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required placeholder="sawalika@gmail.com" 
                       class="w-full border border-slate-200 rounded-2xl p-3 outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-600 transition-all">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="..." 
                       class="w-full border border-slate-200 rounded-2xl p-3 outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-600 transition-all">
            </div>
            
            <button type="submit" name="login" 
                    class="w-full bg-red-600 text-white py-4 rounded-2xl font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all active:scale-[0.98] mt-2">
                Masuk 
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-50 text-center space-y-3">
            <p class="text-sm text-slate-600">
                Belum punya akun? <a href="register.php" class="text-red-600 font-bold hover:underline">Daftar</a>
            </p>
            <p class="text-sm">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 flex items-center justify-center gap-1 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke Beranda
                </a>
            </p>
        </div>
    </div>
</body>
</html>

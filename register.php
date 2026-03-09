<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Toni's Stationary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Animasi Kustom */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp 0.6s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Pola Background Dekoratif */
        .pattern-grid {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 lg:p-8">

    <!-- Container Utama -->
    <div class="bg-white w-full max-w-5xl rounded-[2.5rem] shadow-2xl shadow-slate-200 overflow-hidden flex flex-col lg:flex-row min-h-[600px]">
        
        <!-- Sisi Kiri: Formulir (Lebih Lebar) -->
        <div class="w-full lg:w-3/5 p-8 md:p-12 lg:p-16 flex flex-col justify-center relative">
            
            <div class="animate-fade-up">
                <!-- Header Mobile (Hanya muncul di layar kecil) -->
                <div class="lg:hidden mb-6 flex items-center gap-2 text-red-600 font-bold text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
                    Toni's Stationary
                </div>

                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-2">Mulai Perjalananmu 🚀</h2>
                <p class="text-slate-500 mb-8">Buat akun baru untuk akses perlengkapan terbaik.</p>
            </div>

            <!-- Notifikasi Sukses -->
            <div id="success-alert" class="hidden animate-fade-up bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl text-sm mb-6 flex items-center gap-3">
                <div class="bg-green-100 p-1 rounded-full">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div>
                    <span class="font-bold">Berhasil!</span> Akun Anda telah dibuat!
                </div>
            </div>

            <form onsubmit="handleRegister(event)" class="space-y-5 animate-fade-up delay-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Nama Lengkap -->
                    <div class="group">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-red-600 transition-colors">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input type="text" name="nama" required placeholder="Ketik Nama Anda" 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-11 pr-4 outline-none focus:bg-white focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all font-medium text-slate-700">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="group">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-red-600 transition-colors">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <input type="email" name="email" required placeholder="nama@email.com" 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-11 pr-4 outline-none focus:bg-white focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all font-medium text-slate-700">
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="group">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-red-600 transition-colors">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" name="password" required placeholder="••••••••" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-11 pr-4 outline-none focus:bg-white focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all font-medium text-slate-700">
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="group">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-red-600 transition-colors">Ulangi Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/></svg>
                        </span>
                        <input type="password" name="confirm_password" required placeholder="••••••••" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-11 pr-4 outline-none focus:bg-white focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all font-medium text-slate-700">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="group relative w-full bg-red-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-red-700 hover:shadow-xl hover:shadow-red-600/30 transition-all duration-300 active:scale-[0.98] overflow-hidden">
                        <span class="relative z-10 flex justify-center items-center gap-2">
                            Daftar Sekarang
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </span>
                        <!-- Shine effect -->
                        <div class="absolute inset-0 h-full w-full scale-0 rounded-2xl transition-all duration-300 group-hover:scale-100 group-hover:bg-white/10"></div>
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center animate-fade-up delay-200">
                <p class="text-sm text-slate-500">
                    Sudah punya akun? <a href="login.php" class="text-red-600 font-bold hover:text-red-700 transition-colors">Masuk disini</a>
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Visual & Branding (Desktop Only) -->
        <div class="hidden lg:flex w-2/5 bg-red-600 relative overflow-hidden flex-col justify-between p-12 text-white">
            <!-- Background Gradients & Patterns -->
            <div class="absolute inset-0 bg-gradient-to-br from-red-600 to-red-800 z-0"></div>
            <div class="absolute inset-0 pattern-grid opacity-20 z-0"></div>
            
            <!-- Dekorasi Lingkaran Abstrak -->
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -left-24 w-48 h-48 bg-black/10 rounded-full blur-2xl"></div>

            <!-- Konten Branding -->
            <div class="relative z-10">
                <div class="flex items-center gap-3 font-bold text-xl tracking-wide opacity-90">
                    <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
                    </div>
                    Toni's Stationary
                </div>
            </div>

            <div class="relative z-10 space-y-6">
                <h3 class="text-4xl font-bold leading-tight">
                    Lengkapi Kebutuhan <br>
                    <span class="text-red-200">Kreativitasmu.</span>
                </h3>
                <p class="text-red-100 leading-relaxed">
                    Bergabunglah bersama kami dan temukan berbagai alat tulis berkualitas untuk menunjang produktivitas dan karya seni Anda.
                </p>
                
                <!-- Testimonial Kecil -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 mt-8">
                    <div class="flex items-center gap-1 text-yellow-300 mb-2">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <p class="text-sm italic opacity-90">"Penyedia kebutuhan alat tulis kantor terlengkap dengan penawaran harga paling efisien."</p>
                    <p class="text-xs font-bold mt-2 opacity-75">- Pelanggan Setia</p>
                </div>
            </div>

            <div class="relative z-10 text-xs text-red-200/60 mt-auto">
                © 2026 Toni's Stationary. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        function handleRegister(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const originalContent = btn.innerHTML;
            
            // State Loading
            btn.innerHTML = `<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...`;
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-not-allowed');

            setTimeout(() => {
                // Tampilkan Alert
                document.getElementById('success-alert').classList.remove('hidden');
                
                // Reset Button
                btn.innerHTML = `
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Terkirim!
                    </span>`;
                
                // Reset Form
                e.target.reset();

                // Kembalikan ke state awal setelah beberapa saat (opsional)
                setTimeout(() => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-80', 'cursor-not-allowed');
                    btn.innerHTML = originalContent;
                }, 3000);
            }, 1500);
        }
    </script>
</body>
</html>
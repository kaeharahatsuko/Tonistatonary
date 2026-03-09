<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya Admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Ambil data untuk statistik umum
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$total_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='user'"));

// Query Produk Terlaris (Berdasarkan jumlah kemunculan di tabel order_items atau akumulasi quantity)
// Asumsi: Ada tabel 'order_items' yang menghubungkan produk dan pesanan
$query_best_seller = "SELECT p.name, p.image_url, p.category_label, COUNT(oi.product_id) as total_sold 
                      FROM products p 
                      JOIN order_items oi ON p.id = oi.product_id 
                      GROUP BY p.id 
                      ORDER BY total_sold DESC 
                      LIMIT 3";
$result_best_seller = mysqli_query($conn, $query_best_seller);

// Jika tabel order_items belum ada, query ini mungkin gagal. 
// Sebagai fallback untuk demo tampilan, kita gunakan data produk biasa jika query di atas error.
if (!$result_best_seller) {
    $result_best_seller = mysqli_query($conn, "SELECT name, image_url, category_label, '0' as total_sold FROM products LIMIT 3");
}

$result_prod = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toni's Stationary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        /* Modern Button Variations */
        .btn-interactive {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .btn-interactive:active {
            transform: scale(0.95);
        }
        .btn-interactive::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        @keyframes ripple {
            0% { transform: scale(0, 0); opacity: 1; }
            20% { transform: scale(25, 25); opacity: 1; }
            100% { opacity: 0; transform: scale(40, 40); }
        }
        .btn-interactive.ripple::after {
            animation: ripple 0.6s ease-out;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-72 bg-white border-r border-slate-200 hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-8">
                <span class="text-2xl font-bold text-red-600 flex items-center gap-2">
                    <i data-lucide="pen-tool"></i> Toni`s<span class="text-slate-900 font-semibold text-lg">Admin</span>
                </span>
            </div>

            <nav class="flex-1 px-4 space-y-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-4 mb-4">Menu Utama</p>
                <a href="#" class="flex items-center gap-3 px-4 py-3 bg-red-50 text-red-600 rounded-2xl font-semibold transition-all shadow-sm btn-interactive">
                    <i data-lucide="layout-grid" size="20"></i> Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-slate-900 rounded-2xl transition-all btn-interactive">
                    <i data-lucide="package" size="20"></i> Stok Produk
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-slate-900 rounded-2xl transition-all btn-interactive">
                    <i data-lucide="shopping-cart" size="20"></i> Pesanan Masuk
                </a>
                
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-4 mt-10 mb-4">Lainnya</p>
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-slate-900 rounded-2xl transition-all">
                    <i data-lucide="external-link" size="20"></i> Lihat Toko
                </a>
                <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-2xl transition-all">
                    <i data-lucide="log-out" size="20"></i> Keluar
                </a>
            </nav>

            <div class="p-6 bg-slate-50 m-4 rounded-3xl border border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white font-bold">A</div>
                    <div>
                        <p class="text-sm font-bold">Admin Toni`s</p>
                        <p class="text-[10px] text-slate-500">Super Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:p-10 p-4">
            <!-- Header -->
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Admin Dashboard</h1>
                    <p class="text-slate-500">Analisis penjualan dan stok Toni's Stationary.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="bg-red-600 text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 shadow-lg shadow-red-200 hover:bg-red-700 transition-all btn-interactive">
                        <i data-lucide="plus-circle" size="20"></i> Tambah Produk
                    </button>
                </div>
            </header>

            <!-- Stats & Best Seller Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
                <!-- Main Stats Column -->
                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center">
                            <i data-lucide="layers" size="28"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Total Produk</p>
                            <h3 class="text-2xl font-bold"><?= $total_produk ?></h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center">
                            <i data-lucide="shopping-bag" size="28"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Pesanan Baru</p>
                            <h3 class="text-2xl font-bold"><?= $total_pesanan ?></h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center">
                            <i data-lucide="user-check" size="28"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Pelanggan Aktif</p>
                            <h3 class="text-2xl font-bold"><?= $total_user ?></h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
                            <i data-lucide="trending-up" size="28"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Performa Toko</p>
                            <h3 class="text-2xl font-bold">Good</h3>
                        </div>
                    </div>
                </div>

                <!-- Best Seller Card -->
                <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-bold text-lg">Produk Terlaris</h2>
                        <i data-lucide="trophy" class="text-amber-500" size="20"></i>
                    </div>
                    <div class="space-y-4">
                        <?php while($best = mysqli_fetch_assoc($result_best_seller)) { ?>
                        <div class="flex items-center gap-4 p-3 hover:bg-slate-50 rounded-2xl transition-colors border border-transparent hover:border-slate-100">
                            <img src="<?= $best['image_url'] ?>" class="w-12 h-12 rounded-xl object-cover">
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-sm truncate"><?= $best['name'] ?></p>
                                <p class="text-[10px] text-slate-400 uppercase font-bold"><?= $best['category_label'] ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-bold text-red-600"><?= $best['total_sold'] ?> Terjual</p>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <h2 class="text-xl font-bold">Inventaris Produk</h2>
                    <div class="relative">
                        <input type="text" placeholder="Cari..." class="bg-slate-50 border border-slate-100 rounded-xl py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-red-500 outline-none w-48 transition-all focus:w-64">
                        <i data-lucide="search" size="16" class="absolute left-3 top-2.5 text-slate-400"></i>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-slate-400 text-xs uppercase tracking-widest font-bold border-b border-slate-50">
                                <th class="p-6 text-left">Produk</th>
                                <th class="p-6 text-left">Deskripsi</th>
                                <th class="p-6 text-left">Kategori</th>
                                <th class="p-6 text-left">Harga</th>
                                <th class="p-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php while($row = mysqli_fetch_assoc($result_prod)) { ?>
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="p-6 flex items-center gap-4">
                                    <img src="<?= $row['image_url'] ?>" class="w-12 h-12 rounded-xl object-cover border border-slate-100">
                                    <div>
                                        <p class="font-bold text-slate-800"><?= $row['name'] ?></p>
                                        <p class="text-[10px] text-slate-400 font-mono">ID: #<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-full uppercase italic">
                                        <?= $row['category_label'] ?>
                                    </span>
                                </td>
                                <td class="p-6 font-bold text-slate-900">
                                    Rp <?= number_format($row['price'], 0, ',', '.') ?>
                                </td>
                                <td class="p-6">
                                    <div class="flex justify-center gap-2">
                                        <button class="w-8 h-8 flex items-center justify-center bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all"><i data-lucide="edit-3" size="14"></i></button>
                                        <button class="w-8 h-8 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all"><i data-lucide="trash-2" size="14"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();

        document.querySelectorAll('.btn-interactive').forEach(button => {
            button.addEventListener('click', function(e) {
                this.classList.remove('ripple');
                void this.offsetWidth; 
                this.classList.add('ripple');
            });
        });
    </script>
</body>
</html>
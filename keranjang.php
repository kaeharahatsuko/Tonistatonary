<?php
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT cart.id as cart_id, products.*, cart.quantity 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$total_belanja = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Keranjang Belanja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        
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
<body class="bg-slate-50 font-[Poppins]">
    
    <div class="max-w-4xl mx-auto p-8">
        <div class="flex items-center gap-4 mb-8">
            <a href="index.php" class="p-2.5 bg-white rounded-xl shadow hover:bg-slate-50 text-slate-700 hover:text-red-600 border border-slate-100 transition-all btn-interactive">
                <i data-lucide="arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold">Keranjang Belanja</h1>
        </div>

        <?php if(mysqli_num_rows($result) > 0) { ?>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 space-y-6">
                <?php while($row = mysqli_fetch_assoc($result)) { 
                    $subtotal = $row['price'] * $row['quantity'];
                    $total_belanja += $subtotal;
                ?>
                <div class="flex items-center justify-between border-b border-slate-100 pb-6 last:border-0 last:pb-0">
                    <div class="flex items-center gap-4">
                        <img src="<?= $row['image_url'] ?>" class="w-20 h-20 object-cover rounded-xl bg-slate-100">
                        <div>
                            <h3 class="font-bold text-lg"><?= $row['name'] ?></h3>
                            <p class="text-slate-500">Rp <?= number_format($row['price'], 0, ',', '.') ?> x <?= $row['quantity'] ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-red-600 text-lg mb-2">Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                        <a href="hapus_keranjang.php?id=<?= $row['cart_id'] ?>" class="text-sm text-slate-400 hover:text-red-500 underline">Hapus</a>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="bg-slate-50 p-6 flex justify-between items-center border-t border-slate-100">
                <div>
                    <p class="text-slate-500">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-slate-900">Rp <?= number_format($total_belanja, 0, ',', '.') ?></p>
                </div>
                <button class="bg-red-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all btn-interactive">
                    Checkout Sekarang
                </button>
            </div>
        </div>
        <?php } else { ?>
            <div class="text-center py-20">
                <i data-lucide="shopping-bag" class="mx-auto text-slate-300 w-24 h-24 mb-4"></i>
                <h3 class="text-xl font-bold text-slate-700">Keranjang Kosong</h3>
                <a href="index.php" class="mt-4 inline-block text-red-600 font-bold hover:underline">Mulai Belanja</a>
            </div>
        <?php } ?>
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
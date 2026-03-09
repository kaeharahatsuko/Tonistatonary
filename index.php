<?php
include 'koneksi.php';

// Hitung jumlah cart jika user login
$total_cart = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $q_cart = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$uid'");
    $d_cart = mysqli_fetch_assoc($q_cart);
    $total_cart = $d_cart['total'] ? $d_cart['total'] : 0;
}


$query_prod = "SELECT * FROM products";
$result_prod = mysqli_query($conn, $query_prod);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toni's Stationary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        .product-card:hover .add-to-cart { opacity: 1; transform: translateY(0); }
        .category-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        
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

        /* Hero Text Animations - High End Style */
        @keyframes charRevealSmooth {
            0% { 
                opacity: 0; 
                transform: translateY(20px) scale(0.8) rotateX(-45deg); 
                filter: blur(8px); 
            }
            100% { 
                opacity: 1; 
                transform: translateY(0) scale(1) rotateX(0); 
                filter: blur(0); 
            }
        }

        @keyframes softGlowPulse {
            0%, 100% { 
                filter: brightness(1); 
                text-shadow: 0 0 10px rgba(220, 38, 38, 0.1); 
            }
            50% { 
                filter: brightness(1.15); 
                text-shadow: 0 0 20px rgba(220, 38, 38, 0.4), 0 0 30px rgba(220, 38, 38, 0.2); 
            }
        }

        @keyframes titleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .char-reveal {
            display: inline-block;
            opacity: 0;
            backface-visibility: hidden;
            animation: charRevealSmooth 0.7s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        }

        .kelap-kelip-smooth {
            display: inline-block;
            animation: softGlowPulse 3s infinite ease-in-out;
        }

        .hero-title-container {
            display: inline-block;
            transition: transform 0.3s ease;
        }
        
        .hero-title-container.is-alive {
            animation: titleFloat 4s infinite ease-in-out;
        }

        .badge-pop {
            animation: badgePop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes badgePop {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }

        .nav-link-modern {
            position: relative;
            padding: 0.5rem 1rem;
            color: #475569;
            transition: color 0.3s;
        }
        .nav-link-modern::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: #dc2626;
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        .nav-link-modern:hover::before {
            width: 80%;
        }
        .nav-link-modern:hover {
            color: #dc2626;
        }

        /* Horizontal Expanding Cards (Accordion) */
        .accordion-container {
            display: flex;
            width: 100%;
            height: 500px;
            gap: 12px;
            margin: 0 auto;
        }
        .accordion-panel {
            flex: 1;
            height: 100%;
            border-radius: 30px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.7s cubic-bezier(0.25, 1, 0.35, 1);
            background-color: #f1f5f9; /* Neutral Inactive */
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 30px;
            border: 2px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .accordion-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 70%);
            opacity: 0;
            transition: opacity 0.6s ease;
            z-index: 1;
        }
        .accordion-panel.active {
            flex: 4;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .accordion-panel.active::before {
            opacity: 1;
        }
        
        /* Pastel Colors for Active States */
        .accordion-panel.active.panel-kertas { background-color: #fef9c3; }
        .accordion-panel.active.panel-pena { background-color: #e0f2fe; }
        .accordion-panel.active.panel-organizer { background-color: #ecfdf5; }
        .accordion-panel.active.panel-potong { background-color: #fee2e2; }
        .accordion-panel.active.panel-file { background-color: #f3e8ff; }

        .accordion-panel-content {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 20px;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.5s ease 0.3s;
            color: white;
        }
        .accordion-panel.active .accordion-panel-content {
            opacity: 1;
            transform: translateX(0);
        }
        
        .panel-number {
            position: absolute;
            top: 30px;
            left: 30px;
            font-size: 1.5rem;
            font-weight: 800;
            color: #000000; /* Hitam Pekat */
            text-shadow: 0px 0px 5px white, 0px 0px 10px white; /* White Glow */
            z-index: 5;
            transition: all 0.4s ease;
        }
        .accordion-panel.active .panel-number {
            color: #000000;
            transform: scale(1.2);
        }

        .accordion-vertical-title {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-90deg);
            white-space: nowrap;
            font-weight: 700;
            font-size: 1.1rem;
            color: #000000; /* Hitam Pekat */
            text-shadow: 0px 0px 5px white, 0px 0px 10px white; /* White Glow */
            transition: all 0.4s ease;
            pointer-events: none;
            opacity: 1;
        }
        .accordion-panel.active .accordion-vertical-title {
            opacity: 0;
            transform: translate(-50%, 0) rotate(-90deg) scale(0.8);
        }

        @media (max-width: 768px) {
            .accordion-container {
                flex-direction: column;
                height: auto;
            }
            .accordion-panel {
                flex: none;
                width: 100%;
                height: 100px;
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
            }
            .accordion-panel.active {
                height: 300px;
            }
            .accordion-vertical-title {
                transform: translate(-50%, -50%);
                top: 50%;
                left: 50%;
            }
            .accordion-panel.active .accordion-vertical-title {
                display: none;
            }
        }
        /* Animated Search Bar */
        .search-container {
            position: relative;
            width: 45px;
            height: 45px;
            background: #f1f5f9;
            border-radius: 50%;
            transition: width 0.6s cubic-bezier(0.68, -0.55, 0.27, 1.55), border-radius 0.6s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            display: flex;
            align-items: center;
            overflow: hidden;
            border: 2px solid transparent;
        }

        .search-container:focus-within {
            width: 100%;
            border-radius: 9999px;
            border-color: #dc2626;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.1), 0 2px 4px -1px rgba(220, 38, 38, 0.06);
        }

        .search-input {
            width: 100%;
            height: 100%;
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.95rem;
            padding: 0 45px;
            color: #1e293b;
            opacity: 0;
            transition: opacity 0.3s ease 0.4s;
        }

        .search-container:focus-within .search-input {
            opacity: 1;
        }

        .search-icon-wrapper {
            position: absolute;
            left: 0;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .search-container:focus-within .search-icon-wrapper {
            color: #dc2626;
        }

        .search-reset-btn {
            position: absolute;
            right: 0;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            cursor: pointer;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .search-container:focus-within .search-reset-btn.visible {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
        }

        .search-reset-btn:hover {
            color: #dc2626;
        }

        ::placeholder {
            color: #94a3b8;
            opacity: 0;
            transition: opacity 0.3s ease 0.5s;
        }

        .search-container:focus-within ::placeholder {
            opacity: 1;
        }

        /* Add to Cart Animation - Premium Hover Trigger */
        .cart-btn-animated {
            position: relative;
            background-color: #DE3B40;
            color: #ffffff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
            min-height: 48px;
        }
        
        .cart-btn-animated:hover {
            background-color: #c53030;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(222, 59, 64, 0.2);
        }

        .cart-btn-animated .btn-text {
            transition: opacity 0.3s, transform 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .cart-btn-animated .cart-icon-svg {
            position: absolute;
            left: -40px;
            width: 22px;
            height: 22px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none;
        }

        .cart-btn-animated.animating .btn-text {
            opacity: 0;
            transform: scale(0.5);
        }

        .cart-btn-animated.animating .cart-icon-svg {
            animation: run-cart 1.5s cubic-bezier(0.45, 0.05, 0.55, 0.95) forwards;
        }

        @keyframes run-cart {
            0% {
                left: -40px;
                opacity: 0;
            }
            15% {
                opacity: 1;
                left: 10%;
            }
            45%, 55% {
                left: 50%;
                transform: translateX(-50%);
            }
            85% {
                opacity: 1;
                left: 90%;
            }
            100% {
                left: 110%;
                opacity: 0;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-red-600 flex items-center gap-2">
                        <i data-lucide="pen-tool"></i> Toni`s<span class="text-slate-900">Stationary</span>
                    </span>
                </div>

                <div class="hidden md:flex flex-1 max-w-lg mx-8 justify-end">
                    <div class="search-container" id="searchContainer">
                        <div class="search-icon-wrapper">
                            <i data-lucide="search" size="20"></i>
                        </div>
                        <input type="text" id="searchInput" placeholder=" Cari Alat Tulis ... " class="search-input">
                        <div class="search-reset-btn" id="searchReset">
                            <i data-lucide="x" size="18"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    <a href="keranjang.php" class="relative p-2.5 hover:bg-red-50 text-slate-700 hover:text-red-600 rounded-xl transition-all btn-interactive group" id="cart-btn">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                        <?php if($total_cart > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[20px] h-5 flex items-center justify-center px-1 rounded-full border-2 border-white badge-pop">
                            <?= $total_cart ?>
                        </span>
                        <?php endif; ?>
                    </a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="flex items-center gap-3 bg-slate-100 p-1.5 rounded-2xl">
                            <span class="hidden lg:block font-semibold px-2 text-sm">Hi, <?= explode(" ", $_SESSION['user_name'])[0] ?></span>
                            <a href="logout.php" class="text-xs sm:text-sm bg-white hover:bg-red-600 hover:text-white px-4 py-2 rounded-xl font-bold shadow-sm transition-all btn-interactive">Keluar</a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl shadow-md shadow-red-200 transition-all btn-interactive active:shadow-inner group">
                            <i data-lucide="user" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                            <span class="hidden sm:block font-bold">Masuk</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 z-10 text-center md:text-left">
                <span class="py-1 px-3 rounded-full bg-red-100 text-red-600 text-sm font-semibold inline-block mb-4">EST. 2026</span>
                <h1 id="hero-title-static" class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-2 leading-tight">
                    KerjaNyamanIdeCemerlang
                </h1>
                <h2 id="hero-title-dynamic" class="text-3xl md:text-4xl lg:text-5xl font-extrabold mb-8 leading-tight h-[1.2em] relative flex items-center justify-center md:justify-start">
                    <!-- Dynamic text will be injected here -->
                    <span class="invisible">Temukan Koleksi ,Alat Kerja Estetik ,Dan Fungsional</span>
                </h2>
                <p class="text-slate-600 mb-8 text-lg opacity-0 translate-y-4" id="hero-desc">Lengkapi kebutuhan kerjamu dengan koleksi alat tulis premium terbaik kami.</p>
                <div class="opacity-0 translate-y-4" id="hero-cta">
                    <div class="inline-flex items-center bg-yellow-50 rounded-full p-2 pr-6 shadow-xl shadow-yellow-900/10 border border-yellow-200 max-w-full">
                        <a href="#featured" class="bg-red-600 text-white px-4 md:px-8 py-3 rounded-full font-bold text-xs md:text-base hover:bg-red-700 transition-all btn-interactive whitespace-nowrap shadow-md shadow-red-200">
                            Lengkapi Disini !!!
                        </a>
                        <span class="text-slate-500 text-[10px] md:text-sm font-medium pl-6 leading-tight text-right flex-1">
                            Wujudkan Ide Brilianmu Tanpa Hambatan
                        </span>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 mt-10 md:mt-0 relative">
                <img src="https://images.unsplash.com/photo-1766961557635-c1dd55b31ab9?q=80&w=870&auto=format&fit=crop" class="rounded-3xl shadow-2xl">
            </div>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-black inline-block">
                    Kategori Pilihan
                </h2>
            </div>
            <div class="accordion-container">
                <!-- Kertas -->
                <div class="accordion-panel active panel-kertas" style="background-image: url('https://plus.unsplash.com/premium_vector-1721386084814-d083efbd247f?q=80&w=580&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')" data-category="Kertas">
                    <div class="panel-number">01</div>
                    <div class="accordion-vertical-title">Kertas</div>
                    <div class="accordion-panel-content">
                        <div class="w-14 h-14 bg-yellow-500 text-black rounded-2xl flex items-center justify-center shadow-lg shadow-red-200">
                            <i data-lucide="file-text" size="28"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl">Kertas</h3>
                            <p class="text-sm text-yellow-50">Koleksi kertas premium & notebook</p>
                        </div>
                    </div>
                </div>

                <!-- Pena & Pensil -->
                <div class="accordion-panel panel-pena" style="background-image: url('https://plus.unsplash.com/premium_vector-1727788770404-c2281cfe0f96?q=80&w=995&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')" data-category="Pena & Pensil">
                    <div class="panel-number">02</div>
                    <div class="accordion-vertical-title">Pena & Pensil</div>
                    <div class="accordion-panel-content">
                        <div class="w-14 h-14 bg-blue-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                            <i data-lucide="pen-tool" size="28"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl">Pena & Pensil</h3>
                            <p class="text-sm text-blue-50">Alat tulis elegan & estetik</p>
                        </div>
                    </div>
                </div>

                <!-- Organizer -->
                <div class="accordion-panel panel-organizer" style="background-image: url('https://images.unsplash.com/vector-1738575604316-ceae003741a7?q=80&w=580&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')" data-category="Organizer">
                    <div class="panel-number">03</div>
                    <div class="accordion-vertical-title">Organizer</div>
                    <div class="accordion-panel-content">
                        <div class="w-14 h-14 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                            <i data-lucide="briefcase" size="28"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl">Organizer</h3>
                            <p class="text-sm text-emerald-50">Atur meja kerjamu dengan rapi</p>
                        </div>
                    </div>
                </div>

                <!-- Alat Potong -->
                <div class="accordion-panel panel-potong" style="background-image: url('https://plus.unsplash.com/premium_vector-1752036015953-3d9fac849b4a?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')" data-category="Alat Potong">
                    <div class="panel-number">04</div>
                    <div class="accordion-vertical-title">Alat Potong</div>
                    <div class="accordion-panel-content">
                        <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200">
                            <i data-lucide="scissors" size="28"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl">Alat Potong</h3>
                            <p class="text-sm text-orange-50">Pemotong presisi & estetik</p>
                        </div>
                    </div>
                </div>

                <!-- File & Binder -->
                <div class="accordion-panel panel-file" style="background-image: url('https://plus.unsplash.com/premium_vector-1761399676841-2ec47cd4c5f0?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')" data-category="File & Binder">
                    <div class="panel-number">05</div>
                    <div class="accordion-vertical-title">File & Binder</div>
                    <div class="accordion-panel-content">
                        <div class="w-14 h-14 bg-purple-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-purple-200">
                            <i data-lucide="folder-open" size="28"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-2xl">File & Binder</h3>
                            <p class="text-sm text-purple-50">Simpan arsip penting dengan gaya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="featured" class="pt-20 bg-slate-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-black mb-6 inline-block">
                Produk Terlaris
            </h2>
        </div>
    </section>

<?php
// ==========================================
// KODE LENGKAP SECTION NFT MARKETPLACE ATK
// ==========================================
$nftData = [
  [
    "id" => 1,
    "category" => "Kertas",
    "title" => "Kertas A4 70 Gram Sinar Dunia",
    "description" => "Kertas HVS putih multifungsi yang ideal untuk kebutuhan cetak sehari-hari, fotokopi, dan menulis.",
    "price" => "Rp 51.000",
    "image" => "https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcSTP5FEO6HUI1U6eC3cyTuwsiowX_winJDzaWer_figWdhKoLn3vm8U7VBXiCFeZcM7PV8qUD8pidL0bzOo3DbBExZ5dWI1P_zuOXOJf1nVYDfALG7CYKNYDLCFUDZpJx8fPvpYKg&usqp=CAc",
  ],
  [
    "id" => 2,
    "category" => "Pena & Pensil",
    "title" => "Bollpoint Snowman V-5",
    "description" => "Pulpen tinta andalan dengan desain klasik dan ujung presisi yang nyaman digenggam.",
    "price" => "Rp 42.000",
    "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRcVrnGVi6gMJYhh3c61I_fAXqjQMFyp0oWXQ&s",
  ],
  [
    "id" => 3,
    "category" => "Organizer",
    "title" => "Steples HD 10 D Max",
    "description" => "Alat penjepret kertas (ukuran No.10) yang kokoh, awet, dan praktis untuk dokumen.",
    "price" => "Rp 59.000",
    "image" => "data:image/jpeg;base64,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",
  ],
  [
    "id" => 4,
    "category" => "Alat Potong",
    "title" => "Gunting Kertas Joyko",
    "description" => "Gunting stainless steel yang tajam, anti-karat, dan nyaman digenggam.",
    "price" => "Rp 13.000",
    "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQHXR84ISB_sh0NBuUhxvvKBqwQ1C78MEenCQ&s",
  ],
  [
    "id" => 5,
    "category" => "File & Binder",
    "title" => "Oudner Karton Folio ( Bindex )",
    "description" => "Map arsip besar (ukuran F4) berbahan karton tebal dengan penjepit logam untuk menyimpan banyak dokumen.",
    "price" => "Rp 407.000",
    "image" => "https://down-id.img.susercontent.com/file/id-11134207-7rbkb-m9az2vvuf82a7b",
  ]
];
?>

<!-- Section Marketplace NFT ATK (Dark Mode) -->
<section id="nft-collection" class="pb-20 pt-2 bg-slate-100/50 font-sans selection:bg-white/30">

    <!-- Grid Kontainer NFT -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            
            <?php foreach ($nftData as $item): ?>
            <!-- Card Individual -->
            <div class="relative group bg-gradient-to-br from-orange-400 to-yellow-300 rounded-2xl p-4 border border-orange-300 hover:border-orange-500/50 transition-all duration-300 hover:shadow-[0_0_30px_rgba(251,146,60,0.4)] hover:-translate-y-2 flex flex-col h-full">
                
                <!-- Bagian Gambar dengan Badge Kategori -->
                <div class="relative rounded-xl overflow-hidden aspect-square mb-4">
                    <img 
                        src="<?= htmlspecialchars($item['image']) ?>" 
                        alt="<?= htmlspecialchars($item['title']) ?>" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    />
                    <div class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-xs font-semibold px-3 py-1.5 rounded-full text-white border border-white/10 shadow-lg">
                        <?= htmlspecialchars($item['category']) ?>
                    </div>
                    <button class="absolute top-3 right-3 p-2 bg-black/40 backdrop-blur-md rounded-full text-slate-300 hover:text-red-400 hover:bg-black/60 transition-colors">
                        <i data-lucide="heart" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Bagian Informasi & Deskripsi -->
                <div class="flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-white drop-shadow-sm group-hover:text-yellow-100 transition-colors">
                            <?= htmlspecialchars($item['title']) ?>
                        </h3>
                        <i data-lucide="external-link" class="w-4 h-4 text-slate-500 cursor-pointer hover:text-white"></i>
                    </div>
                    
                    <p class="text-sm text-white drop-shadow-sm line-clamp-3 mb-6 flex-1">
                        <?= htmlspecialchars($item['description']) ?>
                    </p>

                    <!-- Bagian Harga dan Tombol Beli -->
                    <div class="pt-4 border-t border-slate-700/50 flex items-end justify-between mt-auto">
                        <div>
                            <p class="text-xs text-white drop-shadow-sm mb-1">Harga Saat Ini</p>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-white drop-shadow-sm">
                                    <?= htmlspecialchars($item['price']) ?>
                                </span>
                            </div>
                        </div>
                        
                        <button class="flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-200 hover:from-pink-600 hover:to-pink-300 text-white drop-shadow-md border border-pink-300 text-sm font-bold py-2 px-4 rounded-xl transition-all shadow-[0_4px_10px_rgba(236,72,153,0.3)] hover:shadow-[0_6px_15px_rgba(236,72,153,0.5)] active:scale-95">
                            <i data-lucide="shopping-cart" class="w-4 h-4 text-white drop-shadow-sm"></i>
                            <span class="drop-shadow-sm">Beli</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>
    </div>
</section>
<!-- (Lanjutan ke footer web Anda) -->
                    
                </div>
                <?php ?>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-8 text-center text-slate-500 text-sm">
        &copy; 2026 Toni`s Stationary.
    </footer>

    <script>
        lucide.createIcons();
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            window.scrollY > 10 ? nav.classList.add('shadow-md', 'bg-white') : nav.classList.remove('shadow-md', 'bg-white');
        });

        // Button Micro-interactions
        document.querySelectorAll('.btn-interactive').forEach(button => {
            button.addEventListener('click', function(e) {
                // Add ripple effect
                this.classList.remove('ripple');
                void this.offsetWidth; // Force reflow
                this.classList.add('ripple');
                
                // Feedback for specific buttons if needed
                if (this.id === 'cart-btn') {
                    console.log('Cart clicked');
                }
            });
        });

        // Auto-animate badge if it exists
        const badge = document.querySelector('.badge-pop');
        if (badge) {
            setTimeout(() => {
                badge.classList.add('badge-pop');
            }, 500);
        }

        // Accordion (Expanding Cards) Interaction logic
        const panels = document.querySelectorAll('.accordion-panel');
        panels.forEach(panel => {
            panel.addEventListener('click', () => {
                removeActiveClasses();
                panel.classList.add('active');
            });
        });

        function removeActiveClasses() {
            panels.forEach(panel => {
                panel.classList.remove('active');
            });
        }

        // Hero Animation Logic - "Kerja NyamanIde Cemerlang" & Phrase Cycling
        const products = ['Temukan Koleksi', 'Alat Kerja Estetik', 'Dan Fungsional'];
        let currentIndex = 0;

        function animateHero() {
            const staticTitle = document.getElementById('hero-title-static');
            const dynamicTitle = document.getElementById('hero-title-dynamic');
            const desc = document.getElementById('hero-desc');
            const cta = document.getElementById('hero-cta');

            // 1. Reveal static header - Specific color mapping for each line
            const lines = [
                { text: 'KerjaNyaman', ranges: [{ end: 4, color: 'text-red-600' }, { end: 10, color: 'text-slate-900' }] },
                { text: 'IdeCemerlang', ranges: [{ end: 2, color: 'text-slate-900' }, { end: 11, color: 'text-red-600' }] }
            ];
            
            staticTitle.innerHTML = '';
            let globalCharIndex = 0;

            lines.forEach((line) => {
                const lineBlock = document.createElement('div');
                lineBlock.className = 'block leading-tight'; 
                
                [...line.text].forEach((char, charIdx) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.className = 'char-reveal';
                    
                    // Specific color based on range mapping
                    const colorRule = line.ranges.find(r => charIdx <= r.end);
                    span.classList.add(colorRule ? colorRule.color : 'text-slate-900');
                    
                    span.style.animationDelay = `${globalCharIndex * 0.05}s`; 
                    lineBlock.appendChild(span);
                    globalCharIndex++;
                });
                
                staticTitle.appendChild(lineBlock);
            });

            const totalStaticDuration = globalCharIndex * 50;

            // 2. Start Product Cycle after static branding reveals
            setTimeout(cycleProduct, totalStaticDuration + 500);

            // 3. Reveal description and CTA
            setTimeout(() => {
                const transitionTiming = 'cubic-bezier(0.23, 1, 0.32, 1)';
                if (desc) {
                    desc.style.transition = `all 1.2s ${transitionTiming}`;
                    desc.style.opacity = '1';
                    desc.style.transform = 'translateY(0)';
                }
                if (cta) {
                    cta.style.transition = `all 1.2s ${transitionTiming} 0.4s`;
                    cta.style.opacity = '1';
                    cta.style.transform = 'translateY(0)';
                }
            }, totalStaticDuration + 1000);
        }

        function cycleProduct() {
            const dynamicTitle = document.getElementById('hero-title-dynamic');
            if (!dynamicTitle) return;

            const word = products[currentIndex];
            dynamicTitle.innerHTML = '';
            
            // Create a wrapper for glowing effect
            const wrapper = document.createElement('span');
            wrapper.className = 'kelap-kelip-smooth inline-block';
            
            [...word].forEach((char, i) => {
                const span = document.createElement('span');
                span.textContent = char === ' ' ? '\u00A0' : char;
                span.className = 'char-reveal';
                
                // Yellow and Red combination for dynamic text
                if (i % 2 === 0) {
                    span.classList.add('text-yellow-500');
                } else {
                    span.classList.add('text-red-600');
                }
                
                span.style.animationDelay = `${i * 0.08}s`;
                wrapper.appendChild(span);
            });
            
            dynamicTitle.appendChild(wrapper);

            currentIndex = (currentIndex + 1) % products.length;

            // Wait until full word reveal + some time before next word
            const waitTime = (word.length * 80) + 3500;
            setTimeout(cycleProduct, waitTime);
        }

        // Search Bar Logic
        const searchInput = document.getElementById('searchInput');
        const searchReset = document.getElementById('searchReset');

        if (searchInput && searchReset) {
            searchInput.addEventListener('input', () => {
                if (searchInput.value.length > 0) {
                    searchReset.classList.add('visible');
                } else {
                    searchReset.classList.remove('visible');
                }
            });

            searchReset.addEventListener('click', (e) => {
                e.preventDefault();
                searchInput.value = '';
                searchReset.classList.remove('visible');
                searchInput.focus();
            });

            // Prevent closing when clicking reset
            searchReset.addEventListener('mousedown', (e) => {
                e.preventDefault();
            });
        }

        // Add to Cart Logic (Hover Animation + AJAX Submission)
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            const btn = form.querySelector('.cart-btn-animated');

            // Trigger animation on Hover (Sentuhan Halus)
            btn.addEventListener('mouseenter', function() {
                if (this.classList.contains('animating')) return;
                
                this.classList.add('animating');
                
                setTimeout(() => {
                    this.classList.remove('animating');
                }, 1500);
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Visual feedback for clicking (optional, can be added if needed)
                
                const formData = new FormData(this);
                
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update badge dynamically
                        const badgeContainer = document.querySelector('#cart-btn');
                        let badge = badgeContainer.querySelector('.badge-pop');
                        
                        if (badge) {
                            badge.textContent = data.total_cart;
                            badge.classList.remove('badge-pop');
                            void badge.offsetWidth;
                            badge.classList.add('badge-pop');
                        } else {
                            const span = document.createElement('span');
                            span.className = 'absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[20px] h-5 flex items-center justify-center px-1 rounded-full border-2 border-white badge-pop';
                            span.textContent = data.total_cart;
                            badgeContainer.appendChild(span);
                        }
                    } else if (data.status === 'error') {
                        alert(data.message);
                        if (data.redirect) window.location = data.redirect;
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });

        // Initialize hero animation
        document.addEventListener('DOMContentLoaded', animateHero);
    </script>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
    <a href="admin_dashboard.php" class="text-red-600 font-bold underline">Admin Panel</a>
<?php endif; ?>
</body>
</html>
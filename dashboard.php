<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: index.php?page=login");
include 'config.php';

$role = $_SESSION['role']; 
$nama = $_SESSION['nama'];
$view = $_GET['view'] ?? 'home'; 

// --- DATA WEATHER & TIME ---
$weather_url = "https://bmkg-restapi.vercel.app/v1/weather/31.71.01/current";
$weather_data = @json_decode(file_get_contents($weather_url), true);
$temp = $weather_data['data']['temp'] ?? '29';
$desc = $weather_data['data']['weather_desc'] ?? 'Cerah Berawan';
$update_time = date('H:i') . " WIB";

$brand_color = ($role == 'Admin') ? '#0d9488' : '#16a34a'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panenusa Pro - <?php echo $role; ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.5); }
        .sidebar-link { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-link:hover:not(.active) { background: rgba(255,255,255,0.05); transform: translateX(5px); }
        .active { background: <?php echo $brand_color; ?>; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .custom-shadow { box-shadow: 0 20px 25px -5px rgba(0,0,0,0.03), 0 10px 10px -5px rgba(0,0,0,0.02); }
        
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
</head>
<body class="flex min-h-screen text-slate-700">

    <aside class="w-72 bg-slate-900 text-white hidden lg:flex flex-col sticky top-0 h-screen shadow-2xl z-50">
        <div class="p-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-leaf text-white text-lg"></i>
            </div>
            <span class="text-xl font-extrabold tracking-tight">PANENUSA<span class="text-emerald-400">.</span></span>
        </div>

        <nav class="flex-1 px-4 space-y-1">
            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-bold mb-4 ml-4">Main Menu</p>
            <a href="?view=home" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='home')?'active':''; ?>">
                <i class="fas fa-house-chimney text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Beranda</span>
            </a>
            <a href="?view=peta" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='peta')?'active':''; ?>">
                <i class="fas fa-map-location-dot text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Peta Pangan</span>
            </a>
            <a href="?view=transaksi" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='transaksi')?'active':''; ?>">
                <i class="fas fa-cart-shopping text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Transaksi</span>
            </a>
            <a href="?view=edukasi" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='edukasi')?'active':''; ?>">
                <i class="fas fa-graduation-cap text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Edukasi</span>
            </a>
            <a href="?view=forum" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='forum')?'active':''; ?>">
                <i class="fas fa-robot text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Forum AI</span>
            </a>

            <div class="pt-6">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-bold mb-4 ml-4">Pengaturan</p>
                <a href="?view=profil" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl <?php echo ($view=='profil')?'active':''; ?>">
                    <i class="fas fa-user-gear text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Profil Saya</span>
                </a>
                <a href="logout.php" class="sidebar-link flex items-center gap-4 px-5 py-3.5 rounded-2xl text-red-400 hover:text-red-300 mt-10">
                    <i class="fas fa-arrow-right-from-bracket text-lg w-6 text-center"></i> <span class="font-semibold text-sm">Keluar</span>
                </a>
            </div>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-20 glass sticky top-0 z-40 flex items-center justify-between px-8 border-b">
            <div class="relative w-96 group">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                <input type="text" placeholder="Cari data, artikel, atau hasil panen..." class="w-full bg-slate-100/50 py-2.5 pl-12 pr-4 rounded-xl border-transparent focus:bg-white focus:border-emerald-500 focus:ring-0 transition-all outline-none text-sm">
            </div>
            
            <div class="flex items-center gap-6">
                <button class="relative text-slate-500 hover:text-emerald-500 transition-colors">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[8px] flex items-center justify-center rounded-full font-bold">3</span>
                </button>
                <div class="flex items-center gap-3 bg-slate-100 p-1 pr-4 rounded-full">
                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xs font-bold"><?php echo substr($nama,0,1); ?></div>
                    <span class="text-sm font-bold truncate max-w-[100px]"><?php echo $nama; ?></span>
                </div>
            </div>
        </header>

        <main class="p-8 space-y-8">
            
            <?php if($view == 'transaksi'): ?>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900">Pasar Panenusa</h1>
                        <p class="text-sm text-slate-400">Jual beli hasil tani langsung dari sumbernya.</p>
                    </div>
                    <button onclick="openModal()" class="px-6 py-3 bg-emerald-600 text-white rounded-2xl font-bold text-sm shadow-lg shadow-emerald-200 hover:bg-emerald-700 transition-all flex items-center gap-2">
                        <i class="fas fa-plus"></i> Jual Hasil Panen
                    </button>
                </div>

                <div class="flex flex-wrap gap-4">
                    <button class="px-6 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold">Semua Produk</button>
                    <button class="px-6 py-2.5 bg-white border rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-50">Beras/Gabah</button>
                    <button class="px-6 py-2.5 bg-white border rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-50">Palawija</button>
                    <button class="px-6 py-2.5 bg-white border rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-50">Sayuran</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div class="glass rounded-[2.5rem] overflow-hidden group custom-shadow">
                        <div class="h-48 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=500" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black text-emerald-600 uppercase">Tersedia</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-slate-900 mb-1">Beras Pandan Wangi</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mb-4"><i class="fas fa-location-dot mr-1"></i> Jepara, Jateng</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold">Harga/Kg</p>
                                    <p class="text-lg font-black text-emerald-600">Rp 14.500</p>
                                </div>
                                <button class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 hover:bg-emerald-500 hover:text-white transition-all">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="glass rounded-[2.5rem] overflow-hidden group custom-shadow">
                        <div class="h-48 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1551754655-cd27e38d2076?q=80&w=500" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black text-emerald-600 uppercase">Tersedia</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-slate-900 mb-1">Jagung Pipil Kering</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mb-4"><i class="fas fa-location-dot mr-1"></i> Grobogan, Jateng</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold">Harga/Kg</p>
                                    <p class="text-lg font-black text-emerald-600">Rp 8.200</p>
                                </div>
                                <button class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 hover:bg-emerald-500 hover:text-white transition-all">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="modalJual" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal()"></div>
                    <div class="relative glass max-w-lg w-full rounded-[3rem] p-10 custom-shadow">
                        <h2 class="text-2xl font-black mb-6">Posting Hasil Panen</h2>
                        <form class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Jenis Komoditas</label>
                                    <select class="w-full px-5 py-3 bg-slate-100 rounded-2xl border-none outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-sm">
                                        <option>Beras</option>
                                        <option>Jagung</option>
                                        <option>Kedelai</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Stok (Kg)</label>
                                    <input type="number" placeholder="Contoh: 500" class="w-full px-5 py-3 bg-slate-100 rounded-2xl border-none outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-sm">
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Harga Per Kg (Rp)</label>
                                <input type="number" placeholder="Contoh: 15000" class="w-full px-5 py-3 bg-slate-100 rounded-2xl border-none outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-sm">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Foto Produk</label>
                                <div class="w-full h-32 border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center text-slate-400 hover:border-emerald-400 cursor-pointer transition-all">
                                    <i class="fas fa-cloud-arrow-up text-2xl mb-2"></i>
                                    <span class="text-[10px] font-bold">Klik untuk Unggah Gambar</span>
                                </div>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" onclick="closeModal()" class="flex-1 py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold text-xs uppercase tracking-widest">Batal</button>
                                <button type="submit" class="flex-1 py-4 bg-emerald-600 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-emerald-100">Posting Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    function openModal() { document.getElementById('modalJual').classList.remove('hidden'); }
                    function closeModal() { document.getElementById('modalJual').classList.add('hidden'); }
                </script>

            <?php elseif($view == 'home'): ?>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900">Dashboard Utama</h1>
                        <p class="text-sm text-slate-400">Ikhtisar data pertanian realtime hari ini.</p>
                    </div>
                    <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-2xl shadow-sm border text-xs font-bold text-slate-500">
                        <i class="fas fa-clock text-emerald-500"></i> Data diperbarui: <span class="text-slate-900 ml-1"><?php echo $update_time; ?></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <div class="md:col-span-4 bg-gradient-to-br from-emerald-600 to-emerald-900 p-8 rounded-[2.5rem] text-white relative overflow-hidden custom-shadow">
                        <i class="fas fa-sun absolute -right-4 -top-4 text-9xl opacity-10 rotate-12"></i>
                        <p class="text-xs font-black uppercase tracking-widest opacity-70 mb-8">Informasi Cuaca BMKG</p>
                        <div class="flex items-end gap-2">
                            <h2 class="text-6xl font-black"><?php echo $temp; ?>°C</h2>
                        </div>
                        <p class="text-emerald-100 mt-2"><?php echo $desc; ?></p>
                        <div class="mt-8 flex gap-6 text-[10px] font-bold uppercase opacity-80">
                            <span><i class="fas fa-wind mr-1"></i> 14km/h</span>
                            <span><i class="fas fa-droplet mr-1"></i> 78% Kelembapan</span>
                        </div>
                    </div>

                    <div class="md:col-span-4 glass p-8 rounded-[2.5rem] flex flex-col justify-between custom-shadow">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center"><i class="fas fa-bullseye text-xl"></i></div>
                            </div>
                            <h4 class="text-slate-400 text-xs font-bold uppercase mb-1">Target Produksi Padi</h4>
                            <h2 class="text-3xl font-black">31.5jt <span class="text-sm font-normal text-slate-400">Ton</span></h2>
                        </div>
                        <div class="mt-6">
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-4 glass p-8 rounded-[2.5rem] flex flex-col justify-between custom-shadow">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center"><i class="fas fa-map text-xl"></i></div>
                            </div>
                            <h4 class="text-slate-400 text-xs font-bold uppercase mb-1">Luas Lahan Aktif</h4>
                            <h2 class="text-3xl font-black">10.4jt <span class="text-sm font-normal text-slate-400">Ha</span></h2>
                        </div>
                        <div class="mt-6">
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: 72%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-8 glass p-8 rounded-[2.5rem] custom-shadow h-[400px]">
                        <h3 class="font-bold text-lg mb-8">Tren Produksi 5 Tahun Terakhir</h3>
                        <div class="h-[300px]">
                            <canvas id="productionChart"></canvas>
                        </div>
                    </div>

                    <div class="md:col-span-4 glass p-8 rounded-[2.5rem] custom-shadow h-[400px] flex flex-col">
                        <h3 class="font-bold text-lg mb-8">Distribusi Komoditas</h3>
                        <div class="flex-1 relative">
                            <canvas id="commodityChart"></canvas>
                        </div>
                    </div>
                </div>

<?php elseif($view == 'peta'): ?>
                <div class="flex flex-col gap-6">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900">Peta Sebaran Pangan</h1>
                        <p class="text-sm text-slate-400">Visualisasi lokasi lumbung pangan dan potensi hasil tani.</p>
                    </div>
                    
                    <div class="glass rounded-[2.5rem] overflow-hidden custom-shadow border-4 border-white h-[500px] relative">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15865.0113115456!2d106.8246875!3d-6.1753924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fbd2f1ef3117%3A0x6739932f913d08f3!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                            class="w-full h-full border-none" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                        <div class="absolute bottom-6 right-6 flex flex-col gap-2">
                            <div class="bg-white/90 backdrop-blur px-4 py-2 rounded-xl shadow-sm border text-[10px] font-bold uppercase tracking-wider">
                                <span class="inline-block w-2 h-2 bg-emerald-500 rounded-full mr-2"></span> Produksi Tinggi
                            </div>
                            <div class="bg-white/90 backdrop-blur px-4 py-2 rounded-xl shadow-sm border text-[10px] font-bold uppercase tracking-wider">
                                <span class="inline-block w-2 h-2 bg-amber-500 rounded-full mr-2"></span> Masa Tanam
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif($view == 'edukasi'): ?>
                <div class="space-y-6">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900">Pusat Literasi Tani</h1>
                        <p class="text-sm text-slate-400">Tingkatkan produktivitas dengan teknik pertanian modern.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="glass rounded-[2rem] overflow-hidden custom-shadow group hover:translate-y-[-5px] transition-all">
                            <div class="h-40 bg-emerald-100 relative">
                                <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=500" class="w-full h-full object-cover">
                                <span class="absolute top-4 left-4 bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">Pemula</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-bold text-slate-900">Sistem Irigasi Pintar</h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2">Pelajari cara memasang sensor kelembapan tanah untuk otomatisasi pengairan lahan padi.</p>
                                <button class="mt-4 text-emerald-600 text-xs font-black uppercase tracking-widest hover:text-emerald-700">Pelajari Sekarang →</button>
                            </div>
                        </div>

                        <div class="glass rounded-[2rem] overflow-hidden custom-shadow group hover:translate-y-[-5px] transition-all">
                            <div class="h-40 bg-amber-100 relative">
                                <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=500" class="w-full h-full object-cover">
                                <span class="absolute top-4 left-4 bg-amber-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">Lanjutan</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-bold text-slate-900">Pupuk Organik Cair</h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2">Teknik pembuatan pupuk mandiri menggunakan limbah rumah tangga untuk hasil gabah lebih padat.</p>
                                <button class="mt-4 text-emerald-600 text-xs font-black uppercase tracking-widest hover:text-emerald-700">Pelajari Sekarang →</button>
                            </div>
                        </div>

                        <div class="glass rounded-[2rem] overflow-hidden custom-shadow group hover:translate-y-[-5px] transition-all">
                            <div class="h-40 bg-blue-100 relative">
                                <img src="https://images.unsplash.com/photo-1595841696677-54897f28bc12?w=500" class="w-full h-full object-cover">
                                <span class="absolute top-4 left-4 bg-blue-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">Pemasaran</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-bold text-slate-900">Branding Hasil Panen</h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2">Cara mengemas dan memberi merek pada beras organik Anda agar layak masuk pasar supermarket.</p>
                                <button class="mt-4 text-emerald-600 text-xs font-black uppercase tracking-widest hover:text-emerald-700">Pelajari Sekarang →</button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif($view == 'profil'): ?>
                <div class="max-w-4xl mx-auto space-y-6">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900">Pengaturan Profil</h1>
                        <p class="text-sm text-slate-400">Kelola informasi akun dan preferensi dashboard Anda.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="glass p-8 rounded-[2.5rem] custom-shadow text-center">
                            <div class="w-24 h-24 bg-emerald-500 rounded-full mx-auto flex items-center justify-center text-white text-3xl font-black shadow-lg shadow-emerald-200 mb-4">
                                <?php echo substr($nama, 0, 1); ?>
                            </div>
                            <h3 class="font-bold text-slate-900 text-lg"><?php echo $nama; ?></h3>
                            <p class="text-[10px] font-bold uppercase text-slate-400 tracking-[0.2em] mb-6"><?php echo $role; ?></p>
                            <button class="w-full py-3 bg-slate-100 text-slate-600 rounded-2xl text-xs font-bold hover:bg-slate-200 transition-all">Ganti Foto</button>
                        </div>

                        <div class="md:col-span-2 glass p-8 rounded-[2.5rem] custom-shadow">
                            <form action="update_profil.php" method="POST" class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Nama Lengkap</label>
                                        <input type="text" name="nama" value="<?php echo $nama; ?>" class="w-full px-5 py-3 bg-slate-100 rounded-2xl border-none outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-sm">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Jabatan / Role</label>
                                        <input type="text" value="<?php echo $role; ?>" disabled class="w-full px-5 py-3 bg-slate-200 rounded-2xl border-none outline-none font-medium text-sm text-slate-500 cursor-not-allowed">
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-bold uppercase text-slate-400 ml-2">Password Baru</label>
                                    <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin mengubah" class="w-full px-5 py-3 bg-slate-100 rounded-2xl border-none outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium text-sm">
                                </div>
                                <div class="pt-4">
                                    <button type="submit" class="w-full py-4 bg-emerald-600 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition-all">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>

    <script>
        // Logika Chart (Tetap menggunakan kode Anda)
        const prodCtx = document.getElementById('productionChart');
        if(prodCtx) {
            new Chart(prodCtx, {
                type: 'line',
                data: {
                    labels: ['2020', '2021', '2022', '2023', '2024'],
                    datasets: [{
                        data: [28.5, 29.2, 30.1, 30.8, 31.5],
                        borderColor: '#10b981',
                        borderWidth: 4,
                        pointBackgroundColor: '#fff',
                        pointRadius: 6,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(16, 185, 129, 0.1)'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        const commCtx = document.getElementById('commodityChart');
        if(commCtx) {
            new Chart(commCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Padi', 'Jagung', 'Lainnya'],
                    datasets: [{
                        data: [55, 25, 20],
                        backgroundColor: ['#10b981', '#fbbf24', '#e2e8f0'],
                        borderWidth: 0
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom' } } }
            });
        }
    </script>
</body>
</html>
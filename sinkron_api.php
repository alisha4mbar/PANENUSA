<?php
session_start();
include 'config.php';

// Proteksi Halaman: Jika belum login, lempar ke login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data dari database untuk Tabel dan Grafik
$query = mysqli_query($conn, "SELECT * FROM data_bps ORDER BY produksi_ton DESC");
$labels = [];
$values = [];
$data_tabel = [];

while($row = mysqli_fetch_assoc($query)) {
    $labels[] = $row['provinsi'];
    $values[] = $row['produksi_ton'];
    $data_tabel[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panenusa Dashboard | Integrated System</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --bg: #f8fafc;
            --sidebar: #1e293b;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-light: #64748b;
            --border: #f1f5f9;
        }

        /* Variabel Dark Mode */
        [data-theme="dark"] {
            --bg: #0f172a;
            --sidebar: #020617;
            --card-bg: #1e293b;
            --text-main: #f1f5f9;
            --text-light: #94a3b8;
            --border: #334155;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; transition: all 0.3s ease; }
        body { background-color: var(--bg); color: var(--text-main); display: flex; min-height: 100vh; }

        /* Sidebar Navigasi */
        .sidebar { width: 260px; background: var(--sidebar); color: white; padding: 30px 20px; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100; }
        .sidebar h2 { color: var(--primary); margin-bottom: 40px; font-size: 24px; font-weight: 800; letter-spacing: 1px; }
        .nav-menu { list-style: none; flex-grow: 1; }
        .nav-item { padding: 12px 15px; border-radius: 8px; margin-bottom: 8px; cursor: pointer; color: #cbd5e1; text-decoration: none; display: flex; align-items: center; gap: 12px; font-size: 15px; }
        .nav-item:hover, .nav-item.active { background: rgba(16, 185, 129, 0.15); color: var(--primary); font-weight: 600; }

        /* Konten Utama */
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; width: calc(100% - 260px); }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
        .header-top h1 { font-size: 26px; font-weight: 700; }

        /* Tombol & Aksi */
        .action-group { display: flex; gap: 12px; align-items: center; }
        .theme-toggle { background: var(--card-bg); border: 1px solid var(--border); padding: 10px 18px; border-radius: 12px; cursor: pointer; color: var(--text-main); font-weight: 600; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .btn-sync { background: var(--primary); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
        .btn-sync:hover { transform: translateY(-2px); background: #059669; }

        /* Grid Layout */
        .grid-container { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 30px; }
        .card { background: var(--card-bg); padding: 25px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        .card h3 { font-size: 16px; margin-bottom: 20px; color: var(--text-light); font-weight: 600; }

        /* Tabel Design */
        .table-container { background: var(--card-bg); border-radius: 20px; padding: 25px; border: 1px solid var(--border); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--border); color: var(--text-light); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 18px 15px; border-bottom: 1px solid var(--border); font-size: 14px; }
        
        .badge { padding: 6px 14px; border-radius: 25px; font-size: 12px; font-weight: 700; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }

        .logout-btn { background: #ef4444; color: white; padding: 12px; border-radius: 10px; text-align: center; text-decoration: none; font-weight: 700; margin-top: auto; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>PANENUSA</h2>
        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item active">📊 Dashboard</a>
            <a href="sinkron_api.php" class="nav-item">🔄 Update Data (API)</a>
            <a href="https://sig-web.bps.go.id/" target="_blank" class="nav-item">🗺️ Peta Pangan</a>
            <a href="register.php" class="nav-item">👤 Tambah User</a>
        </div>
        <a href="logout.php" class="logout-btn">Keluar Sistem</a>
    </div>

    <div class="main-content">
        <div class="header-top">
            <div>
                <h1>Statistik Produksi Pangan</h1>
                <p style="color: var(--text-light);">Selamat datang kembali, <b><?= $_SESSION['nama'] ?></b></p>
            </div>
            <div class="action-group">
                <button class="theme-toggle" onclick="toggleTheme()">
                    <span id="theme-icon">🌙</span> <span id="theme-text">Dark Mode</span>
                </button>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="sinkron_api.php" class="btn-sync">🔄 Sinkronisasi API BPS</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid-container">
            <div class="card">
                <h3>Visualisasi Trend Produksi (Ton)</h3>
                <canvas id="chartProduksi" height="130"></canvas>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; display: flex; flex-direction: column; justify-content: center;">
                <h3 style="color: rgba(255,255,255,0.8);">Total Produksi Nasional</h3>
                <h2 style="font-size: 45px; font-weight: 800; margin: 10px 0;">
                    <?= number_format(array_sum($values)) ?> 
                    <small style="font-size: 16px; font-weight: 400;">Ton</small>
                </h2>
                <p style="opacity: 0.9; font-size: 13px; line-height: 1.6;">Berdasarkan data 10 Provinsi Unggulan Indonesia tahun terbaru yang terintegrasi dengan WebAPI BPS.</p>
            </div>
        </div>

        <div class="table-container">
            <h3 style="margin-bottom: 20px; font-weight: 700;">Detail Produksi per Wilayah</h3>
            <table>
                <thead>
                    <tr>
                        <th>Provinsi</th>
                        <th>Tahun</th>
                        <th>Produksi (Ton)</th>
                        <th>Nilai NTP</th>
                        <th>Status Ekonomi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data_tabel)): ?>
                        <tr><td colspan="5" style="text-align:center; padding: 50px; color: var(--text-light);">Data belum tersedia. Silakan lakukan sinkronisasi API.</td></tr>
                    <?php else: ?>
                        <?php foreach($data_tabel as $row): ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--primary);"><?= $row['provinsi'] ?></td>
                            <td><?= $row['tahun'] ?></td>
                            <td><b><?= number_format($row['produksi_ton']) ?></b></td>
                            <td><?= $row['nilai_ntp'] ?></td>
                            <td>
                                <span class="badge <?= ($row['nilai_ntp'] > 100 ? 'badge-success' : 'badge-danger') ?>">
                                    <?= ($row['nilai_ntp'] > 100 ? '✅ Sejahtera' : '⚠️ Waspada') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // --- LOGIKA DARK MODE ---
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateToggleButton(newTheme);
        }

        function updateToggleButton(theme) {
            const icon = document.getElementById('theme-icon');
            const text = document.getElementById('theme-text');
            if(theme === 'dark') {
                icon.innerText = '☀️';
                text.innerText = 'Light Mode';
            } else {
                icon.innerText = '🌙';
                text.innerText = 'Dark Mode';
            }
        }

        // Cek preferensi tersimpan
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateToggleButton(savedTheme);

        // --- KONFIGURASI GRAFIK ---
        const ctx = document.getElementById('chartProduksi').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Produksi Padi',
                    data: <?= json_encode($values) ?>,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { font: { size: 11 } }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    </script>
</body>
</html>
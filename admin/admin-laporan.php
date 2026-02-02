<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* CSS LAYOUT & SIDEBAR (Standar) */
        /* Hapus display:flex agar tidak bentrok dengan margin */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f8f9fa; }

        /* --- PERBAIKAN UTAMA ADA DI SINI --- */
        .content {
            margin-left: 250px; /* Geser konten ke kanan sebesar lebar sidebar */
            padding: 30px;      /* Memberi jarak di dalam konten */
            min-height: 100vh;  /* Agar background penuh setinggi layar */
        }

        /* Responsive: Jika layar kecil (HP), hilangkan margin */
        @media (max-width: 768px) {
            .sidebar { width: 0; overflow: hidden; } /* Sembunyikan sidebar di HP */
            .content { margin-left: 0; }
        }
        /* ----------------------------------- */

        /* CSS KHUSUS HALAMAN LAPORAN */
        
        /* 1. Kartu Keuangan */
        .money-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .money-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid #166534; }
        .money-card h3 { margin: 0 0 10px 0; color: #666; font-size: 14px; text-transform: uppercase; }
        .money-card .value { font-size: 24px; font-weight: bold; color: #333; }
        .money-card .sub { font-size: 12px; color: green; margin-top: 5px; }

        /* 2. Container Grafik */
        .chart-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px; }

        /* 3. Tabel Riwayat */
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f1f5f9; color: #333; }
        
        .status-done { background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        
        .btn-print { background: #2563eb; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-print:hover { background: #1d4ed8; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h1>Laporan Penjualan</h1>
        <p style="color:#666; margin-bottom:20px;">Ringkasan pendapatan toko Anda.</p>

        <div class="money-grid">
            <div class="money-card">
                <h3>Pendapatan Hari Ini</h3>
                <div class="value">Rp 450.000</div>
                <div class="sub">↗ 5 Transaksi</div>
            </div>
            <div class="money-card">
                <h3>Pendapatan Bulan Ini</h3>
                <div class="value">Rp 8.250.000</div>
                <div class="sub">↗ 120 Transaksi</div>
            </div>
            <div class="money-card" style="border-color: #ca8a04;">
                <h3>Total Keseluruhan</h3>
                <div class="value">Rp 45.100.000</div>
                <div class="sub">Sejak Toko Buka</div>
            </div>
        </div>

        <div class="chart-box">
            <h3>Grafik Penjualan Tahun 2026</h3>
            <canvas id="myChart" height="100"></canvas>
        </div>

        <div class="table-container">
            <div class="header-flex">
                <h3>Riwayat Transaksi Selesai</h3>
                <button onclick="window.print()" class="btn-print">🖨️ Cetak Laporan</button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>ID Order</th>
                        <th>Pelanggan</th>
                        <th>Barang</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>02 Feb 2026</td>
                        <td>#ORD-9920</td>
                        <td>Siti Aminah</td>
                        <td>Beras Premium (5kg)</td>
                        <td>Rp 65.000</td>
                        <td><span class="status-done">Selesai</span></td>
                    </tr>
                    <tr>
                        <td>01 Feb 2026</td>
                        <td>#ORD-9918</td>
                        <td>Budi Santoso</td>
                        <td>Minyak Goreng, Telur</td>
                        <td>Rp 62.000</td>
                        <td><span class="status-done">Selesai</span></td>
                    </tr>
                    <tr>
                        <td>01 Feb 2026</td>
                        <td>#ORD-9915</td>
                        <td>Joko Anwar</td>
                        <td>Mie Instan (Dus)</td>
                        <td>Rp 115.000</td>
                        <td><span class="status-done">Selesai</span></td>
                    </tr>
                    <tr>
                        <td>30 Jan 2026</td>
                        <td>#ORD-9910</td>
                        <td>Rina Nose</td>
                        <td>Gula Pasir (2kg)</td>
                        <td>Rp 33.000</td>
                        <td><span class="status-done">Selesai</span></td>
                    </tr>
                    <tr>
                        <td>28 Jan 2026</td>
                        <td>#ORD-9905</td>
                        <td>Dedy C.</td>
                        <td>Susu Kental Manis</td>
                        <td>Rp 11.000</td>
                        <td><span class="status-done">Selesai</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: [1200000, 1500000, 1800000, 1400000, 2000000, 2500000, 2200000, 3000000, 2800000, 3200000, 3500000, 4000000], 
                    borderColor: '#166534', 
                    backgroundColor: 'rgba(22, 101, 52, 0.1)', 
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4 
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false } 
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>
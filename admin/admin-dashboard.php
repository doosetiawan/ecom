<?php include 'sidebar.php';  ?>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        /* CSS Layout Admin */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8f9fa; }
        
        /* Sidebar */
       
        
        /* Konten */
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        
        /* Kartu Statistik */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; }
        .stat-info h2 { margin: 0; font-size: 28px; color: #333; }
        .stat-info p { margin: 0; color: #666; }
        .icon { font-size: 30px; }

        /* Tabel Recent */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>


    <div class="content">
        <h1>Dashboard Overview</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h2>15</h2>
                    <p>Pesanan Baru</p>
                </div>
                <div class="icon">📦</div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h2>Rp 4.5jt</h2>
                    <p>Pendapatan Hari Ini</p>
                </div>
                <div class="icon">💰</div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h2>85</h2>
                    <p>Total Produk</p>
                </div>
                <div class="icon">🛒</div>
            </div>
        </div>

        <h3>Pesanan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-9921</td>
                    <td>Budi Santoso</td>
                    <td>Rp 150.000</td>
                    <td><span style="color:orange; font-weight:bold;">Menunggu Verifikasi</span></td>
                </tr>
                <tr>
                    <td>#ORD-9920</td>
                    <td>Siti Aminah</td>
                    <td>Rp 65.000</td>
                    <td><span style="color:green; font-weight:bold;">Selesai</span></td>
                </tr>
                <tr>
                    <td>#ORD-9919</td>
                    <td>Joko Anwar</td>
                    <td>Rp 34.000</td>
                    <td><span style="color:blue; font-weight:bold;">Dikirim</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>
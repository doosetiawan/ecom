<?php include "sidebar.php"; ?>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8f9fa; }
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background: #f1f5f9; }
        
        /* Badges */
        .badge { padding: 5px 10px; border-radius: 50px; font-size: 12px; font-weight: bold; display: inline-block; }
        .bg-confirm { background: #ffedd5; color: #c2410c; } /* ORANYE: Menunggu Konfirmasi */
        .bg-wait { background: #fef9c3; color: #a16207; }
        .bg-pack { background: #dbeafe; color: #1e40af; }
        .bg-sent { background: #dcfce7; color: #15803d; }

        /* Buttons & Links */
        .btn-action { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; margin-right: 5px; text-decoration: none; display: inline-block;}
        .btn-process { background: #2563eb; color: white; }
        .btn-confirm { background: #ea580c; color: white; } /* Tombol Konfirmasi */
        .btn-detail { background: #64748b; color: white; }
        .btn-wa { background: #25D366; color: white; }
        
        .link-bukti { color: #0284c7; text-decoration: none; font-size: 13px; font-weight: bold; cursor: pointer; }
        .link-bukti:hover { text-decoration: underline; }

        .resi-box { font-family: monospace; font-weight: bold; color: #333; background: #eee; padding: 5px; border-radius: 4px; border: 1px dashed #999; }
    </style>
</head>
<body>

    <div class="content">
        <h1>Daftar Pesanan Masuk</h1>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Pelanggan</th>
                        <th>Ekspedisi</th> 
                        <th>Status</th>
                        <th>Aksi / Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <tr id="row-0" style="background-color: #fff7ed;"> <td>
                            <strong>#ORD-8823</strong><br>
                            <small style="color:red; font-weight:bold;">BARU!</small>
                        </td>
                        <td>Rudi Hermawan<br><small>Jakarta Selatan</small></td>
                        <td>SiCepat</td>
                        <td><span class="badge bg-confirm" id="status-0">Menunggu Konfirmasi</span></td>
                        <td id="action-0">
                            <div style="margin-bottom: 8px;">
                                <a onclick="lihatBukti()" class="link-bukti">📸 Lihat Bukti TF</a>
                            </div>
                            
                            <a href="admin-pesanan-detail.php?id=8823" class="btn-action btn-detail">👁️ Detail</a>
                            <button class="btn-action btn-confirm" onclick="terimaPesanan(0)">✅ Terima</button>
                        </td>
                    </tr>
                    <tr id="row-1">
                        <td><strong>#ORD-8821</strong></td>
                        <td>Ahmad Zaky<br><small>Surabaya</small></td>
                        <td>J&T Express</td>
                        <td><span class="badge bg-pack" id="status-1">Sedang Dikemas</span></td>
                        <td id="action-1">
                            <a href="admin-pesanan-detail.php?id=8821" class="btn-action btn-detail">👁️ Detail</a>
                            <button class="btn-action btn-process" onclick="generateResi(1, 'J&T')">⚡ Resi</button>
                        </td>
                    </tr>
                    
                    <tr id="row-2">
                        <td><strong>#ORD-8822</strong></td>
                        <td>Siti Aminah<br><small>Bandung</small></td>
                        <td>JNE Reguler</td>
                        <td><span class="badge bg-pack" id="status-2">Sedang Dikemas</span></td>
                        <td id="action-2">
                             <a href="admin-pesanan-detail.php?id=8822" class="btn-action btn-detail">👁️ Detail</a>
                            <button class="btn-action btn-process" onclick="generateResi(2, 'JNE')">⚡ Resi</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Simulasi Membuka Foto Bukti Transfer
        function lihatBukti() {
            // Membuka gambar dummy di tab baru
            const urlGambar = "https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=500&q=80"; // Gambar struk dummy
            window.open(urlGambar, '_blank');
        }

        // Fungsi saat tombol "Terima" diklik
        function terimaPesanan(idRow) {
            if(confirm("Apakah bukti transfer valid dan ingin memproses pesanan ini?")) {
                // 1. Ubah Status
                const badge = document.getElementById('status-' + idRow);
                badge.className = 'badge bg-pack';
                badge.innerText = 'Sedang Dikemas';

                // 2. Ubah Tombol Terima jadi Tombol Resi
                const actionCell = document.getElementById('action-' + idRow);
                // Kita hapus link bukti transfer (opsional) dan ganti tombolnya
                actionCell.innerHTML = `
                    <a href="admin-pesanan-detail.php" class="btn-action btn-detail">👁️ Detail</a>
                    <button class="btn-action btn-process" onclick="generateResi(${idRow}, 'SiCepat')">⚡ Resi</button>
                `;

                // 3. Ubah warna background baris jadi putih biasa
                document.getElementById('row-' + idRow).style.backgroundColor = 'white';
            }
        }

        function generateResi(idRow, kurir) {
            let randomNum = Math.floor(Math.random() * 10000000000);
            let prefix = kurir.includes("J&T") ? "JP" : (kurir.includes("JNE") ? "SUB" : "SIP");
            const noResi = prefix + randomNum;

            const badgeStatus = document.getElementById('status-' + idRow);
            badgeStatus.className = 'badge bg-sent';
            badgeStatus.innerText = 'Dikirim';

            const actionCell = document.getElementById('action-' + idRow);
            actionCell.innerHTML = `
                <div style="margin-bottom:5px;">
                    <span class="resi-box">${noResi}</span>
                </div>
                <a href="admin-pesanan-detail.php" class="btn-action btn-detail">👁️ Detail</a>
                <button class="btn-action btn-wa" onclick="window.open('https://wa.me/?text=Pesanan dikirim resi ${noResi}')">📲 WA</button>
            `;
            alert("Resi berhasil dibuat: " + noResi);
        }
    </script>
</body>
</html>
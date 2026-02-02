<!DOCTYPE html>
<html lang="id">
<?php include "sidebar.php"; ?>
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan - Cetak</title>
    <style>
        /* ============================
           STYLE TAMPILAN LAYAR (Monitor)
           ============================ */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8f9fa; }
        .content { margin-left: 250px; padding: 30px; width: 100%; min-height: 100vh;}

        .invoice-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
        
        /* Header Toko & Invoice */
        .header-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .toko-info h2 { margin: 0; color: #166534; }
        .toko-info p { margin: 2px 0; font-size: 14px; color: #555; }
        
        .order-info { text-align: right; }
        .badge { background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }

        /* Grid Pengirim & Penerima */
        .address-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 30px; }
        .address-box h4 { margin: 0 0 10px 0; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px; display: inline-block; }
        .address-box p { margin: 4px 0; font-size: 14px; color: #444; line-height: 1.5; }

        /* Tabel Produk */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f1f5f9; color: #333; font-weight: 600; }
        .text-right { text-align: right; }

        /* Total & Footer */
        .footer-section { display: flex; justify-content: flex-end; margin-top: 10px; }
        .total-box { width: 250px; text-align: right; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 14px; color: #555; }
        .grand-total { font-size: 20px; font-weight: bold; color: #166534; border-top: 2px solid #ddd; padding-top: 10px; margin-top: 5px; }

        /* Tombol - tombol */
        .actions { margin-top: 40px; text-align: center; }
        .btn-print { background: #166534; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        .btn-print:hover { background: #14532d; }
        .btn-back { text-decoration: none; color: #666; margin-right: 20px; }


        /* ============================
           STYLE KHUSUS CETAK (PRINTER)
           ============================ */
        @media print {
            /* 1. Sembunyikan Elemen Tidak Penting */
            .sidebar, .actions, .btn-back, title {
                display: none !important;
            }

            /* 2. Reset Layout Body */
            body, .content {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                width: 100% !important;
                display: block !important;
            }

            /* 3. Desain Kotak Cetak (Agar mirip label A5) */
            .invoice-box {
                box-shadow: none;
                border: 2px dashed #333; /* Garis putus-putus biar gampang digunting */
                padding: 20px;
                max-width: 100%; 
                margin: 0;
            }

            /* 4. Optimasi Ukuran Font untuk Hemat Tinta & Kertas */
            .toko-info h2 { font-size: 20px; }
            .badge { border: 1px solid #000; color: #000; background: none; } /* Hemat tinta warna */
            th { background-color: #eee !important; -webkit-print-color-adjust: exact; }
            
            /* Memaksa ukuran kertas (Opsional, tergantung browser support) */
            @page {
                size: A4 portrait;
                margin: 1cm;
            }
        }
    </style>
</head>
<body>

    <div class="content">
        <div class="actions" style="margin-top:0; margin-bottom:20px; text-align:left;">
            <a href="admin-pesanan.php" class="btn-back">&larr; Kembali</a>
        </div>

        <div class="invoice-box">
            
            <div class="header-row">
                <div class="toko-info">
                    <h2>Wawan Shop</h2> <p>Jl. Raya Solo, Jawa Tengah</p>
                    <p>WA: 0812-9999-8888</p>
                </div>
                <div class="order-info">
                    <h2 style="margin:0;">#ORD-8821</h2>
                    <p style="font-size:12px; color:#888;">02 Feb 2026, 14:30 WIB</p>
                    <div style="margin-top:5px;">
                        <span class="badge">Sedang Dikemas</span>
                    </div>
                </div>
            </div>

            <div class="address-grid">
                <div class="address-box">
                    <h4>Penerima (Tujuan)</h4>
                    <p><strong>Ahmad Zaky</strong></p>
                    <p>0812-3456-7890</p>
                    <p>Jl. Melati No. 45, RT 02/RW 05</p>
                    <p>Kec. Gubeng, Surabaya</p>
                    <p>Jawa Timur, 60281</p>
                </div>
                <div class="address-box">
                    <h4>Info Ekspedisi</h4>
                    <p>Kurir: <strong>J&T Express</strong></p>
                    <p>Berat: 2.1 Kg</p>
                    <p>No Resi: -</p>
                    <br>
                    <p style="font-size:12px; font-style:italic;">Catatan: Barang mudah pecah, harap hati-hati.</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-right">Harga</th>
                        <th style="text-align:center;">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Beras Premium (5kg)</td>
                        <td class="text-right">65.000</td>
                        <td style="text-align:center;">1</td>
                        <td class="text-right">65.000</td>
                    </tr>
                    <tr>
                        <td>Minyak Goreng 2L</td>
                        <td class="text-right">34.000</td>
                        <td style="text-align:center;">2</td>
                        <td class="text-right">68.000</td>
                    </tr>
                    <tr>
                        <td>Gula Pasir 1kg</td>
                        <td class="text-right">15.000</td>
                        <td style="text-align:center;">1</td>
                        <td class="text-right">15.000</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-section">
                <div class="total-box">
                    <div class="total-row">
                        <span>Total Barang:</span>
                        <span>Rp 148.000</span>
                    </div>
                    <div class="total-row">
                        <span>Ongkir:</span>
                        <span>Rp 24.000</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total Bayar:</span>
                        <span>Rp 172.000</span>
                    </div>
                </div>
            </div>

        </div> <div class="actions">
            <button onclick="window.print()" class="btn-print">🖨️ Cetak Invoice / Label</button>
            <p style="font-size:12px; color:#666; margin-top:10px;">
                Tips: Atur ukuran kertas ke <strong>A4</strong> atau <strong>A5</strong> di pengaturan printer.<br>
                Jika print A4, gunting sesuai garis putus-putus.
            </p>
        </div>
    </div>

</body>
</html>
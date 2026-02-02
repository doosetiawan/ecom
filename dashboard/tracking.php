<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan</title>
    <style>
        /* CSS INTERNAL KHUSUS HALAMAN INI */
        body { font-family: sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .success-box { text-align: center; margin-bottom: 30px; }
        h2 { color: #16a34a; margin-bottom: 5px; }
        
        /* Tombol WA */
        .wa-box { background: #dcfce7; padding: 15px; border-radius: 8px; border: 1px solid #22c55e; text-align: center; margin-bottom: 30px; }
        .btn-wa { background: #25D366; color: white; padding: 10px 20px; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; margin-top: 10px; }
        
        /* Timeline Style */
        .timeline { list-style: none; padding-left: 20px; border-left: 2px solid #ddd; margin-left: 10px; }
        .timeline-item { position: relative; padding-bottom: 25px; padding-left: 15px; }
        .timeline-item::before { content: ''; position: absolute; left: -26px; top: 0; width: 10px; height: 10px; background: #2563eb; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 0 2px #2563eb; }
        .status-title { font-weight: bold; display: block; }
        .status-desc { font-size: 12px; color: #666; }
    </style>
</head>
<body>

    <div class="container">
        <div class="success-box">
            <h2>Pesanan Dibuat!</h2>
            <p>ID: <strong id="order-id">...</strong></p>
        </div>

        <div class="wa-box">
            <p><strong>Langkah Terakhir:</strong><br>Klik tombol di bawah untuk mengirim detail pesanan & bukti bayar ke Admin.</p>
            <a href="#" id="link-wa" class="btn-wa" target="_blank">📲 Kirim ke WhatsApp</a>
        </div>

        <h3>Status Pengiriman</h3>
        <ul class="timeline">
            <li class="timeline-item">
                <span class="status-title">Menunggu Verifikasi</span>
                <span class="status-desc">Bukti bayar diterima sistem, menunggu admin.</span>
            </li>
            <li class="timeline-item" style="opacity: 0.5;">
                <span class="status-title">Pesanan Dikemas</span>
                <span class="status-desc">Penjual sedang menyiapkan barang.</span>
            </li>
            <li class="timeline-item" style="opacity: 0.5;">
                <span class="status-title">Sedang Dikirim</span>
                <span class="status-desc">Kurir membawa paket Anda.</span>
            </li>
        </ul>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #2563eb; text-decoration: none;">Belanja Lagi</a>
        </div>
    </div>

    <script>
        // Ambil data
        const id = localStorage.getItem('order_id');
        const nama = localStorage.getItem('order_nama');
        const produk = localStorage.getItem('produk_nama');
        const total = localStorage.getItem('order_total');
        const alamat = localStorage.getItem('order_alamat');
        const kurir = localStorage.getItem('order_kurir');

        document.getElementById('order-id').innerText = id;

        // Buat Link WA
        const noHP = "628123456789"; // Ganti No HP Toko
        
        let text = `*Halo Admin, Konfirmasi Pesanan Baru* %0A`;
        text += `ID: ${id} %0A`;
        text += `Nama: ${nama} %0A`;
        text += `Item: ${produk} %0A`;
        text += `Total: Rp ${parseInt(total).toLocaleString('id-ID')} %0A`;
        text += `Kurir: ${kurir} %0A`;
        text += `Alamat: ${alamat} %0A`;
        text += `-------------------- %0A`;
        text += `Bukti bayar sudah diupload. Mohon diproses.`;

        document.getElementById('link-wa').href = `https://wa.me/${noHP}?text=${text}`;
    </script>
</body>
</html>
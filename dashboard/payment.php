<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <style>
        /* CSS INTERNAL KHUSUS HALAMAN INI */
        body { font-family: sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .bank-info { background: #fffbeb; border: 1px solid #fcd34d; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .amount { font-size: 24px; color: #d97706; font-weight: bold; margin: 10px 0; }
        
        label { display: block; text-align: left; margin-bottom: 5px; font-weight: bold; }
        input[type="file"] { width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        
        button { width: 100%; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Silakan Transfer</h2>
        <p>Lakukan pembayaran sebelum 1x24 jam</p>

        <div class="bank-info">
            <span>Total yang harus dibayar:</span>
            <div class="amount" id="total-display">Rp 0</div>
            <hr>
            <h3>BCA: 123-456-789</h3>
            <p>a.n Toko Saya Official</p>
        </div>

        <form onsubmit="event.preventDefault(); selesai();">
            <label>Upload Bukti Transfer</label>
            <input type="file" required accept="image/*">
            
            <button type="submit">Konfirmasi Pembayaran</button>
        </form>
    </div>

    <script>
        const total = parseInt(localStorage.getItem('order_total')) || 0;
        document.getElementById('total-display').innerText = 'Rp ' + total.toLocaleString('id-ID');

        function selesai() {
            // Generate ID Pesanan Dummy
            const idPesanan = 'ORD-' + Math.floor(Math.random() * 9999);
            localStorage.setItem('order_id', idPesanan);
            
            // Pindah ke tracking
            window.location.href = 'tracking.php';
        }
    </script>
</body>
</html>
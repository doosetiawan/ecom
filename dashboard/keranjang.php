<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #166534; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .cart-item { display: flex; align-items: center; border-bottom: 1px solid #eee; padding: 15px 0; }
        .cart-item img { width: 60px; height: 60px; border-radius: 5px; object-fit: cover; margin-right: 15px; }
        .info { flex: 1; }
        .info h4 { margin: 0; color: #333; }
        .info small { color: #666; }
        
        .actions { display: flex; align-items: center; gap: 15px; }
        .btn-del { color: red; cursor: pointer; font-weight: bold; background: none; border: none; }
        
        .total-section { margin-top: 30px; text-align: right; }
        .grand-total { font-size: 24px; font-weight: bold; color: #ea580c; }
        
        .btn-checkout { background: #166534; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 10px; }
        .btn-back { text-decoration: none; color: #666; margin-right: 20px; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Keranjang Belanja</h2>
        <div id="cart-list">
            <p style="text-align:center; padding: 20px;">Keranjang kosong...</p>
        </div>

        <div class="total-section" id="footer-cart" style="display:none;">
            <p>Total Belanja:</p>
            <div class="grand-total" id="total-price">Rp 0</div>
            <br>
            <a href="index.php" class="btn-back">&larr; Lanjut Belanja</a>
            <a href="checkout.php" class="btn-checkout">Checkout Sekarang &rarr;</a>
        </div>
    </div>

    <script>
        loadCart();

        function loadCart() {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            let html = '';
            let total = 0;

            if(cart.length === 0) {
                document.getElementById('cart-list').innerHTML = '<p style="text-align:center; color:#888;">Keranjang Anda masih kosong.</p>';
                document.getElementById('footer-cart').style.display = 'none';
                return;
            }

            cart.forEach((item, index) => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                html += `
                <div class="cart-item">
                    <img src="${item.gambar}">
                    <div class="info">
                        <h4>${item.nama}</h4>
                        <small>Rp ${item.harga.toLocaleString()} x ${item.qty}</small>
                    </div>
                    <div class="actions">
                        <strong>Rp ${subtotal.toLocaleString()}</strong>
                        <button class="btn-del" onclick="hapusItem(${index})">❌</button>
                    </div>
                </div>`;
            });

            document.getElementById('cart-list').innerHTML = html;
            document.getElementById('total-price').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('footer-cart').style.display = 'block';
        }

        function hapusItem(index) {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            cart.splice(index, 1); // Hapus item dari array
            localStorage.setItem('myCart', JSON.stringify(cart));
            loadCart(); // Reload tampilan
        }
    </script>
</body>
</html>
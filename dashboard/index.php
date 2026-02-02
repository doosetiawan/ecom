<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sembako Murah - Toko Online</title>
    <style>
        /* CSS GLOBAL */
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        
        /* CONTAINER UTAMA (Flexbox untuk Sidebar + Konten) */
        .main-container { 
            max-width: 1200px; 
            margin: 30px auto; 
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }

        /* HEADER */
        header { 
            background: white; 
            padding: 20px 40px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo h1 { margin: 0; color: #166534; font-size: 24px; }
        .logo small { color: #666; }

        /* SIDEBAR KATEGORI */
        .sidebar {
            flex: 0 0 250px; /* Lebar tetap 250px */
            background: white;
            padding: 20px;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            position: sticky;
            top: 100px;
        }
        
        .sidebar h3 { margin-top: 0; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .menu-item {
            display: block;
            width: 100%;
            text-align: left;
            padding: 12px;
            margin-bottom: 5px;
            background: none;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            color: #555;
            font-size: 15px;
            transition: 0.2s;
        }
        
        .menu-item:hover { background: #f3f4f6; color: #166534; font-weight: bold; }
        .menu-item.active { background: #dcfce7; color: #166534; font-weight: bold; }

        /* AREA PRODUK */
        .content-area { flex: 1; }

        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); /* 3 Kolom agar pas dengan sidebar */
            gap: 20px; 
        }

        /* CARD PRODUK */
        .card { 
            background: white; 
            border-radius: 10px; 
            overflow: hidden; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .card-img { 
            width: 100%; height: 180px; object-fit: cover; 
        }
        
        .card-body { padding: 15px; display: flex; flex-direction: column; flex-grow: 1; }
        h4 { margin: 0 0 10px; font-size: 16px; color: #333; line-height: 1.4; min-height: 44px; }
        .category-tag { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        
        .price { font-size: 18px; font-weight: bold; color: #ea580c; margin-bottom: 15px; margin-top: auto; }
        
        button.btn-buy { 
            width: 100%; background: #166534; color: white; border: none; padding: 10px; 
            border-radius: 6px; cursor: pointer; font-weight: 600; 
        }
        button.btn-buy:hover { background: #14532d; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main-container { flex-direction: column; }
            .sidebar { width: 100%; margin-bottom: 20px; }
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <h1>Wawan Shop</h1>
            <small>Lengkap, Murah, & Cepat</small>
        </div>
        <div style="font-weight: bold; color: #166534;">
            🛒 Keranjang
        </div>
    </header>

    <div class="main-container">
        
        <aside class="sidebar">
            <h3>Kategori Produk</h3>
            <button class="menu-item active" onclick="filterProduk('semua', this)">📋 Semua Produk</button>
            <button class="menu-item" onclick="filterProduk('beras', this)">🍚 Beras & Biji-bijian</button>
            <button class="menu-item" onclick="filterProduk('minyak', this)">🧂 Minyak & Bumbu</button>
            <button class="menu-item" onclick="filterProduk('protein', this)">🥚 Telur & Protein</button>
            <button class="menu-item" onclick="filterProduk('mie', this)">🍜 Mie & Instan</button>
            <button class="menu-item" onclick="filterProduk('minuman', this)">☕ Minuman</button>
            <button class="menu-item" onclick="filterProduk('sabun', this)">🧼 Sabun & Cuci</button>
        </aside>

        <main class="content-area">
            <h2 id="judul-kategori" style="margin-top: 0; margin-bottom: 20px; color: #333;">Semua Produk</h2>
            
            <div class="product-grid">
                
                <div class="card" data-kategori="beras">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Beras</span>
                        <h4>Beras Premium (5kg)</h4>
                        <span class="price">Rp 65.000</span>
                        <button class="btn-buy" onclick="beli('Beras Premium 5kg', 65000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="beras">
                    <img src="https://images.unsplash.com/photo-1627485937980-221c88ac04f9?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Tepung</span>
                        <h4>Tepung Terigu Segitiga (1kg)</h4>
                        <span class="price">Rp 12.000</span>
                        <button class="btn-buy" onclick="beli('Tepung Terigu 1kg', 12000)">+ Keranjang</button>
                    </div>
                </div>

                <div class="card" data-kategori="minyak">
                    <img src="https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Minyak</span>
                        <h4>Minyak Goreng Pouch (2L)</h4>
                        <span class="price">Rp 34.000</span>
                        <button class="btn-buy" onclick="beli('Minyak Goreng 2L', 34000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="minyak">
                    <img src="https://images.unsplash.com/photo-1596706059424-6dc488c9bb71?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Gula</span>
                        <h4>Gula Pasir Putih (1kg)</h4>
                        <span class="price">Rp 16.500</span>
                        <button class="btn-buy" onclick="beli('Gula Pasir 1kg', 16500)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="minyak">
                    <img src="https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Bumbu</span>
                        <h4>Kecap Manis Botol (550ml)</h4>
                        <span class="price">Rp 22.000</span>
                        <button class="btn-buy" onclick="beli('Kecap Manis 550ml', 22000)">+ Keranjang</button>
                    </div>
                </div>

                <div class="card" data-kategori="protein">
                    <img src="https://images.unsplash.com/photo-1506976785307-8732e854ad03?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Telur</span>
                        <h4>Telur Ayam Negeri (1kg)</h4>
                        <span class="price">Rp 28.000</span>
                        <button class="btn-buy" onclick="beli('Telur Ayam 1kg', 28000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="protein">
                    <img src="https://plus.unsplash.com/premium_photo-1671378393359-99443c7b8089?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Kaleng</span>
                        <h4>Sarden Kaleng Besar (425g)</h4>
                        <span class="price">Rp 24.000</span>
                        <button class="btn-buy" onclick="beli('Sarden Besar', 24000)">+ Keranjang</button>
                    </div>
                </div>

                <div class="card" data-kategori="mie">
                    <img src="https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Mie Instan</span>
                        <h4>Mie Goreng (1 Dus / 40pcs)</h4>
                        <span class="price">Rp 115.000</span>
                        <button class="btn-buy" onclick="beli('Mie Goreng Dus', 115000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="mie">
                    <img src="https://images.unsplash.com/photo-1552611052-33e04de081de?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Pasta</span>
                        <h4>Spaghetti La Fonte (500g)</h4>
                        <span class="price">Rp 18.000</span>
                        <button class="btn-buy" onclick="beli('Spaghetti 500g', 18000)">+ Keranjang</button>
                    </div>
                </div>

                <div class="card" data-kategori="minuman">
                    <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Kopi</span>
                        <h4>Kopi Bubuk Hitam (165g)</h4>
                        <span class="price">Rp 15.000</span>
                        <button class="btn-buy" onclick="beli('Kopi Bubuk', 15000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="minuman">
                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Susu</span>
                        <h4>Susu Kental Manis (Kaleng)</h4>
                        <span class="price">Rp 11.000</span>
                        <button class="btn-buy" onclick="beli('Susu Kental Manis', 11000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="minuman">
                    <img src="https://images.unsplash.com/photo-1597481499750-3e6b22637e12?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Teh</span>
                        <h4>Teh Celup (Isi 25)</h4>
                        <span class="price">Rp 7.500</span>
                        <button class="btn-buy" onclick="beli('Teh Celup 25s', 7500)">+ Keranjang</button>
                    </div>
                </div>

                <div class="card" data-kategori="sabun">
                    <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Kebersihan</span>
                        <h4>Sabun Cuci Piring (780ml)</h4>
                        <span class="price">Rp 18.000</span>
                        <button class="btn-buy" onclick="beli('Sabun Cuci Piring', 18000)">+ Keranjang</button>
                    </div>
                </div>
                <div class="card" data-kategori="sabun">
                    <img src="https://images.unsplash.com/photo-1520106212299-d99c443e4568?w=500" class="card-img">
                    <div class="card-body">
                        <span class="category-tag">Mandi</span>
                        <h4>Sabun Mandi Cair (450ml)</h4>
                        <span class="price">Rp 25.000</span>
                        <button class="btn-buy" onclick="beli('Sabun Mandi Cair', 25000)">+ Keranjang</button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        // Logika Pembelian (Sama seperti sebelumnya)
        function beli(nama, harga) {
            localStorage.setItem('produk_nama', nama);
            localStorage.setItem('produk_harga', harga);
            window.location.href = 'checkout.php';
        }

        // Logika Filter Kategori
        function filterProduk(kategori, elemenTombol) {
            // 1. Ubah Judul
            const judul = document.getElementById('judul-kategori');
            if(kategori === 'semua') judul.innerText = "Semua Produk";
            else judul.innerText = elemenTombol.innerText; // Ambil teks dari tombol

            // 2. Atur Tombol Aktif (Warna Hijau)
            const semuaTombol = document.querySelectorAll('.menu-item');
            semuaTombol.forEach(btn => btn.classList.remove('active'));
            elemenTombol.classList.add('active');

            // 3. Filter Kartu Produk
            const kartu = document.querySelectorAll('.card');
            
            kartu.forEach(item => {
                const kategoriItem = item.getAttribute('data-kategori');
                
                if (kategori === 'semua') {
                    item.style.display = 'flex'; // Tampilkan semua
                } else {
                    if (kategoriItem === kategori) {
                        item.style.display = 'flex'; // Tampilkan yang cocok
                    } else {
                        item.style.display = 'none'; // Sembunyikan yang beda
                    }
                }
            });
        }
    </script>
</body>
</html>
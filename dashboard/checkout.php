<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Lengkap</title>
    <style>
        /* CSS INTERNAL */
        body { font-family: 'Segoe UI', sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

        h2 { text-align: center; color: #166534; margin-top: 0; }
        
        .summary { background: #dcfce7; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #86efac; color: #14532d; }
        
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; color: #374151; }
        input, textarea, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #166534; border-color: transparent; }
        
        .total-box { display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; border-top: 2px dashed #ccc; padding-top: 15px; margin-top: 10px; }
        
        .btn-pay { width: 100%; background: #166534; color: white; border: none; padding: 14px; border-radius: 6px; cursor: pointer; font-size: 16px; margin-top: 15px; font-weight: bold; transition: 0.2s; }
        .btn-pay:hover { background: #14532d; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }

        .row-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Formulir Pengiriman</h2>
        
        <div class="summary">
            <div style="display:flex; justify-content:space-between;">
                <span id="nama-produk">Loading...</span>
                <span id="harga-produk">Rp 0</span>
            </div>
        </div>

        <form onsubmit="event.preventDefault(); kePembayaran();">
            <label>Nama Penerima</label>
            <input type="text" id="nama" required placeholder="Contoh: Budi Santoso">

            <label>Provinsi</label>
            <select id="provinsi" required onchange="loadKota(this.value)">
                <option value="">Pilih Provinsi...</option>
            </select>

            <label>Kota/Kabupaten</label>
            <select id="kota" required disabled onchange="loadKecamatan(this.value)">
                <option value="">Pilih Kota...</option>
            </select>

            <div class="row-grid">
                <div>
                    <label>Kecamatan</label>
                    <select id="kecamatan" required disabled onchange="loadKelurahan(this.value)">
                        <option value="">Pilih Kecamatan...</option>
                    </select>
                </div>
                <div>
                    <label>Kelurahan</label>
                    <select id="kelurahan" required disabled>
                        <option value="">Pilih Kelurahan...</option>
                    </select>
                </div>
            </div>

            <label>Kode Pos</label>
            <input type="number" id="kodepos" required placeholder="Masukkan Kode Pos">

            <label>Detail Alamat (Jalan, No Rumah, RT/RW)</label>
            <textarea id="alamat_detail" rows="2" required placeholder="Contoh: Jl. Mawar No. 15, RT 01 RW 02, Patokan Pagar Hitam"></textarea>

            <label>Pilih Ekspedisi</label>
            <select id="kurir" onchange="hitungTotal()" required>
                <option value="" data-ongkir="0">-- Pilih Kurir --</option>
                <option value="JNE" data-ongkir="12000">JNE (Rp 12.000)</option>
                <option value="J&T" data-ongkir="10000">J&T (Rp 10.000)</option>
                <option value="SiCepat" data-ongkir="15000">SiCepat (Rp 15.000)</option>
            </select>

            <div class="total-box">
                <span>Total Bayar:</span>
                <span id="total-bayar" style="color: #166534;">Rp 0</span>
            </div>

            <button type="submit" class="btn-pay">Lanjut Bayar</button>
            <a href="index.html" class="btn-back">Batal</a>
        </form>
    </div>

    <script>
        // --- 1. SETUP DATA PRODUK ---
        const hargaBarang = parseInt(localStorage.getItem('produk_harga')) || 0;
        document.getElementById('nama-produk').innerText = localStorage.getItem('produk_nama');
        document.getElementById('harga-produk').innerText = 'Rp ' + hargaBarang.toLocaleString('id-ID');

        // --- 2. API WILAYAH INDONESIA ---
        const baseURL = 'https://www.emsifa.com/api-wilayah-indonesia/api';

        // Load Provinsi
        fetch(`${baseURL}/provinces.json`)
            .then(response => response.json())
            .then(provinces => {
                let options = '<option value="">Pilih Provinsi...</option>';
                provinces.forEach(prov => {
                    options += `<option value="${prov.id}" data-name="${prov.name}">${prov.name}</option>`;
                });
                document.getElementById('provinsi').innerHTML = options;
            });

        function loadKota(provId) {
            const kotaSelect = document.getElementById('kota');
            kotaSelect.innerHTML = '<option>Loading...</option>';
            kotaSelect.disabled = true;

            fetch(`${baseURL}/regencies/${provId}.json`)
                .then(response => response.json())
                .then(regencies => {
                    let options = '<option value="">Pilih Kota...</option>';
                    regencies.forEach(city => {
                        options += `<option value="${city.id}" data-name="${city.name}">${city.name}</option>`;
                    });
                    kotaSelect.innerHTML = options;
                    kotaSelect.disabled = false;
                });
        }

        function loadKecamatan(kotaId) {
            const kecSelect = document.getElementById('kecamatan');
            kecSelect.innerHTML = '<option>Loading...</option>';
            kecSelect.disabled = true;

            fetch(`${baseURL}/districts/${kotaId}.json`)
                .then(response => response.json())
                .then(districts => {
                    let options = '<option value="">Pilih Kecamatan...</option>';
                    districts.forEach(dist => {
                        options += `<option value="${dist.id}" data-name="${dist.name}">${dist.name}</option>`;
                    });
                    kecSelect.innerHTML = options;
                    kecSelect.disabled = false;
                });
        }

        function loadKelurahan(kecId) {
            const kelSelect = document.getElementById('kelurahan');
            kelSelect.innerHTML = '<option>Loading...</option>';
            kelSelect.disabled = true;

            fetch(`${baseURL}/villages/${kecId}.json`)
                .then(response => response.json())
                .then(villages => {
                    let options = '<option value="">Pilih Kelurahan...</option>';
                    villages.forEach(vill => {
                        options += `<option value="${vill.id}" data-name="${vill.name}">${vill.name}</option>`;
                    });
                    kelSelect.innerHTML = options;
                    kelSelect.disabled = false;
                });
        }

        // --- 3. LOGIKA CHECKOUT ---
        function hitungTotal() {
            const select = document.getElementById('kurir');
            const ongkir = parseInt(select.options[select.selectedIndex].getAttribute('data-ongkir')) || 0;
            const total = hargaBarang + ongkir;
            
            document.getElementById('total-bayar').innerText = 'Rp ' + total.toLocaleString('id-ID');

            localStorage.setItem('order_total', total);
            localStorage.setItem('order_kurir', select.value);
            localStorage.setItem('order_ongkir', ongkir);
        }

        function kePembayaran() {
            const nama = document.getElementById('nama').value;
            const kurir = document.getElementById('kurir').value;

            // Ambil Teks dari Dropdown
            const selProv = document.getElementById('provinsi');
            const txtProv = selProv.options[selProv.selectedIndex].getAttribute('data-name');

            const selKota = document.getElementById('kota');
            const txtKota = selKota.options[selKota.selectedIndex].getAttribute('data-name');

            const selKec = document.getElementById('kecamatan');
            const txtKec = selKec.options[selKec.selectedIndex].getAttribute('data-name');

            const selKel = document.getElementById('kelurahan');
            const txtKel = selKel.options[selKel.selectedIndex].getAttribute('data-name');

            const detail = document.getElementById('alamat_detail').value;
            // Ambil Kode Pos Manual
            const pos = document.getElementById('kodepos').value;

            if(!kurir || !txtProv || !txtKota || !pos) { alert('Lengkapi data alamat dulu!'); return; }

            // Gabungkan alamat
            const alamatLengkap = `${detail}, Kel. ${txtKel}, Kec. ${txtKec}, ${txtKota}, ${txtProv}, Kode Pos ${pos}`;

            localStorage.setItem('order_nama', nama);
            localStorage.setItem('order_alamat', alamatLengkap);
            
            // Redirect ke halaman pembayaran (sesuaikan nama file, payment.html atau payment.php)
            window.location.href = 'payment.php'; 
        }

        hitungTotal();
    </script>
</body>
</html>
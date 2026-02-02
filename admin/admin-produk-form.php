<!DOCTYPE html>
<html lang="id">
<?php include "sidebar.php"; ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Produk</title>
    <style>
        /* Menggunakan style dasar yang sama agar konsisten */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8f9fa; }
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 800px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        textarea { height: 100px; resize: vertical; }
        
        .btn-save { background: #166534; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .btn-save:hover { background: #14532d; }
        .btn-back { color: #666; text-decoration: none; margin-right: 15px; }
    </style>
</head>
<body>

    <div class="content">
        <h1>Form Produk</h1>
        
        <div class="form-container">
            <form action="proses_simpan_produk.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" placeholder="Contoh: Beras Premium 5kg" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="Sembako">Sembako</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Bumbu">Bumbu Dapur</option>
                        <option value="Perlengkapan">Perlengkapan Rumah</option>
                    </select>
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex:1;">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="0" required>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Stok</label>
                        <input type="number" name="stok" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/*">
                    <small style="color: #666;">Format JPG, PNG. Maksimal 2MB.</small>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" placeholder="Jelaskan detail produk..."></textarea>
                </div>

                <br>
                <a href="admin-produk.php" class="btn-back">Kembali</a>
                <button type="button" class="btn-save" onclick="simpan()">Simpan Produk</button>
            </form>
        </div>
    </div>

    <script>
        function simpan() {
            // Simulasi simpan (karena belum ada database)
            alert("Data berhasil disimpan! (Simulasi)");
            window.location.href = 'admin-produk.php';
        }
    </script>
</body>
</html>
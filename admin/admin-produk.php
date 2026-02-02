<!DOCTYPE html>
<html lang="id">
<?php include "sidebar.php"; ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <style>
        /* Tetap gunakan style yang ada sebelumnya */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8f9fa; }
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        /* Tombol Tambah yang sudah diperbaiki style-nya */
        .btn-add { background: #166534; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-add:hover { background: #14532d; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background: #f3f4f6; }
        
        .thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; background: #ddd; }
        .btn-edit { color: blue; cursor: pointer; margin-right: 10px; text-decoration: none; }
        .btn-del { color: red; cursor: pointer; }
    </style>
</head>
<body>

    <div class="content">
        <div class="header-flex">
            <h1>Daftar Produk</h1>
            <a href="admin-produk-form.php" class="btn-add">+ Tambah Produk</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100" class="thumb"></td>
                    <td>Beras Premium 5kg</td>
                    <td>Beras</td>
                    <td>Rp 65.000</td>
                    <td>50</td>
                    <td>
                        <a href="admin-produk-form.php?id=1" class="btn-edit">Edit</a>
                        <span class="btn-del" onclick="hapus(this)">Hapus</span>
                    </td>
                </tr>
                </tbody>
        </table>
    </div>

    <script>
        function hapus(el) {
            if(confirm('Yakin ingin menghapus produk ini?')) {
                var row = el.parentNode.parentNode;
                row.parentNode.removeChild(row);
            }
        }
    </script>
</body>
</html>
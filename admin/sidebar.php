<?php
// Mendapatkan nama file yang sedang dibuka (misal: admin_dashboard.php)
$page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* ===============================
   STYLE SIDEBAR ADMIN
   =============================== */

/* 1. Container Utama Sidebar */
.sidebar {
    width: 250px;             /* Lebar sidebar */
    height: 100vh;            /* Tinggi full layar */
    background-color: #166534; /* Warna Hijau Utama (sesuai file admin Anda) */
    color: #ffffff;           /* Warna teks putih */
    position: fixed;          /* Agar tetap diam saat discroll */
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;   /* Menyusun isi dari atas ke bawah */
    box-shadow: 4px 0 10px rgba(0,0,0,0.1); /* Bayangan halus di kanan */
    z-index: 1000;            /* Pastikan sidebar selalu di atas konten lain */
}

/* 2. Judul "Admin Toko" */
.sidebar h3 {
    text-align: center;
    padding: 20px 0;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 1px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1); /* Garis pemisah tipis */
    background: #14532d;      /* Warna sedikit lebih gelap untuk header */
}

/* 3. Container Menu */
.menu {
    padding-top: 10px;
    display: flex;
    flex-direction: column;
    height: 100%;             /* Mengisi sisa ruang */
}

/* 4. Link Menu (<a>) */
.menu a {
    display: flex;            /* Menggunakan flex agar ikon & teks rapi */
    align-items: center;
    padding: 15px 25px;       /* Jarak dalam tombol */
    color: rgba(255, 255, 255, 0.8); /* Warna putih agak transparan (biar tidak mencolok) */
    text-decoration: none;    /* Hilangkan garis bawah */
    font-family: 'Segoe UI', sans-serif;
    font-size: 15px;
    transition: all 0.3s ease; /* Animasi halus saat hover */
    border-left: 4px solid transparent; /* Persiapan untuk border aktif */
}

/* 5. Efek Hover (Saat mouse di atas menu) */
.menu a:hover {
    background-color: #14532d; /* Warna background jadi lebih gelap */
    color: #ffffff;            /* Teks jadi putih terang */
    padding-left: 30px;        /* Efek geser sedikit ke kanan */
}

/* 6. Status Aktif (Halaman yang sedang dibuka) */
/* Class ini otomatis ditambahkan oleh logika PHP Anda */
.menu a.active {
    background-color: #14532d; /* Background gelap */
    color: #ffffff;            /* Teks putih terang */
    border-left-color: #4ade80; /* Garis aksen hijau muda di kiri */
    font-weight: 600;
    box-shadow: inset 5px 0 10px -5px rgba(0,0,0,0.2);
}

/* 7. Khusus Tombol Keluar */
/* Menimpa style inline default untuk efek hover yang lebih bagus */
.menu a[href="admin_login.html"]:hover {
    background-color: #7f1d1d !important; /* Merah gelap saat hover */
    color: #ffcccc !important; /* Teks merah muda terang */
}
</style>
<div class="sidebar">
    <h3>Admin Toko</h3>
    <div class="menu">
        <a href="admin-dashboard.php" class="<?php echo ($page == 'admin-dashboard.php') ? 'active' : ''; ?>">
            📊 Dashboard
        </a>

        <a href="admin-pesanan.php" class="<?php echo ($page == 'admin-pesanan.php') ? 'active' : ''; ?>">
            📦 Pesanan Masuk
        </a>

        <a href="admin-produk.php" class="<?php echo ($page == 'admin-produk.php') ? 'active' : ''; ?>">
            🛍️ Kelola Produk
        </a>
        <a href="admin-laporan.php" class="<?php echo ($page == 'admin-laporan.php') ? 'active' : ''; ?>">
    📈 Laporan & Omset
</a>

        <a href="admin_login.html" style="margin-top: 50px; color: #ffadad;">
            🚪 Keluar
        </a>
    </div>
</div>
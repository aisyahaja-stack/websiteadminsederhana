<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Inter, Arial, Helvetica, sans-serif;
}

:root{
    --bg: #e8eff9;
    --panel: #ffffff;
    --primary: #4f46e5;
    --primary-soft: #eef2ff;
    --text: #24305e;
    --muted: #64748b;
    --border: #dbe3f0;
}

body{
    background: radial-gradient(circle at top left, rgba(79,70,229,0.15), transparent 42%),
                radial-gradient(circle at bottom right, rgba(59,130,246,0.12), transparent 38%),
                var(--bg);
    min-height:100vh;
    color: var(--text);
    scroll-behavior: smooth;
}

.sidebar{
    width:250px;
    min-height:100vh;
    background: linear-gradient(180deg, #3730a3, #4338ca);
    color:white;
    position:fixed;
    left:0;
    top:0;
    padding:32px 24px;
    display:flex;
    flex-direction:column;
    gap:32px;
}

.sidebar h2{
    font-size:1.45rem;
    letter-spacing:0.05em;
    text-transform: uppercase;
}

.sidebar nav{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.sidebar a{
    color: rgba(255,255,255,0.88);
    text-decoration:none;
    font-size:0.97rem;
    padding:12px 16px;
    border-radius:12px;
    transition: background 0.25s ease, color 0.25s ease;
    display:flex;
    align-items:center;
}

.sidebar a.active,
.sidebar a:hover{
    background: rgba(255,255,255,0.14);
    color: #ffffff;
}

.main{
    margin-left:280px;
    padding:40px 36px;
}

.header{
    background: var(--panel);
    padding:28px 32px;
    border-radius:24px;
    box-shadow: 0 24px 72px rgba(15,23,42,0.08);
    border: 1px solid var(--border);
}

.header h2{
    font-size:2rem;
    margin-bottom:8px;
}

.header p{
    color: var(--muted);
    font-size:0.98rem;
}

.section-content{
    margin-top:28px;
    display:grid;
    gap:20px;
}

.section-panel{
    background: var(--panel);
    border-radius:22px;
    padding:24px;
    border: 1px solid var(--border);
    box-shadow:0 16px 36px rgba(15,23,42,0.06);
}

.section-panel h3{
    margin-bottom:12px;
    font-size:1.2rem;
}

.section-panel p{
    color: var(--muted);
    line-height:1.75;
}

.card-container{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap:24px;
    margin-top:28px;
}

.card{
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    padding:26px;
    border-radius:24px;
    box-shadow:0 18px 40px rgba(15,23,42,0.08);
    border: 1px solid rgba(148,163,184,0.18);
}

.card h3{
    color: var(--muted);
    font-size:0.95rem;
    letter-spacing:0.02em;
}

.card h1{
    margin-top:16px;
    color: var(--primary);
    font-size:2.4rem;
}

@media(max-width: 900px){
    .sidebar{
        position:relative;
        width:100%;
        min-height:auto;
        padding-bottom:20px;
    }

    .main{
        margin:0;
        padding:24px;
    }
}
</style>

</head>
<body>

<div class="sidebar">

<h2>My Website</h2>

<nav>
    <a class="active" href="#top">Dashboard</a>
    <a href="#user">User</a>
    <a href="#produk">Produk</a>
    <a href="#laporan">Laporan</a>
    <a href="index.php">Logout</a>
</nav>

</div>

<div class="main" id="top">

<div class="header">
<h2>Selamat Datang di Dashboard</h2>
<p>Halo Admin 👋</p>
</div>

<div class="section-content">
    <section class="section-panel" id="produk">
        <h3>Produk</h3>
        <p>Di sini Anda dapat menambahkan produk baru, melakukan update harga, dan memantau stok barang secara real time. Pastikan data produk selalu akurat untuk melayani pelanggan dengan cepat.</p>
    </section>
    <section class="section-panel" id="user">
        <h3>User</h3>
        <p>Bagian user membantu Anda mengelola akun pelanggan dan petugas. Gunakan fitur ini untuk memastikan setiap pelanggan mendapatkan layanan yang ramah dan profesional.</p>
    </section>
    <section class="section-panel" id="laporan">
        <h3>Laporan</h3>
        <p>Di halaman laporan Anda dapat memeriksa ringkasan penjualan, keputusan penting, dan performa toko. Laporan ini membantu mengambil tindakan cepat untuk meningkatkan pelayanan.</p>
    </section>
    <section class="section-panel" id="pengaturan">
        <h3>Pengaturan</h3>
        <p>Atur preferensi sistem, akses menu, dan notifikasi. Fitur pengaturan memudahkan Anda menyesuaikan dashboard sesuai kebutuhan operasional.</p>
    </section>
</div>

<div class="card-container">

<div class="card">
<h3>Total User</h3>
<h1>15</h1>
</div>

<div class="card">
<h3>Total Produk</h3>
<h1>30</h1>
</div>

<div class="card">
<h3>Total Penjualan</h3>
<h1>120</h1>
</div>

</div>

</div>

</body>
</html>
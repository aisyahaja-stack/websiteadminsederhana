<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Website</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter', Arial, Helvetica, sans-serif;
        }

        :root{
            --bg: #081130;
            --card-start: #111b3a;
            --card-end: #162146;
            --primary: #7c3aed;
            --primary-soft: rgba(124,58,237,0.12);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --border: rgba(148,163,184,0.24);
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:24px;
            background: radial-gradient(circle at top left, rgba(124,58,237,0.24), transparent 28%),
                        radial-gradient(circle at bottom right, rgba(34,211,238,0.18), transparent 32%),
                        linear-gradient(135deg, #020617, #081130);
            color: var(--text);
        }

        .login-wrapper{
            width:100%;
            max-width:960px;
            display:grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap:32px;
            align-items:stretch;
        }

        .info-card,
        .login-card{
            background: linear-gradient(180deg, var(--card-start), var(--card-end));
            border-radius:32px;
            padding:40px 42px;
            box-shadow: 0 28px 80px rgba(15,23,42,0.18);
            border: 1px solid var(--border);
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }

        .info-card{
            position:relative;
            overflow:hidden;
        }

        .info-card::before{
            content:'';
            position:absolute;
            top:-40px;
            right:-40px;
            width:180px;
            height:180px;
            background: rgba(124,58,237,0.14);
            border-radius:50%;
        }

        .info-card::after{
            content:'';
            position:absolute;
            bottom:-50px;
            left:-50px;
            width:220px;
            height:220px;
            background: rgba(59,130,246,0.12);
            border-radius:50%;
        }

        .brand-label{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:10px 16px;
            border-radius:999px;
            background: rgba(124,58,237,0.14);
            color: var(--primary);
            font-weight:700;
            font-size:0.95rem;
            margin-bottom:30px;
            position:relative;
            z-index:1;
        }

        .info-card h3{
            font-size:2.4rem;
            line-height:1.05;
            margin-bottom:18px;
            position:relative;
            z-index:1;
        }

        .info-card p{
            color: var(--muted);
            font-size:1rem;
            line-height:1.8;
            max-width:420px;
            position:relative;
            z-index:1;
        }

        .info-grid{
            display:grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap:18px;
            margin-top:32px;
            position:relative;
            z-index:1;
        }

        .info-item{
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(148,163,184,0.16);
            border-radius:22px;
            padding:18px 20px;
        }

        .info-item h4{
            margin-bottom:8px;
            color: #e0e7ff;
            font-size:1.1rem;
        }

        .info-item span{
            color: rgba(226,232,240,0.88);
            font-size:0.94rem;
        }

        .login-card h2{
            font-size:2rem;
            margin-bottom:10px;
        }

        .login-card p{
            color: var(--muted);
            margin-bottom:30px;
            line-height:1.75;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:10px;
            font-weight:600;
            color: var(--text);
        }

        .input-group input{
            width:100%;
            padding:16px 18px;
            border:1px solid rgba(255,255,255,0.14);
            border-radius:16px;
            font-size:1rem;
            background: rgba(255,255,255,0.06);
            color: var(--text);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-group input::placeholder{
            color: rgba(226,232,240,0.75);
        }

        .input-group input:focus{
            outline:none;
            border-color: rgba(124,58,237,0.55);
            box-shadow: 0 0 0 4px rgba(124,58,237,0.12);
            background: rgba(255,255,255,0.1);
        }

        .btn-login{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background: linear-gradient(135deg, #7c3aed, #4338ca);
            color:#ffffff;
            font-size:1rem;
            font-weight:700;
            cursor:pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow:0 16px 35px rgba(124,58,237,0.22);
        }

        .btn-login:hover{
            transform: translateY(-2px);
            box-shadow:0 20px 42px rgba(124,58,237,0.28);
        }

        .footer{
            text-align:center;
            margin-top:28px;
            color: var(--muted);
            font-size:0.94rem;
        }

        @media(max-width: 900px){
            .login-wrapper{
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <section class="info-card">
        <span class="brand-label">My Website</span>
        <h3>Masuk ke Dashboard</h3>
        <p>Selamat datang kembali! Masukkan username dan password untuk mengakses panel admin, melihat data user, produk, dan laporan.</p>

        <div class="info-grid">
            <div class="info-item">
                <h4>Semangat Melayani</h4>
                <span>Setiap pelanggan adalah prioritas utama.</span>
            </div>
            <div class="info-item">
                <h4>Kerja Profesional</h4>
                <span>Berikan layanan ramah dan tepat waktu.</span>
            </div>
            <div class="info-item">
                <h4>Kepuasan Pelanggan</h4>
                <span>Usahakan setiap pelanggan pulang puas.</span>
            </div>
            <div class="info-item">
                <h4>Jaga Semangat</h4>
                <span>Motivasi diri untuk melayani dengan hati.</span>
            </div>
        </div>
    </section>

    <section class="login-card">
        <h2>Login</h2>
        <p>Silakan login untuk masuk ke website dan mulai mengelola data Anda.</p>

        <form action="proseslogin.php" method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan Username" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="footer">by aisyah</div>
    </section>

</div>

</body>
</html>
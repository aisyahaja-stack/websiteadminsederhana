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
            font-family:'Poppins', Arial, Helvetica, sans-serif;
        }

        body{
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            background: radial-gradient(circle at top left, #ff7ecb 0%, transparent 40%),
                        radial-gradient(circle at bottom right, #8a2be2 0%, transparent 35%),
                        linear-gradient(135deg, #2c0b3e, #6f2da8);
        }

        .login-box{
            width:90%;
            max-width:800px;
            padding:50px 60px;
            border-radius:28px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.2);
            border:1.5px solid rgba(255,255,255,0.25);
            position:relative;
            overflow:hidden;
        }

        .login-box::before{
            content:'';
            position:absolute;
            top:-60px;
            right:-60px;
            width:180px;
            height:180px;
            background: rgba(255,126,203,0.15);
            border-radius:50%;
            filter: blur(40px);
        }

        .login-box::after{
            content:'';
            position:absolute;
            bottom:-60px;
            left:-60px;
            width:160px;
            height:160px;
            background: rgba(138,43,226,0.15);
            border-radius:50%;
            filter: blur(40px);
        }

        .login-box h2{
            text-align:center;
            color:#ffffff;
            margin-bottom:15px;
            letter-spacing:3px;
            font-size:38px;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
            position:relative;
            z-index:2;
        }

        .login-box p{
            text-align:center;
            color:rgba(255,255,255,0.85);
            margin-bottom:40px;
            font-size:16px;
            letter-spacing:0.8px;
            position:relative;
            z-index:2;
        }

        .input-group{
            margin-bottom:25px;
            position:relative;
            z-index:2;
        }

        .input-group label{
            display:block;
            margin-bottom:12px;
            font-weight:700;
            color:rgba(255,255,255,0.95);
            letter-spacing:0.8px;
            font-size:15px;
        }

        .input-group input{
            width:100%;
            padding:16px 20px;
            border:1.5px solid rgba(255,255,255,0.3);
            border-radius:14px;
            font-size:15px;
            background:rgba(255,255,255,0.08);
            color:#ffffff;
            transition:all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .input-group input::placeholder{
            color:rgba(255,255,255,0.6);
        }

        .input-group input:focus{
            outline:none;
            border-color:rgba(255,255,255,0.5);
            background:rgba(255,255,255,0.15);
            box-shadow:0 0 25px rgba(255,126,203,0.35);
        }

        button{
            width:100%;
            padding:16px;
            border:none;
            border-radius:16px;
            background: linear-gradient(135deg, #ff5ea8, #8a3ff4 55%, #3ca5ff);
            color:#ffffff;
            font-size:17px;
            font-weight:700;
            cursor:pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow:0 18px 40px rgba(92,94,255,0.3);
            position:relative;
            z-index:2;
            letter-spacing:1.2px;
        }

        button:hover{
            transform: translateY(-3px);
            box-shadow:0 24px 50px rgba(92,94,255,0.4);
            background: linear-gradient(135deg, #ff68b6, #7d39f0 55%, #2f92f2);
        }

        button:active{
            transform: translateY(-1px);
        }

        .footer{
            text-align:center;
            margin-top:28px;
            color:rgba(255,255,255,0.75);
            font-size:14px;
            position:relative;
            z-index:2;
            letter-spacing:0.5px;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h2>LOGIN</h2>
    <p>Silakan login untuk masuk ke website</p>

    <form action="proses_login.php" method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan Username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <div class="footer">
        by aisyah
    </div>

</div>

</body>
</html>
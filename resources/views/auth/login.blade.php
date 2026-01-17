<!doctype html>
<html lang="en">

<head>
    <title>Login Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="shortcut icon" type="image/png" href="{{asset('favicon.ico')}}" />

    <style>
        /* Definisi Warna */
        :root {
            --primary-green: #0A5C36;
            /* Hijau Tua (Identitas) */
            --accent-yellow: #FFC72C;
            /* Kuning (Aksen) */
            --dark-text: #333333;
            /* Warna teks judul baru */
            /* Latar belakang netral terang */
            --bg-gradient-start: #f0f2f5;
            --bg-gradient-end: #e1e5ea;
        }

        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Background diganti jadi abu-abu netral terang agar hijau tidak dominan */
            background: linear-gradient(135deg, var(--bg-gradient-start), var(--bg-gradient-end));
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 15px;
            /* Shadow dibuat lebih lembut */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 320px;
            /* Aksen garis kuning di atas tetap dipertahankan */
            border-top: 6px solid var(--accent-yellow);
        }

        .login-container h1 {
            /* Ubah warna judul jadi gelap netral, bukan hijau lagi */
            color: var(--dark-text);
            margin-bottom: 10px;
            font-size: 52px;
            font-family: 'Anton', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 0;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 35px;
            font-weight: 500;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            outline: none;
            background: #fafafa;
            /* Sedikit abu-abu di input */
        }

        /* Efek saat input diklik tetap hijau */
        .input-group input:focus {
            border-color: var(--primary-green);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(10, 92, 54, 0.1);
        }

        .input-group .fa {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: var(--primary-green);
            /* Icon tetap hijau */
            font-size: 18px;
            opacity: 0.8;
        }

        .login-btn {
            background: var(--primary-green);
            /* HANYA Tombol yang hijau dominan */
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background 0.3s, transform 0.1s;
        }

        .login-btn:hover {
            background: #064025;
        }

        .login-btn:active {
            transform: scale(0.98);
        }

        /* Alert Styling */
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>i-Monik</h1>

        <div class="subtitle">Welcome back! Please login.</div>

        @if (session('fail'))
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-circle mr-2"></i> {{session('fail')}}
        </div>
        @endif

        <form action="/login-act" class="login-form">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required autocomplete="off">
                <i class="fa fa-user"></i>
            </div>
            <button type="submit" class="login-btn">LOGIN</button>
        </form>
    </div>

    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/js/popper.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>
</body>

</html> 
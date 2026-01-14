<!doctype html>
<html lang="en">
<head>
    <title>Login Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="shortcut icon" type="image/png" href="{{asset('favicon.ico')}}" />
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(to bottom right, #4facfe, #00f2fe);
            font-family: Arial, sans-serif;
        }
        .login-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px; /* Atur lebar card */
        }
        .login-container h1 {
            color: #00aaff;
            margin-bottom: 30px;
            font-size: 48px;
        }
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }
        .input-group input {
            width: 100%; /* Lebar 100% untuk menyamakan dengan button */
            padding: 10px 40px; /* Padding konsisten */
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box; /* Pastikan padding tidak mempengaruhi lebar */
        }
        .input-group .fa {
            position: absolute;
            top: 50%;
            left: 10px; /* Mengubah posisi icon ke kiri */
            transform: translateY(-50%);
            color: #aaa;
        }
        .login-btn {
            background: #00aaff;
            color: #fff;
            border: none;
            padding: 10px; /* Padding sama dengan input */
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%; /* Lebar 100% untuk menyamakan dengan input */
            box-sizing: border-box; /* Pastikan padding tidak mempengaruhi lebar */
        }
        .login-btn:hover {
            background: #008ecc;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1 style="">i-Monik</h1>
        @if (session('fail'))
            <div class="alert alert-danger">
                {{session('fail')}}
            </div>
        @endif
        <form action="/login-act" class="login-form mt-3">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
                <i class="fa fa-user"></i>
            </div>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/js/popper.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>
</body>
</html>

<!-- Login Page - No Bootstrap -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - PM System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Sarabun', sans-serif;
        }

        body {
            background-color: #1e1e1e;
            color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            display: flex;
            background-color: #2b2b2b;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
        }

        .login-image {
            flex: 1;
            /* background: url('/mnt/data/140d6f82-f101-4cc5-a24a-2b8e9e4b564b.png') center center no-repeat; */
            background-size: cover;
        }

        .login-form {
            flex: 1;
            padding: 40px;
            text-align: center;
        }


        .login-title {
            font-weight: 700;
            color: #00bcd4;
            margin-bottom: 24px;
            text-align: center;
        }

        form {
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ced4da;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 20px;
            border-radius: 10px;
            background-color: #343a40;
            color: #f8f9fa;
            border: 1px solid #555;
            font-size: 15px;
        }

        input::placeholder {
            color: #f8f9fabc !important;
            /* opacity: 1; */
        }

        input:focus {
            outline: none;
            border-color: #00bcd4;
            box-shadow: 0 0 0 2px rgba(0, 188, 212, 0.25);
        }


        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #00bcd4, #008394);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: linear-gradient(to right, #008394, #00bcd4);
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
    <div class="login-container">
        <div class="login-image">
            <img src="{{ asset('PM_img/man.jpg') }}" alt="Login Visual" class="login-image-inside">
        </div>
        <div class="login-form">
            <img src="{{ asset('img/BMP/NOVA6.png') }}" alt="Login Visual" class="login-image-inside" height="150px"
                width="150px">
            <br>
            <br>
            <h2 class="login-title">เข้าสู่ระบบ PM</h2>
            <form method="POST" action="{{ route('pm.login_check') }}">
                @csrf
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" placeholder="ระบุชื่อผู้ใช้">

                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="ระบุรหัสผ่าน">

                <button type="submit">เข้าสู่ระบบ</button>
            </form>
        </div>
</body>

</html>
